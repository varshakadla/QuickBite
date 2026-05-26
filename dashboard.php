<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>QuickBit</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Solway&display=swap" rel="stylesheet">
    <style>
        body {
            background-image: url('https://images.pexels.com/photos/326281/pexels-photo-326281.jpeg?cs=srgb&dl=pexels-pixabay-326281.jpg&fm=jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: "Solway", serif;
            margin: 0;
            padding: 0;
            min-height: 100%;
            width: 100%;
        }
/* 
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            min-height: 100%;
            width: 100%;
           background-color: rgba(0, 0, 0, 0.6); 
            z-index: 0;
        } */


.dashboard-container, .top-right-links {
    position: relative;
    z-index: 1; 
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


        .dashboard-container {
            display: flex;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .dashboard-container h1 {
            font-family: "Solway", serif;
            margin-bottom: 20px;
            color:rgb(255, 255, 255);
            font-size: 100px;           
            position: absolute;
            top: 170px;
            right: 180px;
            text-align: right;
            letter-spacing: 4px;
            font-weight: bolder;
            font-stretch:extra-expanded;
            line-height: 90px;
            /* background-color: rgb(240, 125, 17);            */
        }
        
        .dashboard-container p {
            font-family: 'Segoe UI', sans-serif; 
            margin-bottom: 20px;
            color:rgb(255, 255, 255);
            font-size: 30px;           
            position: absolute;
            top: 320px;
            right: 180px;
            /* text-align:center; */
            /* text-shadow: 2px 2px 4px rgba(234, 233, 233, 0.5); */
            letter-spacing: 1px;
        }
        .welcome {
          width: 200px;
          height: 200px;
          /* top: 220px; 
            right: 190px; */
            padding: auto;
            margin: 0%;
        }
        .welcome p{
          font-family: 'Segoe UI', sans-serif; 
            /* margin-bottom: 70px; */
            color:rgb(255, 255, 255);
            font-size: 30px;           
            position:absolute;
            top: 160px; 
            right: 190px;
            background-color: rgb(240, 125, 17);
            letter-spacing: 1px;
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
    <li><a href="#popular">Popular Food</a></li>
    <li><a href="contact.php">Contact Us</a></li>
    <li><a href="#feedback">Feedback</a></li>
  </ul>
</div>
 
    <div class="dashboard-container" id="dashboard">
      <div class="welcome"><p>Welcome to</p></div>     
    <h1>QuickBite</h1>
    <p>Your favorite meals delivered to your doorstep!</p>
    </div>

<!-- popular food -->
<div class="food-section" id="popular">
<h2 style="color:white; margin-top: 5px; padding-top: 20px;">Popular Foods</h2>

<div class="food-grid">
    <div class="food-item"><img src="https://images.pexels.com/photos/2474661/pexels-photo-2474661.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Food 1"></div>
    <div class="food-item"><img src="https://d2rdhxfof4qmbb.cloudfront.net/wp-content/uploads/20180821150600/Indian-Breakfast.jpg" alt="Food 2"></div>
    <div class="food-item"><img src="https://melam.com/wp-content/uploads/2022/12/ambur-biriyani.jpg" alt="Food 3"></div>
    <div class="food-item"><img src="https://images.pexels.com/photos/2474658/pexels-photo-2474658.jpeg?cs=srgb&dl=pexels-marvin-ozz-1297854-2474658.jpg&fm=jpg" alt="Food 4"></div>
    <div class="food-item"><img src="https://images.pexels.com/photos/2664216/pexels-photo-2664216.jpeg" alt="Food 5"></div>
    <div class="food-item"><img src="https://i0.wp.com/flaevor.com/wp-content/uploads/2022/04/SambalFriedChickenBurger1.jpg" alt="Food 6"></div>
</div>
</div>
</body>
</html>




