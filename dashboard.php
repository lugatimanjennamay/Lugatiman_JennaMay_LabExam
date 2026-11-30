
<?php
session_start();

if (empty($_SESSION["logged_in"]) ||
    !isset($_SESSION["user"])) {

    header("Location: index.php");
    exit();
}

$fullname = $_SESSION["user"]["fullname"];
$email = $_SESSION["user"]["email"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunshine - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="logo">☀ Sunshine</div>

        <h1>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h1>

        <p class="subtitle">
            We're happy to see you today.
        </p>

        <div class="success-message">
            Login successful!
        </div>

        <div class="profile-info">
            <p><strong>Full name:</strong></p>
            <p><?php echo htmlspecialchars($fullname); ?></p>

            <p><strong>Email address:</strong></p>
            <p><?php echo htmlspecialchars($email); ?></p>
        </div>

        <form method="POST" action="logout.php">
            <button type="submit" class="btn">
                Logout
            </button>
        </form>

    </div>

</body>
</html>
