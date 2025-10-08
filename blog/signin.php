
<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config/database.php';
$username_email = $_SESSION['signin-data']['username'] ?? null;
$password = $_SESSION['signin-data']['password'] ?? null;
unset($_SESSION['signin-data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Website</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>css/style.css">
    <!-- Unicons (Iconscout) CDN -->
<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
<!--Gogle font (Montserrat)-->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


</head>
<body>

<section class="form__section">
    <div class="container form__section-container">
        <h2> Sign In </h2>
        <?php if (isset($_SESSION['signup-success'])): ?>
    <div class="alert__message success ">
        <p>
            <?= $_SESSION['signup-success']; ?>
            <?php unset($_SESSION['signup-success']); ?>
        </p>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['signin'])): ?>
    <div class="alert__message error ">
        <p>
            <?= $_SESSION['signin']; ?>
            <?php unset($_SESSION['signin']); ?>
        </p>
    </div>
<?php endif; ?>


        <form action="<?= ROOT_URL ?>signin-logic.php" method="POST">
            <input type="text" name="username" value="<?= $username_email ?>"placeholder="Username or Email ">
            <input type="password" name="password" value="<?= $password ?>" placeholder="Password">
            <button type="submit" name="submit" class="btn">Sign In</button>
            <small> Don't have an account ? <a href="signup.php">Sign Up</a></small>
        </form>
    </div>
</section>
</body>
</html>