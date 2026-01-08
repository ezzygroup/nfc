<?php
$page_title = "My Profile";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_message('Please login to view your profile', 'warning');
    redirect('login.php?redirect=' . urlencode(BASE_URL . '/profile.php'));
}

// Get user details
$query = "SELECT * FROM users WHERE id = " . $_SESSION['user_id'];
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Process profile update form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize_input($_POST['full_name']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    
    // Validate input
    if (empty($full_name)) {
        set_message('Full name is required', 'danger');
    } else {
        // Update user profile
        $query = "UPDATE users SET 
                  full_name = '$full_name', 
                  phone = '$phone', 
                  address = '$address' 
                  WHERE id = " . $_SESSION['user_id'];
        
        if (mysqli_query($conn, $query)) {
            set_message('Profile updated successfully');
            redirect('profile.php');
        } else {
            set_message('Failed to update profile: ' . mysqli_error($conn), 'danger');
        }
    }
}

// Process password change form
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $query = "SELECT password FROM users WHERE id = " . $_SESSION['user_id'];
    $result = mysqli_query($conn, $query);
    $user_data = mysqli_fetch_assoc($result);
    
    if (!password_verify($current_password, $user_data['password'])) {
        set_message('Current password is incorrect', 'danger');
    } elseif ($new_password != $confirm_password) {
        set_message('New passwords do not match', 'danger');
    } elseif (strlen($new_password) < 6) {
        set_message('New password must be at least 6 characters', 'danger');
    } else {
        // Hash new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password
        $query = "UPDATE users SET password = '$hashed_password' WHERE id = " . $_SESSION['user_id'];
        
        if (mysqli_query($conn, $query)) {
            set_message('Password changed successfully');
            redirect('profile.php');
        } else {
            set_message('Failed to change password: ' . mysqli_error($conn), 'danger');
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>My Profile</h2>
        <p class="text-muted">View and update your profile information</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/profile.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" value="<?php echo $user['username']; ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="<?php echo $user['email']; ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $user['full_name']; ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="<?php echo $user['address']; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Change Password</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/profile.php" method="POST">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                <p><strong>Member Since:</strong> <?php echo format_date($user['created_at']); ?></p>
                <p><strong>Account Type:</strong> 
                    <?php if ($user['user_type'] == 'admin'): ?>
                        <span class="badge bg-danger">Admin</span>
                    <?php else: ?>
                        <span class="badge bg-info">Customer</span>
                    <?php endif; ?>
                </p>
                <hr>
                <p><strong>Total Bookings:</strong> <?php echo count(get_user_bookings($user['id'])); ?></p>
                <a href="<?php echo BASE_URL; ?>/my_bookings.php" class="btn btn-outline-primary w-100">View My Bookings</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>