<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once 'header.php'; 

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
    $post = get_post_by_id($post_id);
    if (!$post) {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}

$comments = get_comments_by_post_id($post_id);
$extra_images = get_post_images($post_id);
?>

<div class="container mt-5 mb-5">
    <div class="card bg-dark text-light shadow-lg p-4 mb-4" style="border: 1px solid #d4af37;">
        
        <div class="row">
            
           <div class="col-md-4 text-center">
                <?php 
                    $img_path = str_replace('../', '', $post['image']);
                    if (empty($img_path) || !file_exists($img_path)) $img_path = 'img/no-image.jpg';
                ?>
                <img src="<?= $img_path; ?>" class="img-fluid rounded mb-3 shadow" style="border: 1px solid #d4af37;" alt="<?= $post['title']; ?>">
                
                <?php if (!empty($extra_images)): ?>
                    <?php foreach ($extra_images as $img): ?>
                        <img src="<?= str_replace('../', '', $img['image_path']) ?>" class="img-fluid rounded mb-3 shadow" style="border: 1px solid #d4af37;" alt="Додаткове зображення">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="col-md-8 pl-md-4">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-title mb-0" style="color: #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 2.5rem;">
                        <?= $post['title']; ?>
                    </h2>
                    
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <div>
                            <a href="admin/edit-new.php?post_id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-warning">Редагувати</a>
                            <a href="admin/delete-new.php?post_id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Ви впевнені, що хочете видалити цей пост?')">Видалити</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <hr style="border-color: #d4af37; margin-left: 0; width: 30%;">
                
                <p class="card-text mt-4" style="font-size: 1.1rem; line-height: 1.8;">
                    <?= nl2br($post['content']); ?> 
                </p>
                
                <div class="mt-5">
                    <a href="index.php" class="btn" style="color: #d4af37; border: 1px solid #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; transition: 0.3s;" onmouseover="this.style.backgroundColor='#d4af37'; this.style.color='#1a1a1a';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#d4af37';">
                        &larr; Повернутися на головну
                    </a>
                </div>

            </div> 
        </div> 
    </div>

    <!-- Блок коментарів -->
    <div class="card bg-dark text-light shadow-lg p-4" style="border: 1px solid #d4af37;">
        <h3 style="color: #d4af37; font-family: 'Cormorant Garamond', serif;">Коментарі (<?= count($comments) ?>)</h3>
        <hr style="border-color: #d4af37;">

        <div class="comments-list mb-4">
            <?php if (empty($comments)): ?>
                <p class="text-muted">Поки що немає коментарів. Будьте першим!</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment mb-3 pb-3" style="border-bottom: 1px solid #333;">
                        <div class="d-flex justify-content-between">
                            <strong style="color: #d4af37;"><?= htmlspecialchars($comment['username']) ?></strong>
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></small>
                        </div>
                        <div class="mt-2 text-light" style="font-size: 1rem;">
                            <?= nl2br(htmlspecialchars($comment['comment_text'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['login'])): ?>
            <form action="add-comment.php" method="POST">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <div class="form-group">
                    <label for="comment_text" style="color: #d4af37;">Залишити коментар:</label>
                    <textarea class="form-control bg-dark text-light" id="comment_text" name="comment_text" rows="3" style="border: 1px solid #555;" required></textarea>
                </div>
                <button type="submit" class="btn btn-outline-danger" style="border-color: #d4af37; color: #d4af37;">Відправити</button>
            </form>
        <?php else: ?>
            <div class="alert alert-secondary bg-dark text-light" style="border-color: #555;">
                <a href="login/index.php" style="color: #d4af37;">Увійдіть</a> або <a href="login/register.php" style="color: #d4af37;">зареєструйтесь</a>, щоб залишати коментарі.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once 'footer.php'; ?>