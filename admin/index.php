<?php
session_start();

// Захист від несанкціонованого доступу
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}

include_once '../include/config.php'; // Підключення бази даних
include '../include/function.php';   // Підключення функцій
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #1a1a1a;
            color: #eee;
            font-family: 'Cormorant Garamond', serif;
        }
        h2, h3 { color: #d4af37; }
        .table { color: #eee; }
        .table thead th { border-bottom: 2px solid #d4af37; border-top: none; }
        .table td, .table th { border-top: 1px solid #444; }
        .btn-outline-secondary { color: #d4af37; border-color: #d4af37; }
        .btn-outline-secondary:hover { background-color: #d4af37; color: #1a1a1a; }
        .btn-primary, .btn-success { background-color: #8b0000; border-color: #8b0000; color: #d4af37; }
        .btn-primary:hover, .btn-success:hover { background-color: #5c0000; border-color: #5c0000; color: #d4af37; }
        .btn-info { background-color: transparent; border-color: #d4af37; color: #d4af37; }
        .btn-info:hover { background-color: #d4af37; color: #1a1a1a; }
        .btn-danger { background-color: transparent; border-color: #ff4500; color: #ff4500; }
        .btn-danger:hover { background-color: #ff4500; color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-dark rounded shadow-lg" style="border: 1px solid #d4af37;">
    <div class="row align-items-center mb-4">
        <div class="col-md-7"><h2>Адміністративна панель</h2></div>
        <div class="col-md-5 text-right">
            <a href="../index.php" class="btn btn-outline-secondary mr-2">Повернутися на сайт</a>
            <a href="logout.php" class="btn btn-primary">Вихід</a>
        </div>
    </div>
    <table class="table mt-4">
        <thead>
            <tr>
                <th>№</th>
                <th>Назва новини</th>
                <th colspan="2">Додаткові опції</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $posts = get_news(); // Отримання списку новин
            foreach ($posts as $post): ?>
            <tr>
                <td><?= $post['id'] ?></td>
                <td style="font-size: 1.2rem;"><?= $post['title'] ?></td>
                <td><a href="edit-new.php?post_id=<?= $post['id'] ?>" class="btn btn-sm btn-info">Редагувати</a></td>
                <td><a href="delete-new.php?post_id=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Ви впевнені, що хочете видалити цю новину?')">Видалити</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="mt-4 text-center">
        <a href="add-new.php" class="btn btn-success btn-lg px-5">Додати новину</a>
    </div>
</div>
</body>
</html>