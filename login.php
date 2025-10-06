<?php
// login.php - User login script

session_start();  // Start the session to store user data

include('connect.php');  // Include the database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect login data from the form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and execute the query to fetch the user from the database
    $sql = "SELECT user_id, name, password FROM userinfo WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    // Check if a user was found
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Password is correct, store user ID in the session
        $_SESSION['user_id'] = $user['user_id'];

        // Redirect to profile page
        header("Location: profile.html");
        exit();
    } else {
        // If login fails, show an error message
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>

  <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

  <form method="POST" action="login.php">
    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" required><br><br>

    <label for="password">Password:</label><br>
    <input type="password" name="password" id="password" required><br><br>

    <input type="submit" value="Login">
  </form>

  <p>Don't have an account? <a href="register.html">Register here</a></p>
</body>
</html>
