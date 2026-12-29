<?php
require "includes/db.php";

$msg = "";

if (isset($_POST['register-btn'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if (empty($name) || empty($email) || empty($pass)) {
        $msg = "<p class='error'>Please fill in all the fields.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "<p class='error'>Please enter a valid email address.</p>";
    } elseif (strlen($pass) < 6) {
        $msg = "<p class='error'>Password must have at least 6 characters.</p>";
    } else {
        $name  = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);

        
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hash')";

        if ($conn->query($sql) === TRUE) {
            $msg = "<p class='success'>Account created! You can <a href='login.php'>log in</a> now.</p>";
        } else {
    
            $msg = "<p class='error'>This email is already registered.</p>";
        }
    }
}

require "includes/header.php";
?>

<h2>Create an account</h2>

<?php echo $msg; ?>

<form method="post" action="register.php" onsubmit="return validateRegister()">
    <p id="error" class="error hidden"></p>

    <label for="name">Name</label>
    <input type="text" id="name" name="name">

    <label for="email">Email</label>
    <input type="email" id="email" name="email">

    <label for="password">Password (at least 6 characters)</label>
    <input type="password" id="password" name="password">

    <button type="submit" name="register-btn">Register</button>
</form>
<p>Already have an account? <a href="login.php">Log in</a></p>

<script src="js/validate.js"></script>

<?php require "includes/footer.php"; ?>
