<?php
include_once 'config.php';

try {
    $db = new PDO('mysql:host=localhost;dbname=idv_lore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($sql);
    echo "Table 'users' checked/created successfully.<br>";

    // Check if admin exists, if not, create default admin
    $checkSql = "SELECT COUNT(*) FROM users WHERE role = 'admin'";
    $stmt = $db->query($checkSql);
    $adminCount = $stmt->fetchColumn();

    if ($adminCount == 0) {
        $insertSql = "INSERT INTO users (username, password, role) VALUES (:username, :password, 'admin')";
        $insertStmt = $db->prepare($insertSql);
        
        // Default admin: admin / 123
        $hashedPassword = password_hash('123', PASSWORD_DEFAULT);
        
        $insertStmt->execute([
            ':username' => 'admin',
            ':password' => $hashedPassword
        ]);
        echo "Default admin user created. Username: admin, Password: 123<br>";
    } else {
        echo "Admin user already exists.<br>";
    }

} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
