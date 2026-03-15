<?php
include_once("config.php"); // Ensure config.php connects to your database

// Check if the form is submitted and user and pass fields are set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user']) && isset($_POST['pass'])) {
    $user1 = trim($_POST['user']); // Trim to remove unnecessary spaces
    $pass1 = trim($_POST['pass']);

    // Hardcoded login credentials
    $valid_username = "praful";
    $valid_password = "praful1234";

    // Authenticate user
    if ($user1 === $valid_username && $pass1 === $valid_password) {
        include 'welcome.html'; // Redirect to welcome page
    } else {
        include 'invalid.html'; // Redirect to invalid page
    }
} else {
    echo "Please provide both username and password.";
}
?>
