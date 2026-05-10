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

$photographers = $pdo->query("
    SELECT id, photographer_surname, photographer_name 
    FROM photographer_info 
    ORDER BY photographer_surname, photographer_name
")->fetchAll();

$services = $pdo->query("
    SELECT id, service_name 
    FROM service_info 
    ORDER BY service_name
")->fetchAll();

$success = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $surname         = trim($_POST['surname'] ?? '');
    $name            = trim($_POST['name'] ?? '');
    $phone           = trim($_POST['phone'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $date            = trim($_POST['date'] ?? '');
    $time            = trim($_POST['time'] ?? '');
    $photographer_id = (int)($_POST['photographer'] ?? 0);
    $service_id      = (int)($_POST['service'] ?? 0);

    $errors = [];

    if ($surname === '')         $errors[] = 'Фамилия';
    if ($name === '')            $errors[] = 'Имя';
    if ($phone === '')           $errors[] = 'Телефон';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) 
                                 $errors[] = 'E-mail';
    if ($date === '')            $errors[] = 'Дата';
    if ($time === '')            $errors[] = 'Время';
    if ($photographer_id <= 0)   $errors[] = 'Фотограф';
    if ($service_id <= 0)        $errors[] = 'Тип фотосессии';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO application_Info 
                (user_surname, user_name, user_phonenumber, `user_e-mail`, photographer_id, `date`, `time`, service_id, status_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([$surname, $name, $phone, $email, $photographer_id, $date, $time, $service_id]);
            
            $success = true;
        } catch (PDOException $e) {
            $form_error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    } else {
        $form_error = 'Не заполнены обязательные поля: ' . implode(', ', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawsy - Запись</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
    <link rel="icon" href="/src/img/logo.svg" type="image/x-icon">
</head>
<body id="form" <?= $success ? 'class="success"' : '' ?>>

    <button type="button" class="exit-btn" aria-label="Закрыть форму">
        <img src="src/img/plus.svg" alt="">
    </button>

    <div class="container-calendar">
        <div class="booking-form-header mob">
            <h2>ЗАПИШИТЕСЬ</h2>
            <h2>К НАМ</h2>
        </div>

        <div class="calendar">
            <div class="calendar-header">
                <button id="prevMonth" class="month-btn" type="button">
                    <img src="src/img/caret1.svg" alt="Назад">
                </button>
                <div id="monthYear"></div>
                <button id="nextMonth" class="month-btn" type="button">
                    <img src="src/img/caret2.svg" alt="Вперёд">
                </button>
            </div>
            <div class="calendar-body">
                <div class="day-names">
                    <div>ПН</div><div>ВТ</div><div>СР</div><div>ЧТ</div>
                    <div>ПТ</div><div>СБ</div><div>ВС</div>
                </div>
                <div class="days" id="days"></div>
            </div>
            <div class="calendar-footer">
                <div id="selectedDate" class="date-display"></div>
                <input type="time" id="timeInput" required>
            </div>
        </div>

        <div class="booking-form">
            <div class="booking-form-header">
                <h2>ЗАПИШИТЕСЬ</h2>
                <h2>К НАМ</h2>
            </div>

            <form method="POST" id="bookingForm">
                <input type="hidden" name="date" id="hiddenDate" value="">
                <input type="hidden" name="time" id="hiddenTime" value="">

                <input type="text"   name="surname" placeholder="Фамилия"   required>
                <input type="text"   name="name"    placeholder="Имя"        required>
                <input type="tel" name="phone" id="phoneInput" placeholder="Телефон" required>
                <input type="email"  name="email"   placeholder="E-mail"      required>

                <select name="photographer" required>
                    <option value="" selected hidden>Выберите фотографа</option>
                    <?php foreach ($photographers as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['photographer_surname'] . ' ' . $p['photographer_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="service" required>
                    <option value="" selected hidden>Тип фотосессии</option>
                    <?php foreach ($services as $s): ?>
                        <option value="<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['service_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if ($form_error): ?>
                    <div class="form-error">
                        <?= htmlspecialchars($form_error) ?>
                    </div>
                <?php endif; ?>

                <button type="submit" name="submit" id="submitBtn" disabled>ЗАПИСАТЬСЯ</button>
            </form>

            <p class="policy">
                Нажимая кнопку «Записаться», вы соглашаетесь с политикой конфиденциальности
            </p>
        </div>
    </div>

    <div class="modal-overlay" id="successModal">
        <div class="modal-content">
            <button type="button" class="close btn" id="closeModalBtn">×</button>
            <h2>Заявка отправлена!</h2>
            <p>Мы свяжемся с вами в ближайшее время ♥</p>
        </div>
    </div>

</body>
</html>