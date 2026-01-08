<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_message('Please login to cancel booking', 'warning');
    redirect('login.php?redirect=' . urlencode(BASE_URL . '/my_bookings.php'));
}

// Get booking ID
$booking_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$booking_id) {
    set_message('No booking selected', 'danger');
    redirect('my_bookings.php');
}

// Get booking details
$query = "SELECT b.*, s.available_seats 
          FROM bookings b
          JOIN schedules s ON b.schedule_id = s.id
          WHERE b.id = $booking_id AND b.user_id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    set_message('Invalid booking', 'danger');
    redirect('my_bookings.php');
}

// Cancel booking
$query = "UPDATE bookings SET status = 'cancelled' WHERE id = $booking_id";
if (mysqli_query($conn, $query)) {
    // Update available seats
    $new_available_seats = $booking['available_seats'] + $booking['seat_count'];
    $update_query = "UPDATE schedules SET available_seats = $new_available_seats WHERE id = " . $booking['schedule_id'];
    mysqli_query($conn, $update_query);
    
    set_message('Booking cancelled successfully');
    redirect('my_bookings.php');
} else {
    set_message('Failed to cancel booking: ' . mysqli_error($conn), 'danger');
    redirect('my_bookings.php');
}
?>