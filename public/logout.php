<?php
// Log out. Only a POST is accepted: a plain link could be triggered by another
// site (for example an <img> pointing here), a POST with our CSRF token cannot.
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    render_error(405, 'Use the Log out button in the menu to log out.');
}

csrf_check();
logout_user();
flash('info', "You're logged out.");
redirect('index.php');
