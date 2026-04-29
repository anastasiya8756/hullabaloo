<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}

include_once '../include/config.php';
include '../include/function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $datetime = $_POST['datetime'];
    $category_id = $_POST['category_id'];
    $image = $_POST['old_image'];

    $db = new PDO('mysql:host=localhost;dbname=idv_lore;', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Обробка головного зображення
    if (isset($_FILES["image"]) && $_FILES["image"]["tmp_name"] != "") {
        $file_name = basename($_FILES["image"]["name"]);
        $upload_path = "../img/" . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $upload_path)) {
            $image = "img/" . $file_name; // Шлях відносно кореня
        }
    }

    if (update_post($post_id, $title, $content, $image, $datetime, $category_id)) {
        
        // Видалення вибраних додаткових зображень
        if (isset($_POST['delete_images']) && is_array($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $img_id) {
                // Можна також додати логіку видалення фізичного файлу з диска (unlink)
                $delStmt = $db->prepare("DELETE FROM post_images WHERE id = :id AND post_id = :post_id");
                $delStmt->execute([':id' => $img_id, ':post_id' => $post_id]);
            }
        }

        // Завантаження нових додаткових зображень
        if (isset($_FILES['extra_images'])) {
            $total = count($_FILES['extra_images']['name']);
            for ($i = 0; $i < $total; $i++) {
                $tmpFilePath = $_FILES['extra_images']['tmp_name'][$i];
                if ($tmpFilePath != "") {
                    $newFileName = $_FILES['extra_images']['name'][$i];
                    $newFilePath = "../img/" . $newFileName;
                    if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                        $dbPath = "img/" . $newFileName;
                        $imgStmt = $db->prepare("INSERT INTO post_images (post_id, image_path) VALUES (:post_id, :image_path)");
                        $imgStmt->execute([':post_id' => $post_id, ':image_path' => $dbPath]);
                    }
                }
            }
        }

        header("Location: index.php");
        exit();
    } else {
        echo "Помилка при оновленні поста.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
