<?php
$page_title = "Launch Details";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get launch ID
$launch_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$launch_id) {
    set_message('No launch selected', 'danger');
    redirect('launches.php');
}

// Get launch details
$query = "SELECT * FROM launches WHERE id = $launch_id";
$result = mysqli_query($conn, $query);
$launch = mysqli_fetch_assoc($result);

if (!$launch) {
    set_message('Invalid launch', 'danger');
    redirect('launches.php');
}

// Get schedules for this launch
$query = "SELECT s.*, r.origin, r.destination, r.estimated_time 
          FROM schedules s
          JOIN routes r ON s.route_id = r.id
          WHERE s.launch_id = $launch_id AND s.status = 'scheduled' AND s.departure_time > NOW()
          ORDER BY s.departure_time
          LIMIT 5";
$result = mysqli_query($conn, $query);
$schedules = [];
while ($row = mysqli_fetch_assoc($result)) {
    $schedules[] = $row;
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><?php echo $launch['name']; ?></h2>
        <p class="text-muted">Detailed information about the launch</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $launch['image'] ?: 'default-launch.jpg'; ?>" class="card-img-top" alt="<?php echo $launch['name']; ?>" style="height: 400px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">About <?php echo $launch['name']; ?></h5>
                <p class="card-text"><?php echo $launch['description']; ?></p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>Launch Information</h6>
                        <p><strong>Capacity:</strong> <?php echo $launch['capacity']; ?> passengers</p>
                        <p><strong>Status:</strong> 
                            <?php if ($launch['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Facilities</h6>
                        <p><?php echo $launch['facilities'] ?: 'Standard facilities'; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (count($schedules) > 0): ?>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Upcoming Schedules</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Route</th>
                                    <th>Departure</th>
                                    <th>Arrival</th>
                                    <th>Price</th>
                                    <th>Available Seats</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td><?php echo $schedule['origin']; ?> to <?php echo $schedule['destination']; ?></td>
                                        <td><?php echo format_date($schedule['departure_time']); ?></td>
                                        <td><?php echo format_date($schedule['arrival_time']); ?></td>
                                        <td>৳<?php echo number_format($schedule['price'], 2); ?></td>
                                        <td><?php echo $schedule['available_seats']; ?></td>
                                        <td>
                                            <?php if (is_logged_in()): ?>
                                                <a href="<?php echo BASE_URL; ?>/booking.php?schedule_id=<?php echo $schedule['id']; ?>" class="btn btn-sm btn-primary">Book Now</a>
                                            <?php else: ?>
                                                <a href="<?php echo BASE_URL; ?>/login.php?redirect=<?php echo urlencode(BASE_URL . '/booking.php?schedule_id=' . $schedule['id']); ?>" class="btn btn-sm btn-primary">Login to Book</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <a href="<?php echo BASE_URL; ?>/launches.php" class="btn btn-outline-primary">View All Schedules</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Quick Info</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Launch Name
                        <span><?php echo $launch['name']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Capacity
                        <span><?php echo $launch['capacity']; ?> passengers</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Status
                        <span>
                            <?php if ($launch['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Need Help?</h5>
            </div>
            <div class="card-body">
                <p>If you have any questions about this launch or need assistance with booking, please contact us:</p>
                <p><i class="fas fa-phone me-2"></i>+880 1797 383793</p>
                <p><i class="fas fa-envelope me-2"></i>info@elaunch.com</p>
                <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-outline-primary w-100">Contact Us</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>