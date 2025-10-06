<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html"); // Redirect to login if not logged in
    exit();
}

echo "<h2>Welcome to your dashboard, " . htmlspecialchars($_SESSION['email']) . "!</h2>";
echo "<p>Login successful!</p>";
// Add additional dashboard content here
?>
