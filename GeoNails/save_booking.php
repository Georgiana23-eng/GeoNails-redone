<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO appointments (name, email, service, date, time, notes) 
            VALUES ('$name', '$email', '$service', '$date', '$time', '$notes')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='confirmation'>";
        echo "<h2>Booking confirmed!</h2>";
        echo "<p>You will receive a confirmation message shortly.</p>";
        echo "</div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else {
    echo "Form not submitted. Please use the booking form.";
}
?>

<link rel="stylesheet" href="style_save.css">

<footer>
  <p>© 2025 GeoNails All rights reserved</p>
</footer>
