<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if ID is provided and not deleting self
if (isset($_GET['id']) && $_GET['id'] != $_SESSION['user_id']) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
}

header("Location: register.php");
exit;
?>