<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
$servername = "localhost";  // MySQL server
$username = "root";         // MySQL username
$password = "";             // MySQL password (blank for default in XAMPP)
$dbname = "foodfolio";      // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password

    // Prepare the SQL query to insert data into the userinfo table
    $stmt = $conn->prepare("INSERT INTO userinfo (name, age, gender, phone_number, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    
    // Check if the prepared statement is successful
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    
    // Bind the parameters (the 's' stands for string, 'i' stands for integer)
    $stmt->bind_param("sissss", $name, $age, $gender, $phone_number, $email, $password);

    // Execute the query and check if it was successful
    if ($stmt->execute()) {
        // Redirect to bmi-calculator.html after successful signup
        header("Location: bmi-calculator.html");
        exit();  // Make sure no further code is executed
    } else {
        echo "Error: " . $stmt->error;  // Display error if the query failed
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
