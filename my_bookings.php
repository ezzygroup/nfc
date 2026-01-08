<?php
$page_title = "My Bookings";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_message('Please login to view your bookings', 'warning');
    redirect('login.php?redirect=' . urlencode(BASE_URL . '/my_bookings.php'));
}

// Get user bookings
$bookings = get_user_bookings($_SESSION['user_id']);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>My Bookings</h2>
        <p class="text-muted">View and manage your launch bookings</p>
    </div>
</div>

<?php if (count($bookings) > 0): ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Launch</th>
                            <th>Route</th>
                            <th>Departure</th>
                            <th>Seats</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td><?php echo $booking['launch_name']; ?></td>
                                <td><?php echo $booking['origin']; ?> to <?php echo $booking['destination']; ?></td>
                                <td><?php echo format_date($booking['departure_time']); ?></td>
                                <td><?php echo $booking['seat_count']; ?></td>
                                <td>৳<?php echo number_format($booking['total_price'], 2); ?></td>
                                <td>
                                    <?php
                                    $status_class = '';
                                    switch ($booking['status']) {
                                        case 'pending':
                                            $status_class = 'bg-warning';
                                            break;
                                        case 'confirmed':
                                            $status_class = 'bg-success';
                                            break;
                                        case 'cancelled':
                                            $status_class = 'bg-danger';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($booking['status']); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $payment_class = '';
                                    switch ($booking['payment_status']) {
                                        case 'pending':
                                            $payment_class = 'bg-warning';
                                            break;
                                        case 'paid':
                                            $payment_class = 'bg-success';
                                            break;
                                        case 'refunded':
                                            $payment_class = 'bg-info';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $payment_class; ?>"><?php echo ucfirst($booking['payment_status']); ?></span>
                                </td>
                                <td>
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <a href="<?php echo BASE_URL; ?>/cancel_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                                    <?php endif; ?>
                                    <?php if ($booking['payment_status'] == 'pending'): ?>
                                        <a href="<?php echo BASE_URL; ?>/payment.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary">Pay Now</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>You don't have any bookings yet. <a href="<?php echo BASE_URL; ?>/launches.php">Book a launch now</a>.
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>