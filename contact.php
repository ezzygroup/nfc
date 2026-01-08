<?php
$page_title = "Contact Us";
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    // Validate input
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        set_message('Please fill in all fields', 'danger');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_message('Please enter a valid email address', 'danger');
    } else {
        // In a real application, you would send an email here
        // For this example, we'll just show a success message
        set_message('Your message has been sent successfully! We will get back to you soon.');
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Contact Us</h2>
        <p class="text-muted">Get in touch with us for any inquiries or feedback</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Send us a message</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/contact.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Contact Information</h5>
            </div>
            <div class="card-body">
                <p><i class="fas fa-map-marker-alt me-2"></i>Sadarghat Launch Terminal, Dhaka, Bangladesh</p>
                <p><i class="fas fa-phone me-2"></i>+880 1797-383793</p>
                <p><i class="fas fa-envelope me-2"></i>info@elaunch.com</p>
                <hr>
                <h6>Business Hours</h6>
                <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                <p>Saturday - Sunday: 10:00 AM - 4:00 PM</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>