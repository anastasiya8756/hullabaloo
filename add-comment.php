<?php
session_start();
include_once 'include/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['login']) || !isset($_SESSION['user_id'])) {
        header('Location: login/index.php');
        exit();
    }

    $post_id = intval($_POST['post_id']);
    $user_id = intval($_SESSION['user_id']);
    $comment_text = trim($_POST['comment_text']);

    if (!empty($comment_text) && $post_id > 0) {
        try {
            $db = new PDO('mysql:host=localhost;dbname=idv_lore;charset=utf8', 'root', '');
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("INSERT INTO comments (post_id, user_id, comment_text) VALUES (:post_id, :user_id, :comment_text)");
            $stmt->execute([
                ':post_id' => $post_id,
                ':user_id' => $user_id,
                ':comment_text' => $comment_text
            ]);
        } catch (PDOException $e) {
            // Ignore error or log it. We just redirect back for now.
        }
    }

    header('Location: post.php?post_id=' . $post_id);
    exit();
} else {
    header('Location: index.php');
    exit();
}
?>
