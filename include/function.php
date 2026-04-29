<?php
function get_menu() {
    global $conn;
    $sql = "SELECT * FROM menu";
    $result = mysqli_query($conn, $sql);
    $menus = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $menus;
}

//функція для отримання всіх постів лору
function get_news() {
    global $conn;
    $sql = "SELECT * FROM news"; 
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function get_post_by_id($post_id) {
    global $conn;
    $post_id = mysqli_real_escape_string($conn, $post_id);
    $sql = "SELECT * FROM news WHERE id = '$post_id'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result); 
}

function delete_new ($post_id) {
    global $conn;
    $post_id = mysqli_real_escape_string($conn, $post_id);
    $sql = "DELETE FROM news WHERE id=" . $post_id;
    mysqli_query($conn, $sql);
}

function get_latest_news($limit = 3) {
    global $conn;
    // Сортуємо за ID по спаданню, щоб найновіші додані були першими
    $sql = "SELECT * FROM news ORDER BY id DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function update_post($post_id, $title, $content, $image, $datetime, $category_id) {
    global $conn;
    $post_id = mysqli_real_escape_string($conn, $post_id);
    $title = mysqli_real_escape_string($conn, $title);
    $content = mysqli_real_escape_string($conn, $content);
    $image = mysqli_real_escape_string($conn, $image);
    $datetime = mysqli_real_escape_string($conn, $datetime);
    $category_id = mysqli_real_escape_string($conn, $category_id);
    
    $sql = "UPDATE news SET title='$title', content='$content', image='$image', datatime='$datetime', category_id='$category_id' WHERE id=$post_id";
    return mysqli_query($conn, $sql);
}

function get_post_by_category($category_id) {
    global $conn;
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $sql = "SELECT * FROM news WHERE category_id = '$category_id'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function get_category_title($category_id) {
    global $conn;
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $sql = "SELECT title FROM menu WHERE id = '$category_id'";
    $result = mysqli_query($conn, $sql);
    $category = mysqli_fetch_assoc($result);
    return $category ? $category['title'] : "Категорія не знайдена";
}

function get_comments_by_post_id($post_id) {
    global $conn;
    $post_id = mysqli_real_escape_string($conn, $post_id);
    // Joining users table to get the username
    $sql = "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = '$post_id' ORDER BY c.created_at DESC";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return []; // Return empty array if error or table doesn't exist yet
    }
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function get_post_images($post_id) {
    global $conn;
    $post_id = mysqli_real_escape_string($conn, $post_id);
    $sql = "SELECT * FROM post_images WHERE post_id = '$post_id'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return [];
    }
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>