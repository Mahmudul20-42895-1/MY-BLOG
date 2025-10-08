<?php
session_start();
require 'config/database.php';

if(isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'];
    $title = mysqli_real_escape_string($connection, filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $body = mysqli_real_escape_string($connection, filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $thumbnail = $_FILES['thumbnail'];

    if(!$title) {
        $_SESSION['add-post'] = "Enter Post Title";
    } elseif(!$body) {
        $_SESSION['add-post'] = "Enter Post Body";
    } elseif(!$category_id) {
        $_SESSION['add-post'] = "Select a Post Category";
    } elseif($thumbnail['name'] == '') {
        $_SESSION['add-post'] = "Choose Post Thumbnail";
    } else {
        // Work on thumbnail
        $time = time();
        $original_name = basename($thumbnail['name']);
        $thumbnail_name = $time . $original_name;
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = 'blimages/' . $thumbnail_name;

        // Make sure file is an image
        $allowed_files = ['png', 'jpg', 'jpeg'];
        $extension = strtolower(pathinfo($thumbnail_name, PATHINFO_EXTENSION));
        if(in_array($extension, $allowed_files)) {
            // Make sure image is not too large (2mb+)
            if($thumbnail['size'] < 2000000 && $thumbnail['error'] === 0) {
                // Upload image
                if(!move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path)) {
                    $_SESSION['add-post'] = "Failed to upload image. Check folder permissions.";
                }
            } else {
                $_SESSION['add-post'] = "File size too large. Should be less than 2MB";
            }
        } else {
            $_SESSION['add-post'] = "File should be png, jpg, or jpeg";
        }
    }

    // Redirect back to add-post.php if there was any problem
    if(isset($_SESSION['add-post'])) {
        $_SESSION['add-post-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-post.php');
        exit;
    } else {
        // Insert into database
        if($is_featured == 1) {
            $zero_all_is_featured_query = "UPDATE posts SET is_featured=0";
            mysqli_query($connection, $zero_all_is_featured_query);
        }
        $query = "INSERT INTO posts (title, body, category_id, thumbnail, is_featured, author_id) VALUES ('$title', '$body', $category_id, '$thumbnail_name', $is_featured, $author_id)";
        $result = mysqli_query($connection, $query);

        if($result) {
            $_SESSION['add-post-success'] = "Post $title added successfully";
            header('location: ' . ROOT_URL . 'admin/index.php');
            exit;
        } else {
            $_SESSION['add-post'] = "Failed to add post: " . mysqli_error($connection);
            $_SESSION['add-post-data'] = $_POST;
            header('location: ' . ROOT_URL . 'admin/add-post.php');
            exit;
        }
    }
} else {
    // If submit button was not clicked, redirect to add-post page
    header('location: ' . ROOT_URL . 'admin/add-post.php');
    exit;
}