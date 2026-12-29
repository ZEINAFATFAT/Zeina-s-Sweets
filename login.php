<?php
require "includes/db.php";

$msg = "";

if (isset($_POST['login-btn'])) {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $pass  = $_POST['password'];


    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        
        if (password_verify($pass, $row['password'])) {

            
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = $row['role'];

            header("Location: index.php"); 
            exit;
        }
    }
    $msg = "<p class='error'>Wrong email or password.</p>";
}

require "includes/header.php";
?>

<h2>Login</h2>

<?php echo $msg; ?>

<form method="post" action="login.php">
    <label for="email">Email</label>
    <input type="email" id="email" name="email">

    <label for="password">Password</label>
    <input type="password" id="password" name="password">

    <button type="submit" name="login-btn">Login</button>
</form>
<p>No account yet? <a href="register.php">Register</a></p>

<?php require "includes/footer.php"; ?>
