<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Destroy session
session_destroy();

// Redirect to home page
set_message('You have been logged out successfully');
redirect('index.php');
?>