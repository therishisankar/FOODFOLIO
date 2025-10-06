<?php
// Database connection settings
$servername = "localhost";
$username = "root"; // default XAMPP username
$password = "root"; // default XAMPP password; change if you modified it
$dbname = "foodfolio";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
$dietType = $input['dietType'];
$goal = $input['goal'];

// Determine calorie range based on goal
if ($goal === 'weight gain') {
    $calorieRange = '>= 500'; // High-calorie foods
} else if ($goal === 'fat loss') {
    $calorieRange = '<= 300'; // Low-calorie foods
} else {
    $calorieRange = ''; // Adjust for other goals as needed
}

// Prepare SQL query
$sqlQuery = "SELECT food_name, calories FROM food WHERE food_type = ? AND calories $calorieRange";
$stmt = $conn->prepare($sqlQuery);
$stmt->bind_param("s", $dietType);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results
$foods = [];
while ($row = $result->fetch_assoc()) {
    $foods[] = $row;
}

// Close connection
$stmt->close();
$conn->close();

// Return results as JSON
header('Content-Type: application/json');
echo json_encode($foods);
?>
