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

function getAllServices($pdo) {
    $stmt = $pdo->query("SELECT * FROM service_info ORDER BY id");
    return $stmt->fetchAll();
}

function getServiceById($pdo, int $id) {
    $stmt = $pdo->prepare("SELECT * FROM service_info WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function addService($pdo, array $data, ?array $file) {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Изображение обязательно'];
    }

    $uploadDir = 'src/img/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Недопустимый формат'];
    }

    $filename = 'srv_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target   = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => false, 'message' => 'Ошибка сохранения файла'];
    }

    $image_url = $target;

    $stmt = $pdo->prepare("
        INSERT INTO service_info 
        (image_url, service_name, time, description, quantity, price)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $image_url,
        trim($data['service_name']   ?? ''),
        trim($data['time']           ?? ''),
        trim($data['description']    ?? ''),
        trim($data['quantity']       ?? ''),
        (int)($data['price']         ?? 0),
    ]);

    return ['success' => true, 'id' => $pdo->lastInsertId(), 'message' => 'Услуга добавлена'];
}

function updateService($pdo, array $data, ?array $file = null) {
    $image_url = trim($data['image_url'] ?? '');

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'src/img/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed)) {
            return ['success' => false, 'message' => 'Недопустимый формат'];
        }

        $filename = 'srv_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target   = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $image_url = $target;
        } else {
            return ['success' => false, 'message' => 'Ошибка сохранения файла'];
        }
    }

    $stmt = $pdo->prepare("
        UPDATE service_info SET
            image_url    = ?,
            service_name = ?,
            time         = ?,
            description  = ?,
            quantity     = ?,
            price        = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $image_url,
        trim($data['service_name']   ?? ''),
        trim($data['time']           ?? ''),
        trim($data['description']    ?? ''),
        trim($data['quantity']       ?? ''),
        (int)($data['price']         ?? 0),
        (int)($data['id']            ?? 0),
    ]);

    return ['success' => true, 'message' => 'Услуга обновлена'];
}

function deleteService($pdo, int $id) {
    $stmt = $pdo->prepare("SELECT image_url FROM service_info WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if (!$row) {
        return ['success' => false, 'message' => 'Услуга не найдена'];
    }

    if (!empty($row['image_url']) && file_exists($row['image_url'])) {
        @unlink($row['image_url']);
    }

    $pdo->prepare("DELETE FROM service_info WHERE id = ?")->execute([$id]);
    return ['success' => true, 'message' => 'Услуга удалена'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'get') {
            $id = (int)($_POST['id'] ?? 0);
            $service = $id > 0 ? getServiceById($pdo, $id) : null;
            echo json_encode($service ?: ['success' => false, 'message' => 'Не найдено']);
        } elseif ($action === 'save') {
            $id   = (int)($_POST['id'] ?? 0);
            $file = $_FILES['image'] ?? null;
            $result = $id > 0
                ? updateService($pdo, $_POST, $file)
                : addService($pdo, $_POST, $file);
            echo json_encode($result);
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            echo json_encode($id > 0 ? deleteService($pdo, $id) : ['success' => false, 'message' => 'ID обязателен']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
    exit;
}

$services = getAllServices($pdo);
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
        <h1>УСЛУГИ</h1>
        <div class="services-content">
            <div class="services-list">
                <ul id="serviceList">
                    <?php foreach ($services as $s): ?>
                        <li data-id="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn add">Добавить</button>
            </div>

            <div class="services-form-wrapper">
                <form class="services-form" id="serviceForm">
                    <input type="hidden" name="id" id="serviceId" value="">
                    <input type="hidden" name="image_url" id="serviceImageUrl" value="">

                    <div class="form-main-content">
                        <div class="row">
                            <div class="form-group">
                                <label>Название услуги</label>
                                <input type="text" name="service_name" id="serviceName" required>
                            </div>
                            <div class="form-group">
                                <label>Время</label>
                                <input type="text" name="time" id="serviceTime" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group full-width">
                                <label>Описание</label>
                                <textarea name="description" id="serviceDesc" rows="4" required></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group">
                                <label>Дополнительно</label>
                                <input type="text" name="quantity" id="serviceQuantity" required>
                            </div>
                            <div class="form-group">
                                <label>Цена</label>
                                <input type="number" name="price" id="servicePrice" min="0" required>
                            </div>
                        </div>

                        <div class="form-buttons">
                            <button class="btn save" type="submit">Сохранить услугу</button>
                            <button class="btn delete" type="submit" id="deleteBtn" style="display:none;">Удалить услугу</button>
                        </div>
                    </div>

                    <div class="image-upload" id="image-upload">
                        <span>+</span>
                        <input type="file" id="imageInput" name="image" accept="image/*">
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>