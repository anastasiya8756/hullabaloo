<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}
include_once '../include/config.php';
include '../include/function.php';

$categories = get_menu();
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додання новини</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #1a1a1a;
            color: #eee;
            font-family: 'Cormorant Garamond', serif;
        }
        h3 { color: #d4af37; }
        .form-control, .form-control-file { 
            background-color: #2c2c2c; 
            border: 1px solid #555; 
            color: #eee; 
        }
        .form-control:focus {
            background-color: #333;
            border-color: #d4af37;
            color: #eee;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
        label { color: #d4af37; font-size: 1.2rem; }
        .btn-outline-secondary { color: #d4af37; border-color: #d4af37; }
        .btn-outline-secondary:hover { background-color: #d4af37; color: #1a1a1a; }
        .btn-primary { background-color: #8b0000; border-color: #8b0000; color: #d4af37; }
        .btn-primary:hover { background-color: #5c0000; border-color: #5c0000; color: #d4af37; }
        .btn-secondary { background-color: #444; border-color: #444; color: #eee; }
        .btn-secondary:hover { background-color: #222; border-color: #222; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5 p-4 bg-dark rounded shadow-lg" style="border: 1px solid #d4af37;">
    <div class="row align-items-center mb-4 border-bottom pb-3" style="border-color: #444 !important;">
        <div class="col-md-8"><h3>Додання нової новини</h3></div>
        <div class="col-md-4 text-right">
            <a href="../index.php" class="btn btn-outline-secondary">Повернутися на сайт</a>
        </div>
    </div>
    
    <form action="check-new.php" method="post" enctype="multipart/form-data" onsubmit="return confirm('Ви впевнені, що хочете додати цю новину?')">
        <div class="form-group">
            <label>Назва новини</label>
            <input name="title" type="text" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Категорія</label>
            <select name="category_id" class="form-control">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['title'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Текст новини</label>
            <textarea name="content" class="form-control" rows="6" required></textarea>
        </div>
        <div class="form-group">
            <label>Головне зображення</label>
            <input name="image" type="file" class="form-control-file text-light">
        </div>
        <div class="form-group">
            <label>Додаткові зображення (можна вибрати декілька)</label>
            <input name="extra_images[]" type="file" multiple class="form-control-file text-light">
        </div>
        <div class="form-group">
            <label>Дата публікації</label>
            <input name="datetime" type="date" class="form-control" required>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-4 mr-2">Створити новину</button>
            <a href="index.php" class="btn btn-secondary btn-lg px-4">Назад</a>
        </div>
    </form>
</div>
</body>
</html>