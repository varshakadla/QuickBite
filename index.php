<?php
session_start();
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Solway&display=swap" rel="stylesheet">
</head>

<body>

<div class="navbar">
  <ul>
    <li><a href="dashboard.php#home">Home</a></li>
    <li><a href="about.php">About Us</a></li>
    <li><a href="dashboard.php#popular">Popular Food</a></li>
    <li><a href="contact.php">Contact Us</a></li>
    <li><a href="dashboard.php#feedback">Feedback</a></li>
  </ul>
</div>

<div class="form-container">
<form method="POST">
    <h2>Login</h2>

    Email:
    <input type="email" name="email" required><br>

    Password:
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>

    <div style="text-align:center;margin-top:10px;">
        <a href="register.php">Not registered yet? <strong>Register</strong></a>
    </div>
</form>
</div>

<?php
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    // ❌ Email not registered
    if ($res->num_rows == 0) {
        echo "<script>alert('This email is not registered. Please register first.');</script>";
    } else {
        $row = $res->fetch_assoc();

        // ❌ Wrong password
        if ($password != $row['password']) {
            echo "<script>alert('Incorrect password. Please try again.');</script>";
        } 
        // ✅ Correct login
        else {
            $_SESSION['username'] = $row['username'];

            // store login details
            $stmt_log = $conn->prepare("INSERT INTO login (email, password) VALUES (?, ?)");
            $stmt_log->bind_param("ss", $email, $password);
            $stmt_log->execute();

            echo "<script>
                    alert('Login successful!');
                    window.location.href='dashboard.php';
                  </script>";
            exit;
        }
    }
}
?>

</body>
</html>