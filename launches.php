<?php
$page_title = "Available Launches";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get filter parameters
$origin = isset($_GET['origin']) ? $_GET['origin'] : null;
$destination = isset($_GET['destination']) ? $_GET['destination'] : null;
$date = isset($_GET['date']) ? $_GET['date'] : null;

// Get available schedules
$schedules = get_available_schedules($origin, $destination, $date);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Available Launches</h2>
        <p class="text-muted">Find and book your launch tickets online</p>
    </div>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Filter Launches</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo BASE_URL; ?>/launches.php" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="origin" class="form-label">From</label>
                    <select class="form-select" id="origin" name="origin">
                        <option value="">All Origins</option>
                        <?php foreach (get_all_routes() as $route): ?>
                            <option value="<?php echo $route['origin']; ?>" <?php echo ($origin == $route['origin']) ? 'selected' : ''; ?>><?php echo $route['origin']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="destination" class="form-label">To</label>
                    <select class="form-select" id="destination" name="destination">
                        <option value="">All Destinations</option>
                        <?php foreach (get_all_routes() as $route): ?>
                            <option value="<?php echo $route['destination']; ?>" <?php echo ($destination == $route['destination']) ? 'selected' : ''; ?>><?php echo $route['destination']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label">Travel Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?php echo $date; ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Launches List -->
<?php if (count($schedules) > 0): ?>
    <div class="row">
        <?php foreach ($schedules as $schedule): ?>
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="row g-0">
                        <div class="col-md-3">
                            <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $schedule['image'] ?: 'default-launch.jpg'; ?>" class="img-fluid rounded-start h-100" alt="<?php echo $schedule['launch_name']; ?>" style="object-fit: cover;">
                        </div>
                        <div class="col-md-9">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="card-title"><?php echo $schedule['launch_name']; ?></h5>
                                        <p class="card-text">
                                            <i class="fas fa-route me-2"></i><?php echo $schedule['origin']; ?> to <?php echo $schedule['destination']; ?>
                                        </p>
                                        <p class="card-text">
                                            <i class="fas fa-clock me-2"></i>Departure: <?php echo format_date($schedule['departure_time']); ?>
                                        </p>
                                        <p class="card-text">
                                            <i class="fas fa-clock me-2"></i>Arrival: <?php echo format_date($schedule['arrival_time']); ?>
                                        </p>
                                        <p class="card-text">
                                            <i class="fas fa-hourglass-half me-2"></i>Estimated Time: <?php echo $schedule['estimated_time']; ?>
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <h4 class="text-primary">৳<?php echo number_format($schedule['price'], 2); ?></h4>
                                        <p class="card-text"><small class="text-muted"><?php echo $schedule['available_seats']; ?> seats available</small></p>
                                        <?php if (is_logged_in()): ?>
                                            <a href="<?php echo BASE_URL; ?>/booking.php?schedule_id=<?php echo $schedule['id']; ?>" class="btn btn-primary">Book Now</a>
                                        <?php else: ?>
                                            <a href="<?php echo BASE_URL; ?>/login.php?redirect=<?php echo urlencode(BASE_URL . '/booking.php?schedule_id=' . $schedule['id']); ?>" class="btn btn-primary">Login to Book</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>No launches found matching your criteria. Please try different filters.
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>