<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'include/config.php'; 
include_once 'include/function.php'; 
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hullabaloo Circus - Identity V Lore</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php" style="font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; color: #d4af37;">Hullabaloo Circus</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <?php 
        $menus = get_menu(); 
        foreach ($menus as $menu): ?>
          <li class="nav-item">
            <a class="nav-link" href="category.php?category_id=<?= $menu['id'] ?>"><?= $menu['title'] ?></a>
          </li>
        <?php endforeach; ?>
        
        <?php if (isset($_SESSION['login'])): ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li class="nav-item ml-lg-3">
                    <a class="nav-link btn btn-outline-warning text-warning btn-sm mt-1" href="admin/index.php">Адмінка</a>
                </li>
            <?php endif; ?>
            <li class="nav-item ml-lg-2">
                <span class="nav-link text-light mt-1" style="cursor: default;">Привіт, <?= htmlspecialchars($_SESSION['login']) ?>!</span>
            </li>
            <li class="nav-item ml-lg-2">
                <a class="nav-link btn btn-danger text-white btn-sm mt-1" href="admin/logout.php">Вихід</a>
            </li>
        <?php else: ?>
            <li class="nav-item ml-lg-3">
                <a class="nav-link btn btn-outline-primary text-primary btn-sm mt-1" href="login/index.php">Вхід</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>