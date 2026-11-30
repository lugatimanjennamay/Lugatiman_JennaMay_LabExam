
<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!isset($_SESSION["user"])) {

        $error = "No registered account found. Please register first.";

    } elseif (
        $email === $_SESSION["user"]["email"] &&
        password_verify($password, $_SESSION["user"]["password"])
    ) {

        session_regenerate_id(true);
        $_SESSION["logged_in"] = true;

        header("Location: dashboard.php");
        exit();

    } else {

        $error = "Incorrect email or password.";

    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunshine - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <div class="logo">☀️ Sunshine</div>

        <h1>Welcome back!</h1>

        <p class="subtitle">
            A brighter day starts here.
        </p>

<?php if (!empty($error)): ?>
    <div class="error-message" role="alert">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

        
<form method="POST" action="index.php">

    <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email"
               placeholder="Enter your email" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               placeholder="Enter your password" required>
    </div>

    <button type="submit" class="btn">Login</button>

</form>

<p class="switch-page">
    Don't have an account?
    <a href="register.php">Register</a>
</p>


    </div>

</body>
</html>
