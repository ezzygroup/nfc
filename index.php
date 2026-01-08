<?php
$page_title = "Home";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Get featured launches
$featured_launches = get_all_launches();
$featured_launches = array_slice($featured_launches, 1, 3); // Get only first 3 launches

// Get popular routes
$popular_routes = get_all_routes();
$popular_routes = array_slice($popular_routes, 0, 4); // Get only first 4 routes
?>

<!-- Hero Section -->
<div class="jumbotron bg-primary text-white p-5 rounded mb-4">
    <div class="container">
        <h1 class="display-4">Welcome to E-Launch</h1>
        <p class="lead">Your trusted launch terminal management system for easy booking and travel experience.</p>
        <hr class="my-4 bg-white">
        <p>Book your launch tickets online with ease and comfort.</p>
        <a class="btn btn-light btn-lg" href="<?php echo BASE_URL; ?>/launches.php" role="button">View All Launches</a>
    </div>
</div>

<!-- Search Section -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Search Available Launches</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo BASE_URL; ?>/launches.php" method="GET">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="origin" class="form-label">From</label>
                    <select class="form-select" id="origin" name="origin" required>
                        <option value="">Select Origin</option>
                        <?php foreach (get_all_routes() as $route): ?>
                            <option value="<?php echo $route['origin']; ?>"><?php echo $route['origin']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="destination" class="form-label">To</label>
                    <select class="form-select" id="destination" name="destination" required>
                        <option value="">Select Destination</option>
                        <?php foreach (get_all_routes() as $route): ?>
                            <option value="<?php echo $route['destination']; ?>"><?php echo $route['destination']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="date" class="form-label">Travel Date</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Search Launches</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Featured Launches Section -->
<div class="mb-4">
    <h2 class="mb-4">Featured Launches</h2>
    <div class="row">
        <?php foreach ($featured_launches as $launch): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo BASE_URL; ?>/assets/images/<?php echo $launch['image'] ?: 'default-launch.jpg'; ?>" class="card-img-top" alt="<?php echo $launch['name']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $launch['name']; ?></h5>
                        <p class="card-text"><?php echo substr($launch['description'], 0, 100) . '...'; ?></p>
                        <p class="card-text"><small class="text-muted">Capacity: <?php echo $launch['capacity']; ?> passengers</small></p>
                        <a href="<?php echo BASE_URL; ?>/launch_details.php?id=<?php echo $launch['id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Popular Routes Section -->
<div class="mb-4">
    <h2 class="mb-4">Popular Routes</h2>
    <div class="row">
        <?php foreach ($popular_routes as $route): ?>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $route['origin']; ?> to <?php echo $route['destination']; ?></h5>
                        <p class="card-text">Distance: <?php echo $route['distance']; ?> km</p>
                        <p class="card-text">Estimated Time: <?php echo $route['estimated_time']; ?></p>
                        <a href="<?php echo BASE_URL; ?>/launches.php?origin=<?php echo $route['origin']; ?>&destination=<?php echo $route['destination']; ?>" class="btn btn-sm btn-outline-primary">View Schedules</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>