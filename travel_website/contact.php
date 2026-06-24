<?php

include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact(name,email,message)
            VALUES('$name','$email','$message')";

    if($conn->query($sql)){
        echo "<script>alert('Message Submitted Successfully!');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>

    <div class="logo">
        Travel Explorer
    </div>

    <div class="menu">
        <a href="index.php">Home</a>
        <a href="destinations.php">Destinations</a>
        <a href="hotels.php">Hotels</a>
        <a href="essentials.php">Essentials</a>
        <a href="contact.php" class="active">Contact</a>
    </div>

</nav>
<div class="container">

<div class="contact-container">

   <div class="contact-image">
    <img src="images/contact us.jpg" alt="Contact Us">
</div>


    <div class="contact-form">

        <h2>Contact Us</h2>

        <form method="POST">

            <input type="text"
                   name="name"
                   placeholder="Your Name"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Your Email"
                   required>

            <textarea name="message"
                      rows="5"
                      placeholder="Your Message"
                      required></textarea>

            <button type="submit" name="submit">
                Send Message
            </button>

        </form>

    </div>

</div>

</div>

</body>
</html>