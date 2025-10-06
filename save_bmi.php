<?php
session_start();

// Include your database connection file
include('connect.php'); // Make sure you have a valid DB connection

// Check if the form data is sent via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Get the BMI data, weight, height, and user_id
  $weight = $_POST['weight'];
  $height = $_POST['height'];
  $bmi = $_POST['bmi'];  // The calculated BMI value
  
  // Assuming the user is logged in and their user ID is stored in the session
  if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];  // Get the logged-in user ID
    
    // Prepare SQL query to update the user's BMI in the database
    $sql = "UPDATE userinfo bmi = :bmi WHERE id = :userId";

    try {
      // Prepare and execute the query
      $stmt = $pdo->prepare($sql);
    
      $stmt->bindParam(':bmi', $bmi);
      $stmt->bindParam(':userId', $userId);
      
      // Execute the query
      $stmt->execute();
      
      // Redirect to the next page (diet-preference.html)
      header("Location: diet-preference.html");
      exit();  // Stop further execution

    } catch (PDOException $e) {
      // Handle errors (e.g., display an error message)
      echo "Error: " . $e->getMessage();
    }
  } else {
    // If the user is not logged in
    echo "You must be logged in to calculate and save your BMI.";
  }
}
?>
