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

// Отключенме кэширование
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Обработка выхода
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    header("Location: adminApp.php");
    exit;
}

// Проверка авторизации
$isLoggedIn = false;

if (!empty($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT 1 FROM admin_Info WHERE id = ? LIMIT 1");
    $stmt->execute([$_SESSION['admin_id']]);
    if ($stmt->fetch()) {
        $isLoggedIn = true;
    } else {
        session_destroy();
    }
}

// Обработка формы входа
$error_login    = '';
$error_password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLoggedIn) {
    $login    = trim($_POST['login']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($login === '')    $error_login    = 'Введите логин';
    if ($password === '') $error_password = 'Введите пароль';

    if (!$error_login && !$error_password) {
        $stmt = $pdo->prepare("SELECT * FROM admin_Info WHERE user_login = ? LIMIT 1");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if (!$user) {
            $error_login = 'Неверный логин';
        } elseif (!password_verify($password, $user['password'])) {
            $error_password = 'Неверный пароль';
        } else {
            $_SESSION['admin_id']      = $user['id'];
            $_SESSION['admin_login']   = $user['user_login'];
            $_SESSION['admin_role_id'] = $user['role_id'] ?? 1;

            header("Location: adminApp.php");
            exit;
        }
    }
}

// AJAX-сохранение изменений
if ($isLoggedIn && isset($_POST['action']) && $_POST['action'] === 'save_changes') {
    header('Content-Type: application/json; charset=utf-8');

    $updates = json_decode($_POST['updates'] ?? '[]', true);
    if (!is_array($updates) || empty($updates)) {
        echo json_encode(['success' => false, 'message' => 'Нет данных для сохранения']);
        exit;
    }

    $successCount = 0;
    $pdo->beginTransaction();

    try {
        foreach ($updates as $u) {
            $id    = (int)($u['id'] ?? 0);
            $field = $u['field'] ?? '';
            $value = trim($u['value'] ?? '');

            if ($id <= 0) continue;

            switch ($field) {
                case 'status_id':
                    $status = (int)$value;
                    if (in_array($status, [1,2,3,4])) {
                        $stmt = $pdo->prepare("UPDATE application_Info SET status_id = ? WHERE id = ?");
                        $stmt->execute([$status, $id]);
                        $successCount++;
                    }
                    break;

                case 'full_name':
                    $parts = explode(' ', trim($value), 2);
                    $surname = $parts[0] ?? '';
                    $name    = $parts[1] ?? '';
                    $stmt = $pdo->prepare("UPDATE application_Info SET user_surname = ?, user_name = ? WHERE id = ?");
                    $stmt->execute([$surname, $name, $id]);
                    $successCount++;
                    break;

                case 'photographer_id':
                    $photographerId = (int)$value;
                    if ($photographerId > 0) {
                        $stmt = $pdo->prepare("UPDATE application_Info SET photographer_id = ? WHERE id = ?");
                        $stmt->execute([$photographerId, $id]);
                        $successCount++;
                    }
                    break;

                case 'service_id':
                    $serviceId = (int)$value;
                    if ($serviceId > 0) {
                        $stmt = $pdo->prepare("UPDATE application_Info SET service_id = ? WHERE id = ?");
                        $stmt->execute([$serviceId, $id]);
                        $successCount++;
                    }
                    break;

                case 'date':
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        $stmt = $pdo->prepare("UPDATE application_Info SET `date` = ? WHERE id = ?");
                        $stmt->execute([$value, $id]);
                        $successCount++;
                    }
                    break;

                case 'time':
                    if (preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value)) {
                        $stmt = $pdo->prepare("UPDATE application_Info SET `time` = ? WHERE id = ?");
                        $stmt->execute([$value, $id]);
                        $successCount++;
                    }
                    break;

                case 'user_phonenumber':
                case 'user_e-mail':
                    $stmt = $pdo->prepare("UPDATE application_Info SET `$field` = ? WHERE id = ?");
                    $stmt->execute([$value, $id]);
                    $successCount++;
                    break;
            }
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => "Сохранено $successCount изменений"]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Ошибка сохранения: ' . $e->getMessage()]);
    }
    exit;
}

