<?php
$title = "Pawsy - Галерея";
require_once "header.php";

function getGalleryImages(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, file_name FROM gallery_images ORDER BY id DESC");
    return $stmt->fetchAll();
}
$images = getGalleryImages($pdo);

?>

    <div class="container gallery-main">
        <div class="gallery-header">
            <h2>НАШИ</h2>
            <h2>РАБОТЫ</h2>
        </div>

        <div class="masonry">
            <?php foreach ($images as $img): ?>
                <div class="gallery-item">
                    <img src="<?= htmlspecialchars($img['file_name']) ?>" 
                         alt="Галерея фото" 
                         data-full="<?= htmlspecialchars($img['file_name']) ?>">
                </div>
            <?php endforeach; ?>

            <div class="promo-box">
                <p>Понравились фото? Запишитесь на фотосессию с вашим питомцем уже сегодня!<br>
                   Мы создаём тёплые и живые фотографии, которые сохранят лучшие моменты с вашим любимцем на долгие годы.</p>
                <a class="btn" href="form.php">ЗАПИСАТЬСЯ</a>
            </div>
        </div>
    </div>

    <div id="imageModal" class="image-viewer">
        <span class="image-viewer-close">&times;</span>
        <img class="image-viewer-img" id="modalImage" >
        <span class="image-viewer-prev">&#10094;</span>
        <span class="image-viewer-next">&#10095;</span>
    </div>

<?php require_once "footer.php"; ?>

