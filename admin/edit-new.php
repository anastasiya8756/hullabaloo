<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}

include_once '../include/config.php';
include '../include/function.php';

if (!isset($_GET['post_id'])) {
    header('Location: index.php');
    exit();
}

$post_id = $_GET['post_id'];
$post = get_post_by_id($post_id);

if (!$post) {
    echo "Пост не знайдено.";
    exit();
}

$categories = get_menu();
$extra_images = get_post_images($post_id);
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування новини</title>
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
        <div class="col-md-8"><h3>Редагування новини</h3></div>
        <div class="col-md-4 text-right">
            <a href="../index.php" class="btn btn-outline-secondary">Повернутися на сайт</a>
        </div>
    </div>

    <form action="update-new.php" method="post" enctype="multipart/form-data" onsubmit="return confirm('Зберегти зміни?')">
        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
        <div class="form-group">
            <label>Назва новини</label>
            <input name="title" type="text" class="form-control" value="<?= htmlspecialchars($post['title']) ?>" required>
        </div>
        <div class="form-group">
            <label>Категорія</label>
            <select name="category_id" class="form-control">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= $cat['title'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Текст новини</label>
            <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($post['content']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Поточне головне зображення</label><br>
            <?php 
                $img_path = str_replace('../', '', $post['image']);
                if (empty($img_path) || !file_exists("../".$img_path)) $img_path = 'img/no-image.jpg';
            ?>
            <img src="../<?= $img_path ?>" alt="Current Image" style="max-width: 200px; border: 1px solid #d4af37;" class="mb-2 rounded">
            <input type="hidden" name="old_image" value="<?= $post['image'] ?>">
        </div>
        <div class="form-group">
            <label>Змінити головне зображення (залиште порожнім, щоб не змінювати)</label>
            <input name="image" type="file" class="form-control-file text-light">
        </div>
        
        <div class="form-group mt-4">
            <label>Поточні додаткові зображення</label><br>
            <?php if (empty($extra_images)): ?>
                <p class="text-muted">Немає додаткових зображень.</p>
            <?php else: ?>
                <div class="d-flex flex-wrap">
                    <?php foreach ($extra_images as $img): ?>
                        <div class="m-2 text-center">
                            <img src="../<?= $img['image_path'] ?>" style="max-width: 150px; max-height: 150px; border: 1px solid #d4af37;" class="rounded mb-1"><br>
                            <label class="text-muted" style="font-size: 0.9rem;">
                                <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>"> Видалити
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="form-group border-top pt-3" style="border-color: #444 !important;">
            <label>Завантажити нові додаткові зображення (можна вибрати декілька)</label>
            <input name="extra_images[]" type="file" multiple class="form-control-file text-light">
        </div>

        <div class="form-group">
            <label>Дата публікації</label>
            <?php 
                $date = date('Y-m-d', strtotime($post['datatime']));
            ?>
            <input name="datetime" type="date" class="form-control" value="<?= $date ?>" required>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-4 mr-2">Зберегти зміни</button>
            <a href="index.php" class="btn btn-secondary btn-lg px-4">Скасувати</a>
        </div>
    </form>
</div>
</body>
</html>
