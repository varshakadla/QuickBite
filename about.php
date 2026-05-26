<!-- About Us Section -->
 <!DOCTYPE html>
<html>
<head>
    <title>QuickBit</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link href="https://fonts.googleapis.com/css2?family=Solway&display=swap" rel="stylesheet">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            background-color: rgba(0, 0, 0, 0.8);
            height: 50%;
}
        .about-all {           
            margin: 0;
            padding: 0;
        }
        .about-banner {
            position: relative;
            padding-top: 0%;
            background: url('https://static.vecteezy.com/system/resources/previews/038/998/617/non_2x/ai-generated-tomato-garlic-red-and-green-chili-peppers-black-pepper-cooking-composition-concept-on-a-white-background-with-copy-space-spicy-food-backdrop-photo.jpg') no-repeat center center/cover;
            height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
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
        .about-overlay {
            background-color: rgba(0, 0, 0, 0.8); /* Black transparent overlay */
            padding: 40px 60px;
            border-radius: 12px;
            text-align: center;
            color: white;
            max-width: 40%;
        }

        .about-overlay h2 {
            font-size: 45px;
            margin-bottom: 20px;
            color: #ffa500; /* Optional orange heading */
            font-family: "Solway", serif;
        }

        .about-overlay p {
            font-size: 20px;
            line-height: 1.6;
            word-spacing: 2px;
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        }

        .about-content {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 50px;
        background-color: #f2f2f2; /* Light background */
        gap: 40px;
        }

        .about-photo-frame {
        width: 30%;
        padding: 10px;
        }

        .about-photo-frame img {
        width: 100%;
        border: 5px solid #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }

        .about-description {
        width: 50%;
        padding: 50px;
        font-family: 'Solway', serif;
         background-color: rgba(255, 255, 255, 0.6); 
         box-shadow: 0 0 10px rgba(203, 203, 203, 0.3);
        }
        .about-description h3{
            font-family: 'Solway', serif;
            font-size: 40px; 
            padding-top:0%;
            margin:0%;      
        }
        .about-description p{
          font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
          font-size: 30px; 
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
       
}
.navbar ul {
    list-style: none;
    display:flex;
    justify-content: center;
    margin: 0;
    padding: 0;
    font-family: 'Solway', serif;
}
.navbar ul li {
    margin: 0 10px;
}

.navbar ul li a {
    color: white;
    text-decoration: none;
    font-size: 20px;
    padding: 8px 12px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.navbar ul li a:hover {
    background-color: #ffffff;
    color: black;
    border-radius: 5px;
}

.about-image-grid {
  display: flex;
  justify-content: space-around; /* space between images */
  align-items: center;
  gap: 10px;
  flex-wrap: wrap; /* allows responsiveness */
  background-color: #ffffff;
  margin: 0;
  padding: 0;
  grid-template-columns: repeat(4, 1fr); 
  height:auto;
}
.image-shadow{
 box-shadow: 0 4px 8px rgba(78, 78, 78, 0.3);
}
.grid-item {
    text-align: center;
    width:350px;
    height: 300px;
    margin-top: 80px;     
}

.grid-item img {
  width: 100%;
  border-radius: 10px;
  transition: transform 0.3s ease;
  height: 250px; /* fixed height to keep same level */
  object-fit: cover; /* crop images to fit box neatly */
  box-shadow: 0 4px 8px rgba(78, 78, 78, 0.3);

}

.grid-item img:hover {
  transform: scale(1.05);
}

.image-caption {
  margin-top: 8px;
  font-size: 20px;
  color:white;
  font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;

}

/* Animation styles (same as before) */
.animate-fade {
  opacity: 0;
  transform: scale(0.95);
  transition: all 0.8s ease;
}

.in-view {
  opacity: 1;
  transform: none;
}

/* Initial state */
.animate-left,
.animate-right {
  opacity: 0;
  transform: translateX(-50px);
  transition: all 0.8s ease-in-out;
}

.animate-right {
  transform: translateX(50px);
}

/* Final state when visible */
.in-view {
  opacity: 1;
  transform: translateX(0);
}


</style>
</head>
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
    <div class="about-all " id="about">
    <div class="about-banner">
    <div class="about-overlay">
    <h2>About Us</h2>
    <p>QuickBite brings your favorite food to your doorstep. We aim to make food delivery easy, fast, and enjoyable!</p>
  </div>
</div>
</div>

<div class="about-content">
  <div class="about-photo-frame animate-left">
    <img src="https://media.istockphoto.com/id/516329534/photo/last-straw.jpg?s=612x612&w=0&k=20&c=q9tScD01SPtN5QNAYgWG-ot4n_4hZXOgMStuFgmBFa8=" alt="About Us Photo">
  </div>
  <div class="about-description animate-right">
    <h3>Our Journey</h3>
    <p>QuickBite is built to make your cravings meet convenience...</p>
  </div>
</div>

<div class="about-image-grid">
  <div class="grid-item animate-fade">
    <div class="image-shadow">
    <img src="https://www.sapphiresolutions.net/blog/wp-content/uploads/2023/01/Top-10-On-Demand-Courier-Delivery-Apps.png" alt="Image 1">
    </div>
    <p class="image-caption">Fast Delivery</p>
  </div>
  <div class="grid-item animate-fade">
    <div class="image-shadow">
    <img src="https://media.istockphoto.com/id/1155240408/photo/table-filled-with-large-variety-of-food.jpg?s=612x612&w=0&k=20&c=uJEbKmR3wOxwdhQR_36as5WeP6_HDqfU-QmAq63OVEE=" alt="Image 2">
     </div>
    <p class="image-caption">Fresh Ingredients</p>
  </div>
  <div class="grid-item animate-fade">
    <div class="image-shadow">
    <img src="https://www.shutterstock.com/image-photo/assorted-fresh-dishes-buffet-spread-600nw-2398257309.jpg" alt="Image 3">
     </div>
    <p class="image-caption">Diverse Menu</p>
  </div>
  <div class="grid-item animate-fade">
    <div class="image-shadow">
    <img src="https://zeew.eu/wp-content/uploads/2024/07/360_F_481158291_IAWP14Ej6fJmh2ZNA6XQIr8gfKvaTEYp.jpg" alt="Image 4">
     </div>
    <p class="image-caption">Happy Customers</p>
  </div>
</div>



<script>
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
      }
    });
  }, {
    threshold: 0.1
  });
  document.querySelectorAll('.animate-left, .animate-right, .animate-fade').forEach((el) => {
    observer.observe(el);
  });
</script>

</body>
</html>
