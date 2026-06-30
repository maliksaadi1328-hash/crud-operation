<?php
session_start();
include("db.php");

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: display.php");
    exit();
}

$id = $_GET['id'];

// Delete record
$stmt = $con->prepare("DELETE FROM users WHERE id = ?");

if ($stmt->execute([$id])) {
    $_SESSION['success'] = "Record has been deleted successfully!";
} else {
    $_SESSION['error'] = "Failed to delete the record.";
}

header("Location: display.php");
exit();
?>