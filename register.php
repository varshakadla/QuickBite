<?php
include 'config.php'; // your DB connection

if (isset($_POST['register'])) {
    // Escape input
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $conn->real_escape_string(trim($_POST['password']));
    $contact = $conn->real_escape_string(trim($_POST['contact']));
    $address = $conn->real_escape_string(trim($_POST['address']));

    // Check if email exists
    $sql_check = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($sql_check);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        // Email already exists
        echo "<script>alert('Email already registered');</script>";
    } else {
        // Insert new user
        $sql_insert = "INSERT INTO users (username, email, password, contact, address) VALUES ('$username', '$email', '$password', '$contact', '$address')";
        if ($conn->query($sql_insert) === TRUE) {
    echo "<script>
            alert('Registration successful!');
            window.location.href = 'index.php';
          </script>";
} else {
    echo "Error: " . $conn->error;
}
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
 <link href="https://fonts.googleapis.com/css2?family=Solway&display=swap" rel="stylesheet">
 <style>
    body {
        height: 100%;
        width: 100%;    
        }
</style>
<body>
<div class="navbar">
  <ul>
    <li><a href="dashboard.php#home">Home</a></li>
    <li><a href="about.php">About Us</a></li>
    <li><a href="dashboard.php#popular" class="popular">Popular Food</a></li>
    <li><a href="contact.php">Contact Us</a></li>
    <li><a href="feedback.php">Feedback</a></li>
  </ul>
</div>

  <div class="form-container">
    <h2>Register</h2>
    <form method="POST">
        Username: <input type="text" name="username" required><br>
        Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        Contact: <input type="text" name="contact" required><br>
        Address: <input type="text" name="address" required><br>
        <button type="submit" name="register">Sign Up</button>
        <div style="text-align: center; margin-top: 10px;">
            <a href="index.php" style="text-decoration: none; font-size: 15px;">Already have an account? <strong>Login</strong></a>
        </div>
    </form>
    </div>
</body>
</html>
