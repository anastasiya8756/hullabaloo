<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}

include_once '../include/config.php';
include '../include/function.php';

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
    delete_new($post_id);
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>