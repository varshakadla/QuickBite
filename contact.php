<?php
// Include your DB connection file (adjust the path as needed)
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $contact = $conn->real_escape_string(trim($_POST['contact']));
    $address = $conn->real_escape_string(trim($_POST['address']));
    $message = $conn->real_escape_string(trim($_POST['message']));


    // Insert into DB
    $sql = "INSERT INTO contact_messages (name, email, contact, address, message) VALUES ('$name', '$email', '$contact','$address','$message')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you for contacting us!'); window.location.href='contact.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuickBit</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Solway&display=swap" rel="stylesheet">
    <style>
        
    body {
        background-size:cover; 
        background-position: center;
        background-repeat: no-repeat; 
        font-family: "Solway", serif;
        width: 100%;  
        margin: 0;
        padding: 0; 
        background: url('https://img.freepik.com/premium-photo/black-kitchen-background-with-spices-plate-top-view-free-space-your-text-rustic-style_187166-8320.jpg?ga=GA1.1.2081357011.1719738453&semt=ais_hybrid&w=740') no-repeat center center/cover;
    }

    body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.6); /* Black with 60% opacity */
            z-index: 0;
        }

    .navbar {
    padding: 15px 0;
    position: relative;
    top: 0;
    z-index: 888;
    flex: 0 0 auto;
    display:flex;
    width: fit-content;         
    margin: auto;
    /* background:rgb(0, 0, 0); */
    
}
.navbar ul {
    list-style: none;
    display:flex;
    justify-content: center;
    margin: 0;
    padding: 0;
    position: relative;
}
.navbar ul li {
    margin: 0 10px;
    position: relative;
}

.navbar ul li a {
    color: white;
    text-decoration: none;
    font-size: 20px;
    padding: 8px 12px;
    transition: background-color 0.3s ease, color 0.3s ease;
    position: relative;
}

.navbar ul li a:hover {
    background-color: #ffffff;
    color: black;
    border-radius: 5px;
}

 .top-right-links {
  position: absolute;
  top: 20px;
  right: 20px;
}

.top-right-links a {
  text-decoration: none;
  color: white;
  margin-left: 20px;
  font-weight: bold;
  font-size: 16px;
  padding: 8px 16px;
  border-radius: 6px;
  transition: 0.3s ease;
  background-color:rgb(240, 125, 17);
  border: 1px solid white;
}

.top-right-links a:hover {
  background-color: white;
  color: black;
  text-decoration: none;
}

  
.contact-section {
  padding: 60px 20px;
  text-align: left;
  background-color: rgba(255, 255, 255, 0.5); /* semi-transparent white */
  width: 40%;
  height: 70%;
  margin: 50px 0 50px 50px; 
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  position: relative;
}
   
    .contact-section h2 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #f57c00;
    }
.contact-section p {
        font-size: 40px;
        margin: 0%;
        color:rgb(0, 0, 0);
        text-align: center;
        word-spacing: 3px;
        font-family: Monaco, Consolas, 'Courier New', monospace;
        font-weight: bold;
    }

    .contact-form {
      max-width: 500px;
      margin: 0 auto;
      text-align: left;
      
    }
    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      font-family: "Solway", serif;
    }

    .contact-form button {
      padding: 12px 20px;
      background-color: #f57c00;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      font-family: "Solway", serif;
    }

    .contact-form button:hover {
      background-color:rgb(0, 0, 0);
    }

    .contact-info-box {
      position: absolute;
      right: 30px;
      top: 25%;
      width: 40%;
      height: 40%;
      background-color: rgba(0, 0, 0, 0.75);
      color: white;
      padding: 20px;
      border-radius: 15px;
      font-family: 'Monaco', monospace;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .contact-info-box h2 {
      font-size: 35px;
      margin-bottom: 15px;
      color: #ffb347;
    }

    .contact-info-box p {
      margin: 10px 0;
      font-size: 20px;
    }

    .contact-info-box a {
      color: #fff;
      text-decoration: none;
    }


  </style>
</head>
<body>

<div class="top-right-links">
  <a href="register.php" class="btn-link">Register</a>
  <a href="index.php" class="btn-link">Login</a>
</div>

  <div class="navbar">
  <ul>
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="about.php">About Us</a></li>
    <li><a href="dashboard.php#popular">Popular Food</a></li>
    <li><a href="contact.php">Contact Us</a></li>
    <li><a href="#feedback">Feedback</a></li>
  </ul>
</div>


  <div class="contact-section">
    <p>Want to know more?</p>
        <p>Reach out us</p>
    <div class="contact-form">
      <form method="POST" action="" class="form-text">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="text" name="contact" placeholder="Contact No" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea rows="5" name="message" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>

  <div class="contact-info-box">
  <h2>Ask anything about us!</h2>
  <p><strong>🌐 Website:</strong> <a href="http://localhost/Register_Login/dashboard.php" target="_blank">QuickBit.com</a></p><br/>
  <p><strong>📞 Phone:</strong> +91 98765 43210</p><br/>
  <p><strong>✉️ Email:</strong> support@quickbite.com</p><br/>
  <p><strong>📍 Address:</strong> #123, Food Street, Tasty Town, Karnataka, India</p>
</div>

</body>
</html>
