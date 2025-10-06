<?php
// Database connection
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

    // SQL query to insert data into the database
    $sql = "INSERT INTO userdietinfo (name, age, gender, phone_number, email, password)
            VALUES ('$name', '$age', '$gender', '$phone_number', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("Location: bmi-calculator.html"); // Redirect to BMI calculator after successful sign-up
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>
