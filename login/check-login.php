<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {
        $_SESSION['error'] = "Введіть логін та пароль.";
        header('location: index.php');
        exit();
    }

    try {
        $db = new PDO('mysql:host=localhost;dbname=idv_lore;charset=utf8', 'root', '');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Перевіряємо хешований пароль, або пряме співпадіння (якщо пароль введено вручну в БД без хешування)
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            // Успішний вхід
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('location: ../admin/index.php');
            } else {
                header('location: ../index.php'); // Звичайний користувач йде на головну
            }
            exit();
        } else {
            $_SESSION['error'] = "Невірний логін або пароль.";
            header('location: index.php');
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = "Помилка бази даних.";
        header('Location: index.php');
        exit();
    }
} else {
    header('location: index.php');
    exit();
}
?>