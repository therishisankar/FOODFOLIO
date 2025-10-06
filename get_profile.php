<?php
// get_profile.php - Fetch user profile

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If no user is logged in, redirect to the login page
    header("Location: login.html");
    exit();
}

include('connect.php');  // Include the database connection

$userId = $_SESSION['user_id'];  // Get the logged-in user ID

try {
    // Fetch user data from the database
    $sql = "SELECT name, age, gender, phone_number, email FROM userinfo WHERE user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode($user);  // Return the user data as JSON
    } else {
        echo json_encode(['error' => 'User not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
