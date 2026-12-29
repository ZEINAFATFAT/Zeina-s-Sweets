<?php
require "includes/db.php";

$msg = "";


if (isset($_POST['send-btn'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $msg = "<p class='error'>Please fill in all the fields.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "<p class='error'>Please enter a valid email address.</p>";
    } elseif (strlen($message) < 10) {
        $msg = "<p class='error'>Your message must have at least 10 characters.</p>";
    } else {

        $name    = $conn->real_escape_string($name);
        $email   = $conn->real_escape_string($email);
        $message = $conn->real_escape_string($message);

        $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
        $conn->query($sql);
        $msg = "<p class='success'>Thank you! We received your message.</p>";
    }
}

require "includes/header.php";
?>

<h2>Contact us</h2>
<p>Questions or feedback? Write to us.</p>

<?php echo $msg; ?>

<form method="post" action="contact.php" onsubmit="return validateContact()">
    <p id="error" class="error hidden"></p>

    <label for="name">Your name</label>
    <input type="text" id="name" name="name">

    <label for="email">Your email</label>
    <input type="email" id="email" name="email">

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="5"></textarea>

    <button type="submit" name="send-btn">Send</button>
</form>

<script src="js/validate.js"></script>

<?php require "includes/footer.php"; ?>