$photographers = $pdo->query("SELECT id, photographer_surname, photographer_name FROM photographer_info ORDER BY photographer_surname, photographer_name")->fetchAll();
$services      = $pdo->query("SELECT id, service_name FROM service_info ORDER BY service_name")->fetchAll();

function getApplication($pdo, $photographers, $services) {
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            p.photographer_surname,
            p.photographer_name,
            s.service_name
        FROM application_Info a
        LEFT JOIN photographer_info p ON a.photographer_id = p.id
        LEFT JOIN service_info      s ON a.service_id      = s.id
    ");
    $stmt->execute();
    $applications = $stmt->fetchAll();

    foreach ($applications as $app) {
        $formatted_id = sprintf("%02d", $app['id']);
        $full_name    = htmlspecialchars(trim($app['user_surname'] . ' ' . $app['user_name']));
        $photographer = htmlspecialchars(trim($app['photographer_surname'] . ' ' . $app['photographer_name']) ?: '—');
        $service      = htmlspecialchars($app['service_name'] ?: '—');

        echo "<tr data-id='{$app['id']}'>";
        echo "<td>{$formatted_id}</td>";
        echo "<td contenteditable='true' data-field='full_name'>{$full_name}</td>";
        echo "<td contenteditable='true' data-field='user_phonenumber'>".htmlspecialchars($app['user_phonenumber'] ?? '')."</td>";
        echo "<td contenteditable='true' data-field='user_e-mail'>".htmlspecialchars($app['user_e-mail'] ?? '')."</td>";

        echo "<td><select class='editable-select' data-field='photographer_id' data-id='{$app['id']}'>";
        foreach ($photographers as $p) {
            $selected = ($app['photographer_id'] == $p['id']) ? 'selected' : '';
            $name = htmlspecialchars("{$p['photographer_surname']} {$p['photographer_name']}");
            echo "<option value='{$p['id']}' $selected>{$name}</option>";
        }
        echo "</select></td>";

        echo "<td><select class='editable-select' data-field='service_id' data-id='{$app['id']}'>";
        foreach ($services as $s) {
            $selected = ($app['service_id'] == $s['id']) ? 'selected' : '';
            $name = htmlspecialchars($s['service_name']);
            echo "<option value='{$s['id']}' $selected>{$name}</option>";
        }
        echo "</select></td>";

        echo "<td>";
        echo "<input type='date' class='editable-select date' data-field='date' data-id='{$app['id']}' value='".($app['date'] ?? '')."'>";
        echo " ";
        echo "<input type='time' class='editable-select time' data-field='time' data-id='{$app['id']}' value='".($app['time'] ?? '')."'>";
        echo "</td>";

        echo "<td>";
        echo "<select class='status-select' data-id='{$app['id']}' data-original='{$app['status_id']}'>";
        echo "<option value='1' ".($app['status_id']==1?'selected':'').">Новая</option>";
        echo "<option value='2' ".($app['status_id']==2?'selected':'').">Подтверждена</option>";
        echo "<option value='3' ".($app['status_id']==3?'selected':'').">Отменена</option>";
        echo "<option value='4' ".($app['status_id']==4?'selected':'').">Выполнена</option>";
        echo "</select>";
        echo "</td>";
        echo "</tr>";
    }
}

