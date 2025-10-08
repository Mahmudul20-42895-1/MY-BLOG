<?php
session_start();
require 'config/database.php';
if(isset($_POST['submit'])) {
    //get form data 
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if(!$username) {
        $_SESSION['signin'] = "Please enter your username or email";
    } elseif (!$password) {
        $_SESSION['signin'] = "Please enter your password";
    } else {
        //fetch user from database
        $fetch_user_query = "SELECT * FROM users WHERE username='$username' OR email='$username'";
        $fetch_user_result = mysqli_query($connection, $fetch_user_query);
        if(mysqli_num_rows($fetch_user_result) === 1) {
            //convert the record to an associative array
            $user_record = mysqli_fetch_assoc($fetch_user_result);
            //verify password   
            $db_password = $user_record['password'];
            // compare passwords with database password
            if(password_verify($password, $db_password)) {
                // set session for access control
                $_SESSION['user-id'] = $user_record['id'];
                // set session if user is admin
                if($user_record['is_admin'] == 1) {
                    $_SESSION['is_admin'] = true;
                }
                //log user in
                header('Location: ' . ROOT_URL . 'admin/index.php');
                die();
            } else {
                $_SESSION['signin'] = "Invalid username or password";
            }
        } else {
            $_SESSION['signin'] = "Invalid username or password";
        }
    }
    // redirect to signin page with error
    $_SESSION['signin-data'] = $_POST;
    header('Location: ' . ROOT_URL . 'signin.php');
    die();
}
?>