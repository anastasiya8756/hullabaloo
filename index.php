<?php 
include_once 'header.php'; 
// Отримуємо останні новини
$latest_news = get_latest_news(3); 
?>

<div class="container-fluid mt-5 mb-5 px-5">
    <h2 class="text-center mb-5" style="color: #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 3.5rem;">
        Вітаємо у Hullabaloo Circus
    </h2>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6 text-center">
            <img src="img/main_circus.jpg" class="img-fluid rounded shadow-lg" 
                 style="border: 2px solid #d4af37; max-height: 450px; width: 100%; object-fit: cover;" alt="Hullabaloo Circus">
            
            <p class="mt-4" style="font-size: 1.2rem; line-height: 1.6; color: #eee;">
                Відкрийте для себе таємниці найвідомішого цирку в історії Identity V. 
            </p>
        </div>
    </div>

    <!-- Категорії (кнопки) -->
    <div class="row mt-5 justify-content-center mb-5">
        <div class="col-md-3 mb-3">
            <a href="category.php?category_id=1" class="btn btn-outline-danger btn-block py-3" 
               style="font-size: 1.2rem; border-color: #d4af37; color: #d4af37;">
                Персонажі
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="category.php?category_id=2" class="btn btn-outline-danger btn-block py-3" 
               style="font-size: 1.2rem; border-color: #d4af37; color: #d4af37;">
                Локації
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="category.php?category_id=3" class="btn btn-outline-danger btn-block py-3" 
               style="font-size: 1.2rem; border-color: #d4af37; color: #d4af37;">
                Сюжет цирку Hullabaloo
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="category.php?category_id=4" class="btn btn-outline-danger btn-block py-3" 
               style="font-size: 1.2rem; border-color: #d4af37; color: #d4af37;">
                Доповнення та скіни
            </a>
        </div>
    </div>

    <!-- Список останніх 3 новин в один рядок -->
    <div class="mt-5">
        <h3 class="mb-4 px-3" style="color: #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 2rem; text-align: center;">Останні новини</h3>
        <div class="row no-gutters justify-content-center">
            <?php 
            foreach ($latest_news as $item): 
                $img_path = str_replace('../', '', $item['image']);
                if (empty($img_path) || !file_exists($img_path)) $img_path = 'img/no-image.jpg';
            ?>
                <div class="col px-2 mb-4" style="min-width: 200px; max-width: 240px;">
                    <div class="card h-100 bg-dark text-light shadow" style="border: 1px solid #333; transition: 0.3s;" onmouseover="this.style.borderColor='#d4af37';" onmouseout="this.style.borderColor='#333';">
                        <img src="<?= $img_path ?>" class="card-img-top" alt="<?= $item['title'] ?>" style="width: 100%; height: 140px; object-fit: cover; border-bottom: 1px solid #d4af37;">
                        <div class="card-body d-flex flex-column p-2">
                            <h6 class="card-title mb-2" style="color: #d4af37; font-family: 'Cormorant Garamond', serif; font-size: 1rem; line-height: 1.2;"><?= $item['title'] ?></h6>
                            <p class="card-text text-muted" style="font-size: 0.75rem; flex-grow: 1; line-height: 1.3;">
                                <?= mb_substr(strip_tags($item['content']), 0, 60) ?>...
                            </p>
                            <div class="mt-2 d-flex justify-content-between align-items-end">
                                <a href="post.php?post_id=<?= $item['id'] ?>" class="btn btn-outline-danger btn-xs py-0 px-2" style="border-color: #d4af37; color: #d4af37; font-size: 0.7rem;">Читати</a>
                                <small class="text-muted" style="font-size: 0.65rem;"><?= date('d.m.y', strtotime($item['datatime'])) ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="news-ticker-container">
    <div class="ticker-title">Останні новини:</div>
    <div class="ticker-wrap">
        <div class="ticker">
            <?php foreach ($latest_news as $news): ?>
                <div class="ticker__item">
                    <a href="post.php?post_id=<?= $news['id'] ?>"><?= $news['title'] ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
    .btn-xs {
        padding: 1px 5px;
        line-height: 1.5;
        border-radius: 3px;
    }

    .news-ticker-container {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: rgba(0, 0, 0, 0.9);
        border-top: 2px solid #d4af37;
        display: flex;
        align-items: center;
        z-index: 1000;
        height: 40px;
    }

    .ticker-title {
        background: #d4af37;
        color: #000;
        padding: 0 20px;
        height: 100%;
        display: flex;
        align-items: center;
        font-weight: bold;
        font-family: 'Cormorant Garamond', serif;
        white-space: nowrap;
    }

    .ticker-wrap {
        width: 100%;
        overflow: hidden;
    }

    .ticker {
        display: flex;
        white-space: nowrap;
        animation: ticker 30s linear infinite;
    }

    .ticker__item {
        padding: 0 50px;
        color: #d4af37;
    }

    .ticker__item a {
        color: #d4af37;
        text-decoration: none;
    }

    .ticker__item a:hover {
        color: #fff;
    }

    @keyframes ticker {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    
    body { padding-bottom: 40px; }
</style>

<?php include_once 'footer.php'; ?>