
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    unset($_SESSION["logged_in"]);
    session_regenerate_id(true);
}

header("Location: index.php");
exit();
?>
