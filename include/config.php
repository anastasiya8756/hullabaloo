<?php
// Параметри підключення до БД 
$conn = mysqli_connect('localhost', 'root', '', 'idv_lore');

if (mysqli_connect_errno()) {
    echo 'Помилка підключення до БД: ' . mysqli_connect_error();
    exit();
}
?>