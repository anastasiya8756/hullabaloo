<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header('location: ../login/index.php');
    exit();
}

// Підключення через PDO до вашої бази idv_lore
$db = new PDO('mysql:host=localhost;dbname=idv_lore;', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Обробка головного зображення
if (isset($_FILES["image"]) && $_FILES["image"]["tmp_name"] != "") {
    move_uploaded_file($_FILES["image"]["tmp_name"], "../img/" . $_FILES["image"]["name"]);
    $fileName = "img/" . $_FILES["image"]["name"]; // Зберігаємо шлях без ../ для коректного відображення на сайті
} else {
    $fileName = "img/no-image.jpg"; // Fallback image
}

// SQL-запит на додавання (додано category_id)
$sql = "INSERT INTO news (title, content, image, datatime, category_id) VALUES (:title, :content, :image, :datetime, :category_id)";
$stmt = $db->prepare($sql);
$stmt->bindValue(":title", $_POST["title"]);
$stmt->bindValue(":content", $_POST["content"]);
$stmt->bindValue(":image", $fileName);
$stmt->bindValue(":datetime", $_POST["datetime"]);
$stmt->bindValue(":category_id", $_POST["category_id"]);
$stmt->execute();

$post_id = $db->lastInsertId();

// Обробка додаткових зображень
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
?>