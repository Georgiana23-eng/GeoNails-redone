<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Appointment</title>
  <link rel="stylesheet" href="style_booking.css?v=2">

  <!-- Navbar STILAT DIRECT AICI, ca să fie la fel peste tot -->
  <style>
    .navbar {
        background-color: #444;
        padding: 10px 0;
        display: flex;
        justify-content: center;
        gap: 25px;
        width: 100%;
    }

    .navbar a {
        text-decoration: none;
        color: white;
        font-weight: bold;
        padding: 12px 20px;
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

<!-- NAVBAR -->
<div class="navbar">
    <a href="index.php">Home</a>
    <a href="services.php">Services</a>
    <a href="gallery.php">Gallery</a>
    <a href="contact.php">Contact</a>
    <a href="booking.php" class="active">Book Online</a>
</div>

<div class="form-container">
    <h1>Book an Appointment</h1>
    <form action="save_booking.php" method="POST">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="service">Service:</label>
        <select id="service" name="service" required>
            <option value="Builder Gel Overlay">Builder Gel Overlay</option>
            <option value="Extension Set">Extension Set</option>
            <option value="Removal + Fresh Set">Removal + Fresh Set</option>
            <option value="Shellac Manicure">Shellac Manicure</option>
            <option value="Express Pedicure">Express Pedicure</option>
        </select>

        <label for="date">Date:</label>
        <input type="date" id="date" name="date" required>

        <label for="time">Time:</label>
        <input type="time" id="time" name="time" required>

        <label for="notes">Notes (optional):</label>
        <textarea id="notes" name="notes" rows="3" placeholder="e.g. nail art preference or"></textarea>

        <button type="submit">Book Now</button>
    </form>
</div>

<footer>
  <p>© 2025 GeoNails | Phone: 07761390965 | Email: geonail@yahoo.com</p>
</footer>

</body>
</html>
