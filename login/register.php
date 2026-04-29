<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h3 class="mb-0">Реєстрація</h3>
                </div>
                <div class="card-body">
                    <?php
                    session_start();
                    if (isset($_SESSION['error'])) {
                        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                        unset($_SESSION['error']);
                    }
                    ?>
                    <form action="check-register.php" method="post">
                        <div class="form-group">
                            <label>Логін</label>
                            <input type="text" name="login" class="form-control" required minlength="3">
                        </div>
                        <div class="form-group">
                            <label>Пароль</label>
                            <input type="password" name="password" class="form-control" required minlength="3">
                        </div>
                        <div class="form-group">
                            <label>Підтвердження паролю</label>
                            <input type="password" name="password_confirm" class="form-control" required minlength="3">
                        </div>
                        <button type="submit" class="btn btn-primary">Зареєструватися</button>
                        <a href="index.php" class="btn btn-secondary">Вже є акаунт? Увійти</a>
                        <a href="../index.php" class="btn btn-link">Повернутися на сайт</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
