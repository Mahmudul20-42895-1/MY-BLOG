<?php
session_start();
require_once 'config/database.php';

if(isset($_POST['submit'])) {
    // Get update data
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);

    // Check for empty values
    if (!$firstname || !$lastname) {
        $_SESSION['edit-user'] = "Invalid Admin Data";
    } else {
        // Update user in database
        $query = "UPDATE users SET firstname='$firstname', lastname='$lastname', is_admin='$is_admin' WHERE id=$id LIMIT 1";
        $result = mysqli_query($connection, $query);

        if(mysqli_errno($connection)) {
            $_SESSION['edit-user'] = "Failed to update user";
        } else {
            $_SESSION['edit-user-success'] = "User $firstname $lastname updated successfully";
        }
    }
    // Always redirect back to manage-users.php
    header('location: ' . ROOT_URL . 'admin/manage-users.php');
    exit;
} else {
    header('location: ' . ROOT_URL . 'admin/manage-users.php');
    exit;
}