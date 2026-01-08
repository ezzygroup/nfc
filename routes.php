<?php
$page_title = "Routes";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get all routes
$routes = get_all_routes();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Available Routes</h2>
        <p class="text-muted">Explore our launch routes and destinations</p>
    </div>
</div>

<div class="row">
    <?php foreach ($routes as $route): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $route['origin']; ?> to <?php echo $route['destination']; ?></h5>
                    <p class="card-text">
                        <i class="fas fa-route me-2"></i>Distance: <?php echo $route['distance']; ?> km
                    </p>
                    <p class="card-text">
                        <i class="fas fa-hourglass-half me-2"></i>Estimated Time: <?php echo $route['estimated_time']; ?>
                    </p>
                    <a href="<?php echo BASE_URL; ?>/launches.php?origin=<?php echo $route['origin']; ?>&destination=<?php echo $route['destination']; ?>" class="btn btn-primary">View Schedules</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>