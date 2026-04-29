<?php
session_start();
include_once '../include/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (empty($login) || empty($password)) {
        $_SESSION['error'] = "Всі поля обов'язкові для заповнення!";
        header('Location: register.php');
        exit();
    }

    if ($password !== $password_confirm) {
        $_SESSION['error'] = "Паролі не співпадають!";
        header('Location: register.php');
        exit();
    }

    try {
        $db = new PDO('mysql:host=localhost;dbname=idv_lore;charset=utf8', 'root', '');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
        $stmt->execute([':username' => $login]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['error'] = "Користувач з таким логіном вже існує!";
            header('Location: register.php');
            exit();
        }

        $role = ($login === 'admin') ? 'admin' : 'user';

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insertStmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        $insertStmt->execute([
            ':username' => $login,
            ':password' => $hashed_password,
            ':role' => $role
        ]);

        $_SESSION['success'] = "Реєстрація успішна! Тепер ви можете увійти.";
        header('Location: index.php');
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Помилка бази даних. Спробуйте пізніше."; // . $e->getMessage() for debugging
        header('Location: register.php');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}
?>
