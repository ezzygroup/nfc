<?php
$page_title = "Payment";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_message('Please login to make payment', 'warning');
    redirect('login.php?redirect=' . urlencode(BASE_URL . '/payment.php?id=' . $_GET['id']));
}

// Get booking ID
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$booking_id) {
    set_message('No booking selected', 'danger');
    redirect('my_bookings.php');
}

// Get booking details
$query = "SELECT b.*, s.departure_time, s.arrival_time, l.name as launch_name, r.origin, r.destination 
          FROM bookings b
          JOIN schedules s ON b.schedule_id = s.id
          JOIN launches l ON s.launch_id = l.id
          JOIN routes r ON s.route_id = r.id
          WHERE b.id = $booking_id AND b.user_id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    set_message('Invalid booking', 'danger');
    redirect('my_bookings.php');
}

// Process payment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // In a real application, you would integrate with a payment gateway here
    // For this example, we'll just mark the booking as paid
    
    $query = "UPDATE bookings SET status = 'confirmed', payment_status = 'paid' WHERE id = $booking_id";
    if (mysqli_query($conn, $query)) {
        set_message('Payment successful! Your booking has been confirmed.');
        redirect('my_bookings.php');
    } else {
        set_message('Payment failed: ' . mysqli_error($conn), 'danger');
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Payment</h2>
        <p class="text-muted">Complete your payment to confirm your booking</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Booking ID:</strong> #<?php echo $booking['id']; ?></p>
                        <p><strong>Launch:</strong> <?php echo $booking['launch_name']; ?></p>
                        <p><strong>Route:</strong> <?php echo $booking['origin']; ?> to <?php echo $booking['destination']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Departure:</strong> <?php echo format_date($booking['departure_time']); ?></p>
                        <p><strong>Seats:</strong> <?php echo $booking['seat_count']; ?></p>
                        <p><strong>Total Amount:</strong> ৳<?php echo number_format($booking['total_price'], 2); ?></p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo BASE_URL; ?>/payment.php?id=<?php echo $booking_id; ?>" method="POST">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card" checked>
                                    <label class="form-check-label" for="credit_card">
                                        Credit/Debit Card
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="mobile_banking" value="mobile_banking">
                                    <label class="form-check-label" for="mobile_banking">
                                        Mobile Banking
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash">
                                    <label class="form-check-label" for="cash">
                                        Cash at Terminal
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Pay Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Payment Summary</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>৳<?php echo number_format($booking['total_price'], 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Discount:</span>
                    <span>৳0.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong>৳<?php echo number_format($booking['total_price'], 2); ?></strong>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Need Help?</h5>
            </div>
            <div class="card-body">
                <p>If you have any issues with payment, please contact our support team:</p>
                <p><i class="fas fa-phone me-2"></i>+880 1234 567890</p>
                <p><i class="fas fa-envelope me-2"></i>support@elaunch.com</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>