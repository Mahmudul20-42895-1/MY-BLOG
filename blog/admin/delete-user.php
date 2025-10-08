<?php
session_start();
require_once 'config/database.php';

if(isset($_GET['id'])) {
    // fetch user from database
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM users WHERE id=$id LIMIT 1";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);

    // make sure we got back only one user
    if($user) {
        $avatar_name = $user['avatar'];
        $avatar_path = 'adimages/' . $avatar_name;
        // delete image if it exists
        if($avatar_name && file_exists($avatar_path)) {
            unlink($avatar_path);
        }
    }

    // delete user from database
    $delete_user_query = "DELETE FROM users WHERE id=$id";
    $delete_user_result = mysqli_query($connection, $delete_user_query);

    if(mysqli_errno($connection)) {
        $_SESSION['delete-user'] = "Could not delete user '{$user['firstname']} {$user['lastname']}'";
    } else {
        $_SESSION['delete-user-success'] = "User '{$user['firstname']} {$user['lastname']}' deleted successfully";
    }
}

header('location: ' . ROOT_URL . 'admin/manage-users.php');
die();
