<?php 
include_once 'header.php'; 

if (isset($_GET['category_id'])) {
    $category_id = $_GET['category_id'];
    $posts = get_post_by_category($category_id); 
    $category_title = get_category_title($category_id);
} else {
    header('Location: index.php');
    exit();
}
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-12 mb-5">
            <h2 class="text-center" style="color: #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 3rem;">
                <?= $category_title ?>
            </h2>
            <hr style="border-color: #d4af37; width: 50%;">
        </div>
    </div>

    <div class="row">
        <?php if(empty($posts)): ?>
            <div class='col-12 mt-5'>
                <h4 class='text-white text-center'>У цій категорії поки що немає записів.</h4>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): 
                $img_path = str_replace('../', '', $post['image']);
                if (empty($img_path) || !file_exists($img_path)) $img_path = 'img/no-image.jpg';
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 bg-dark text-light shadow" style="border: 1px solid #333; transition: 0.3s;" onmouseover="this.style.borderColor='#d4af37';" onmouseout="this.style.borderColor='#333';">
                        
                        <img src="<?= $img_path; ?>" class="card-img-top" alt="<?= $post['title']; ?>" 
                             style="width: 100%; height: auto; border-bottom: 1px solid #d4af37;">
                        
                        <div class="card-body d-flex flex-column p-3">
                            <h5 class="card-title" style="color: #d4af37; font-family: 'Cormorant Garamond', serif;">
                                <?= $post['title']; ?>
                            </h5>
                            
                            <p class="card-text text-muted" style="font-size: 0.9rem; flex-grow: 1;">
                                <?= mb_substr(strip_tags($post['content']), 0, 150, 'UTF-8') ?>...
                            </p>
                            
                            <div class="mt-3 d-flex justify-content-between align-items-end">
                                <a href="post.php?post_id=<?= $post['id']; ?>" class="btn btn-outline-danger btn-sm" style="border-color: #d4af37; color: #d4af37;">
                                    Читати далі
                                </a>
                                <small class="text-muted" style="font-size: 0.75rem;"><?= date('d.m.Y', strtotime($post['datatime'])) ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include_once 'footer.php'; ?>