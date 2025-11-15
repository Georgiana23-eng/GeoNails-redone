<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GeoNails Gallery</title>
  <link rel="stylesheet" href="style_gallery.css">

  <!-- STIL NAVBAR DIRECT AICI, CA SA FIE SIGUR LA FEL CA PE CONTACT/SERVICES -->
  <style>
    .navbar {
        background-color: #444;
        overflow: hidden;
        padding: 10px 0;
        text-align: center;
        width: 100%;
    }

    .navbar a {
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        display: inline-block;
        font-weight: bold;
    }

    .navbar a:hover {
        background-color: #777;
    }

    .navbar a.active {
        background-color: #28a745;
        color: white;
    }
  </style>
</head>
<body>

<div class="navbar">
  <a href="index.php">Home</a>
  <a href="services.php">Services</a>
  <a href="gallery.php" class="active">Gallery</a>
  <a href="contact.php">Contact</a>
  <a href="booking.php">Book Online</a>
</div>

<div class="card">
  <h1>💅 Our Work at GeoNails 💅</h1>
  <p>Browse some of the nail designs and styles created with care and precision.</p>
  
  <div class="gallery">
    <?php
    $dir = "images/";
    $images = glob($dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
    foreach($images as $image) {
      echo "<div class='image-box'><img src='$image' alt='Nail design'></div>";
    }
    ?>
  </div>

  <a href="index.php" class="btn">🏠 Back to Home</a>
</div>

<footer class="footer">
  <p>© 2025 GeoNails | All rights reserved</p>
  <p>📞 Phone: 07761390965 | ✉️ Email: geonail@yahoo.com</p>
</footer>

</body>
</html>



