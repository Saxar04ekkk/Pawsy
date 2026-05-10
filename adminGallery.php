<?php
$pdo = new PDO(
    "mysql:host=127.0.1.27;port=3306;dbname=Pawsy;charset=utf8mb4",
    "Pawsy",
    "Pawsy242625Aa!",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (empty($_SESSION['admin_id'])) {
    header("Location: adminApp.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }

    header("Location: adminApp.php");
    exit;
}

function getGalleryImages(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, file_name FROM gallery_images ORDER BY id DESC");
    return $stmt->fetchAll();
}

function addGalleryImage(PDO $pdo, array $file): array {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Файл не загружен'];
    }
    $uploadDir = 'src/img/gallery/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Только jpg, jpeg, png, webp'];
    }
    $filename = 'gal_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $target = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => false, 'message' => 'Не удалось сохранить'];
    }
    $path = $uploadDir . $filename;
    $stmt = $pdo->prepare("INSERT INTO gallery_images (file_name) VALUES (?)");
    $stmt->execute([$path]);
    return [
        'success' => true,
        'new_photo' => ['id' => $pdo->lastInsertId(), 'url' => $path]
    ];
}

function replaceGalleryImage(PDO $pdo, int $id, array $file): array {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) return ['success' => false, 'message' => 'Файл не загружен'];
    $stmt = $pdo->prepare("SELECT file_name FROM gallery_images WHERE id = ?");
    $stmt->execute([$id]);
    $old = $stmt->fetch();
    if (!$old) return ['success' => false, 'message' => 'Фото не найдено'];

    $uploadDir = 'src/img/gallery/';
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) return ['success' => false, 'message' => 'Недопустимый формат'];
    $filename = 'gal_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $target = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) return ['success' => false, 'message' => 'Ошибка сохранения'];
    $newPath = $uploadDir . $filename;

    $stmt = $pdo->prepare("UPDATE gallery_images SET file_name = ? WHERE id = ?");
    $stmt->execute([$newPath, $id]);

    if (file_exists($old['file_name'])) @unlink($old['file_name']);

    return ['success' => true, 'new_photo' => ['id' => $id, 'url' => $newPath]];
}

function deleteGalleryImage(PDO $pdo, int $id): array {
    $stmt = $pdo->prepare("SELECT file_name FROM gallery_images WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) return ['success' => false, 'message' => 'Не найдено'];

    $stmt = $pdo->prepare("DELETE FROM gallery_images WHERE id = ?");
    $stmt->execute([$id]);

    if (file_exists($row['file_name'])) @unlink($row['file_name']);
    return ['success' => true];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_POST['action'] ?? '';

    if ($action === 'add_photo') {
        echo json_encode(addGalleryImage($pdo, $_FILES['image'] ?? []));
        exit;
    }
    if ($action === 'replace_photo') {
        $id = (int)($_POST['id'] ?? 0);
        echo json_encode($id > 0 ? replaceGalleryImage($pdo, $id, $_FILES['image'] ?? []) : ['success' => false, 'message' => 'Нет ID']);
        exit;
    }
    if ($action === 'delete_photo') {
        $id = (int)($_POST['id'] ?? 0);
        echo json_encode($id > 0 ? deleteGalleryImage($pdo, $id) : ['success' => false, 'message' => 'Нет ID']);
        exit;
    }
    echo json_encode(['success' => false, 'message' => 'Неверный action']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawsy — Администратор</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
    <link rel="icon" href="/src/img/logo.svg" type="image/x-icon">
</head>
<body id="admin">

    <header class="nav">
        <div class="content">
            <div class="role-section">
                <a href="adminApp.php">
                    <img class="logo" src="src/img/admin.svg" alt="Pawsy">
                    <h1 class="role">Администратор</h1>
                </a>
            </div>

            <img src="src/img/mobmenu.svg" alt="" class="menu-icon">

            <nav class="links admin">
                <img src="src/img/plus.svg" alt="" class="close-icon">
                <a href="adminApp.php">Заявки</a>
                <a href="adminServices.php">Услуги</a>
                <a href="adminGallery.php">Галерея</a>
                <div class="header-right mob">
                    <button type="submit" class="btn save update">Сохранить</button>
                     <button type="submit" class="btn exit" onclick="if(confirm('Выйти из системы?')) location.href='adminApp.php?action=logout';">Выйти</button>
                </div>
            </nav>

            <div class="header-right">
                <button type="submit" class="btn save update">Сохранить</button>
                <button type="submit" class="btn exit" onclick="if(confirm('Выйти из системы?')) location.href='adminApp.php?action=logout';">Выйти</button>
            </div>
        </div>
    </header>

    <div class="container">
        <h1>ГАЛЕРЕЯ</h1>
        <div class="gallery-wrapper">
            <div class="masonry admin">
                <?php foreach (getGalleryImages($pdo) as $img): ?>
                    <div class="gallery-item admin">
                        <img src="<?= htmlspecialchars($img['file_name']) ?>"
                            data-id="<?= $img['id'] ?>"
                            alt="Галерея фото">
                    </div>
                <?php endforeach; ?>

                <div class="promo-box admin">
                    <p>Понравились фото? Запишитесь на фотосессию с вашим питомцем уже сегодня!<br>
                    Мы создаём тёплые и живые фотографии, которые сохранят лучшие моменты с вашим любимцем на долгие годы.</p>
                    <a class="btn" href="form.php">ЗАПИСАТЬСЯ</a>
                </div>
            </div>

            <form id="galleryForm" class="galleryForm">
                <div class="image-upload gallery" id="image-upload">
                    <span>+</span>
                    <input type="file" id="imageInput" name="image" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="form-buttons gall">
                    <button type="button" class="btn save" id="addReplaceBtn">Добавить фото</button>
                    <button type="button" class="btn delete" id="deleteBtn" disabled>Удалить фото</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>