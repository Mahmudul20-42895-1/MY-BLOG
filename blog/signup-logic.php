<?php
session_start();
require 'config/database.php';

// get signup form data if signup button was clicked
if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $createpassword = $_POST['createpassword'];
    $confirmpassword = $_POST['confirmpassword'];
    $avatar = $_FILES['avatar'] ?? null;

    //validation Input values
    if (!$firstname) {
        $_SESSION['signup'] = "Please enter your first name";
    } elseif (!$lastname) {
        $_SESSION['signup'] = "Please enter your last name";
    } elseif (!$username) {
        $_SESSION['signup'] = "Please enter a username";
    } elseif (!$email) {
        $_SESSION['signup'] = "Please enter your email";
    } elseif (strlen($createpassword) < 8 || strlen($confirmpassword) < 8) {
        $_SESSION['signup'] = "Password must be at least 8 characters long";
    } elseif ($createpassword !== $confirmpassword) {
        $_SESSION['signup'] = "Passwords do not match";
    } elseif (!$avatar['name']) {
        $_SESSION['signup'] = "Please add an avatar";
    } else {
        // hash password
        $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);
        // check if user with same username or email already exists
        $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email' LIMIT 1";
        $user_check_result = mysqli_query($connection, $user_check_query);
        if(mysqli_num_rows($user_check_result) > 0) {
            $_SESSION['signup'] = "Username or email already exists";
        } else {
            //work on avatar 
            $time = time(); //make each image unique using current timestamp
            $avatar_name = $time . $avatar['name'];
            $avatar_tmp_name = $avatar['tmp_name'];
            $avatar_destination_path = 'images/' . $avatar_name;

            // make sure file is an image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $avatar_name);
            $extension = strtolower(end($extension));

            if (!in_array($extension, $allowed_files)) {
                $_SESSION['signup'] = "File should be png, jpg or jpeg";
            } elseif ($avatar['size'] > 1000000) {
                $_SESSION['signup'] = "File size too big. should be less than 1MB";
            } else {
                // upload avatar
                move_uploaded_file($avatar_tmp_name, $avatar_destination_path);

                // insert new user into users table
                $insert_user_query = "INSERT INTO users (firstname, lastname, username, email, password, avatar, is_admin) VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password', '$avatar_name', 0)";
                $insert_user_result = mysqli_query($connection, $insert_user_query);

                if(!mysqli_errno($connection)) {
                    $_SESSION['signup-success'] = "Registration successful! You can now sign in.";
                    header('location: ' . ROOT_URL . 'signin.php');
                    die();
                } else {
                    $_SESSION['signup'] = "Database error, please try again";
                }
            }
        }
    }

    // redirect back to signup page with form data if there was an error
    if (isset($_SESSION['signup'])) {
        $_SESSION['signup-data'] = $_POST; 
        header('location: ' . ROOT_URL . 'signup.php');
        die();
    }
} else {
    // if button was not clicked, redirect to signup page
    header('location: ' . ROOT_URL . 'signup.php');
    die();
}
?>