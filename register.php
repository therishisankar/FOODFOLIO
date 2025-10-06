<?php
// register.php - Registration script

include('connect.php');  // Include the database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);  // Hash the password

    // Insert user data into the database
    $sql = "INSERT INTO userinfo (name, age, gender, phone_number, email, password) VALUES (:name, :age, :gender, :phone_number, :email, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':age' => $age,
        ':gender' => $gender,
        ':phone_number' => $phone_number,
        ':email' => $email,
        ':password' => $password
    ]);

    // Get the newly registered user's ID
    $userId = $pdo->lastInsertId();
    
    // Start session and store user ID
    session_start();
    $_SESSION['user_id'] = $userId;

    // Redirect to profile page
    header("Location: profile.html");
    exit();
}
?>