function getApplicationMob($pdo, $photographers, $services) {
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            p.photographer_surname,
            p.photographer_name,
            s.service_name
        FROM application_Info a
        LEFT JOIN photographer_info p ON a.photographer_id = p.id
        LEFT JOIN service_info      s ON a.service_id      = s.id
    ");
    $stmt->execute();
    $applications = $stmt->fetchAll();

    foreach ($applications as $app) {
        $full_name = htmlspecialchars(trim($app['user_surname'] . ' ' . $app['user_name']));
        echo "<div class='order-item' data-id='{$app['id']}'>";
        echo "<div class='order-title-wrapper'>";
        echo "<div class='order-title-text'>";
        echo "<p class='order-number'>№".sprintf("%02d", $app['id'])."</p>";
        echo "<h2 contenteditable='true' data-field='full_name'>{$full_name}</h2>";
        echo "</div>";
        echo "<button class='order-toggle' aria-label='Развернуть/Свернуть'><img src='src/img/plus.svg' alt=''></button>";
        echo "</div>";

        echo "<div class='order-content'>";
        echo "<div class='order-row'><p>Телефон</p><p contenteditable='true' data-field='user_phonenumber'>".htmlspecialchars($app['user_phonenumber'] ?? '')."</p></div>";
        echo "<div class='order-row'><p>E-mail</p><p contenteditable='true' data-field='user_e-mail'>".htmlspecialchars($app['user_e-mail'] ?? '')."</p></div>";

        echo "<div class='order-row'><p>Фотограф</p><select class='editable-select' data-field='photographer_id' data-id='{$app['id']}'>";
        foreach ($photographers as $p) {
            $selected = ($app['photographer_id'] == $p['id']) ? 'selected' : '';
            $name = htmlspecialchars("{$p['photographer_surname']} {$p['photographer_name']}");
            echo "<option value='{$p['id']}' $selected>{$name}</option>";
        }
        echo "</select></div>";

        echo "<div class='order-row'><p>Тип фотосессии</p><select class='editable-select' data-field='service_id' data-id='{$app['id']}'>";
        foreach ($services as $s) {
            $selected = ($app['service_id'] == $s['id']) ? 'selected' : '';
            echo "<option value='{$s['id']}' $selected>".htmlspecialchars($s['service_name'])."</option>";
        }
        echo "</select></div>";

        echo "<div class='order-row'><p>Дата</p><input type='date' class='editable-select' data-field='date' data-id='{$app['id']}' value='".($app['date'] ?? '')."'></div>";
        echo "<div class='order-row'><p>Время</p><input type='time' class='editable-select' data-field='time' data-id='{$app['id']}' value='".($app['time'] ?? '')."'></div>";

        echo "<div class='order-row'><p>Статус</p><select class='editable-select' data-id='{$app['id']}' data-original='{$app['status_id']}'>";
        echo "<option value='1' ".($app['status_id']==1?'selected':'').">Новая</option>";
        echo "<option value='2' ".($app['status_id']==2?'selected':'').">Подтверждена</option>";
        echo "<option value='3' ".($app['status_id']==3?'selected':'').">Отменена</option>";
        echo "<option value='4' ".($app['status_id']==4?'selected':'').">Выполнена</option>";
        echo "</select></div>";

        echo "</div></div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawsy — <?= $isLoggedIn ? 'Администратор' : 'Авторизация' ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
    <link rel="icon" href="/src/img/logo.svg" type="image/x-icon">
</head>
<body id="<?= $isLoggedIn ? 'admin' : '' ?>">

<?php if (!$isLoggedIn): ?>
    <div class="page">
        <div class="form-box">
            <h2>Авторизация</h2>
            <form method="post" autocomplete="off">
                <div class="formgroup">
                    <input type="text" name="login" placeholder="Логин" value="<?= htmlspecialchars($login ?? '') ?>" required autocomplete="username">
                    <input type="password" name="password" placeholder="Пароль" required>
                    <button type="submit" class="btn">Войти</button>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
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
                    <button type="button" class="btn save update">Сохранить</button>
                    <button type="button" class="btn exit" onclick="if(confirm('Выйти из системы?')) location.href='adminApp.php?action=logout';">Выйти</button>
                </div>
            </nav>
            <div class="header-right">
                <button type="button" class="btn save update">Сохранить</button>
                <button type="button" class="btn exit" onclick="if(confirm('Выйти из системы?')) location.href='adminApp.php?action=logout';">Выйти</button>
            </div>
        </div>
    </header>

    <div class="container">
        <h1>ЗАЯВКИ</h1>

        <table class="table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>E-mail</th>
                    <th>Фотограф</th>
                    <th>Тип фотосессии</th>
                    <th>Дата и время</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php getApplication($pdo, $photographers, $services); ?>
            </tbody>
        </table>

        <div class="app mob">
            <?php getApplicationMob($pdo, $photographers, $services); ?>
        </div>
    </div>

<?php endif; ?>

</body>
</html>

