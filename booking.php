<?php
$page_title = "Book Launch";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_message('Please login to book a launch', 'warning');
    redirect('login.php?redirect=' . urlencode(BASE_URL . '/booking.php?schedule_id=' . $_GET['schedule_id']));
}

// Get schedule ID
$schedule_id = isset($_GET['schedule_id']) ? $_GET['schedule_id'] : null;

if (!$schedule_id) {
    set_message('No schedule selected', 'danger');
    redirect('launches.php');
}

// Get schedule details
$query = "SELECT s.*, l.name as launch_name, l.image, r.origin, r.destination, r.estimated_time 
          FROM schedules s
          JOIN launches l ON s.launch_id = l.id
          JOIN routes r ON s.route_id = r.id
          WHERE s.id = $schedule_id";
$result = mysqli_query($conn, $query);
$schedule = mysqli_fetch_assoc($result);

if (!$schedule) {
    set_message('Invalid schedule', 'danger');
    redirect('launches.php');
}

// Process booking form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seat_count = sanitize_input($_POST['seat_count']);
    
    // Validate input
    if (empty($seat_count) || !is_numeric($seat_count) || $seat_count <= 0) {
        set_message('Please enter a valid number of seats', 'danger');
    } elseif ($seat_count > $schedule['available_seats']) {
        set_message('Only ' . $schedule['available_seats'] . ' seats available', 'danger');
    } else {
        // Calculate total price
        $total_price = $seat_count * $schedule['price'];
        
        // Insert booking into database
        $query = "INSERT INTO bookings (user_id, schedule_id, seat_count, total_price) 
                  VALUES (" . $_SESSION['user_id'] . ", $schedule_id, $seat_count, $total_price)";
        
        if (mysqli_query($conn, $query)) {
            // Update available seats
            $new_available_seats = $schedule['available_seats'] - $seat_count;
            $update_query = "UPDATE schedules SET available_seats = $new_available_seats WHERE id = $schedule_id";
            mysqli_query($conn, $update_query);
            
            set_message('Booking successful! Your booking ID is ' . mysqli_insert_id($conn));
            redirect('my_bookings.php');
        } else {
            set_message('Booking failed: ' . mysqli_error($conn), 'danger');
        }
    }
}
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Book Launch: <?php echo $schedule['launch_name']; ?></h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Route:</strong> <?php echo $schedule['origin']; ?> to <?php echo $schedule['destination']; ?></p>
                        <p><strong>Departure:</strong> <?php echo format_date($schedule['departure_time']); ?></p>
                        <p><strong>Arrival:</strong> <?php echo format_date($schedule['arrival_time']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Estimated Time:</strong> <?php echo $schedule['estimated_time']; ?></p>
                        <p><strong>Price per Seat:</strong> ৳<?php echo number_format($schedule['price'], 2); ?></p>
                        <p><strong>Available Seats:</strong> <?php echo $schedule['available_seats']; ?></p>
                    </div>
                </div>
                
                <form action="<?php echo BASE_URL; ?>/booking.php?schedule_id=<?php echo $schedule_id; ?>" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="seat_count" class="form-label">Number of Seats</label>
                            <input type="number" class="form-control" id="seat_count" name="seat_count" min="1" max="<?php echo $schedule['available_seats']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Total Price</label>
                            <div class="form-control-plaintext fw-bold" id="total_price">৳0.00</div>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Booking Information</h5>
            </div>
            <div class="card-body">
                <p>Please make sure you have the following information ready:</p>
                <ul>
                    <li>Valid ID proof</li>
                    <li>Payment method</li>
                    <li>Contact information</li>
                </ul>
                <p class="text-muted">Note: You must arrive at the terminal at least 30 minutes before departure.</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('seat_count').addEventListener('input', function() {
    const seatCount = parseInt(this.value) || 0;
    const pricePerSeat = <?php echo $schedule['price']; ?>;
    const totalPrice = seatCount * pricePerSeat;
    document.getElementById('total_price').textContent = '৳' + totalPrice.toFixed(2);
});
</script>

<?php require_once 'includes/footer.php'; ?>