<?php
session_start();
require_once 'config/database.php';

if(isset($_POST['submit'])) {
    // Get form data
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Check for empty values
    if(!$title) {
        $_SESSION['edit-category'] = "Enter Title";
    } elseif(!$description) {
        $_SESSION['edit-category'] = "Enter Description";
    } else {
        // Update category in database
        $query = "UPDATE categories SET title='$title', description='$description' WHERE id=$id LIMIT 1";
        $result = mysqli_query($connection, $query);
        if(!$result) {
            $_SESSION['edit-category'] = "Failed to update category: " . mysqli_error($connection);
        } else {
            $_SESSION['edit-category-success'] = "Category $title updated successfully";
        }
    }
}
header('location: ' . ROOT_URL . 'admin/manage-categories.php');
exit;