
<?php
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (empty($fullname) || empty($email) ||
        empty($password) || empty($confirm_password)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        $_SESSION["user"] = [
    "fullname" => $fullname,
    "email" => $email,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

        $success = "Registration successful! You may now login.";

    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunshine - Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="logo">☀️ Sunshine</div>

        <h1>Create account</h1>

        <p class="subtitle">
            Start your sunny journey.
        </p>

    
<?php if (!empty($error)): ?>
    <div class="error-message" role="alert">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-message" role="status">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>


        
<form method="POST" action="register.php">

    <div class="form-group">
        <label for="fullname">Full name</label>
        <input type="text" id="fullname"
               name="fullname"
               placeholder="Enter your full name"
               required>
    </div>

    
<div class="form-group">
    <label for="email">Email address</label>
    <input type="email" id="email" name="email"
           placeholder="Enter your email" required>
</div>

<div class="form-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password"
           placeholder="Create your password"
           minlength="8" required>
</div>

<div class="form-group">
    <label for="confirm_password">Confirm password</label>
    <input type="password" id="confirm_password"
           name="confirm_password"
           placeholder="Confirm your password"
           minlength="8" required>
</div>


    <button type="submit" class="btn">
        Register
    </button>

</form>


        <p class="switch-page">
            Already have an account?
            <a href="index.php">Login</a>
        </p>

    </div>

</body>
</html>
