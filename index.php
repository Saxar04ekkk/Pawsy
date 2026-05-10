<?php
$title = "Pawsy - Главная";

$contact_success = false;

require_once 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    
    $fio     = trim($_POST['fio'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($fio) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom(SMTP_FROM, 'Сайт Pawsy');
            $mail->addAddress(ADMIN_EMAIL);
            $mail->addReplyTo($email, $fio);

            $mail->isHTML(false);
            $mail->Subject = 'Новое сообщение с сайта';
            $mail->Body    = "ФИО: $fio\nEmail: $email\n\nСообщение:\n$message\n\nДата: " . date('d.m.Y H:i');

            if ($mail->send()) {
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                exit();
            }
        } catch (Exception $e) {}
    }
}

// Активируем показ модального окна
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $contact_success = true;
}

require_once "header.php";
?>

    <section class="main">
        <div class="hero">
            <div class="image">
                <img src="src/img/dog-hug.svg" alt="">
            </div>
            <div class="text">
                <h1>СТУДИЯ<br><span class="accent">УНИКАЛЬНЫХ</span><br>СНИМКОВ</h1>
                <a href="form.php" class="btn">ЗАПИСАТЬСЯ</a>
            </div>
        </div>
    </section> 

    <section class="about">
        <div class="about-content">
            <div class="text-block">
                <h2>О СТУДИИ</h2>
                <p><strong>Pawsy</strong> — это студия, где создают профессиональные фотографии вас и ваших питомцев.
                    <br>Мы объединяем фотографов, стилистов и кинологов, чтобы съёмка проходила безопасно, комфортно и
                    эффективно —
                    даже с волнующимися питомцами. <br>Наша миссия — помочь сохранить самые искренние и трогательные
                    моменты с вашим другом.
                </p>
            </div>
            <img src="src/img/dog1.png" alt="">
        </div>
    </section>

    <section class="why">
        <div class="why-header">
            <h2>ПОЧЕМУ</h2>
            <h2>ВЫБИРАЮТ НАС</h2>
        </div>
        <div class="icons">
            <div class="icon-item">
                <img src="src/img/icon1.svg" alt="">
                <p>Индивидуальный подход к каждой собаке и владельцу.</p>
            </div>
            <div class="icon-item">
                <img src="src/img/icon2.svg" alt="">
                <p>Опыт работы с разными породами и характерами животных.</p>
            </div>
            <div class="icon-item">
                <img src="src/img/icon3.svg" alt="">
                <p>Дружелюбная атмосфера, поддержка и помощь на каждом этапе.</p>
            </div>
        </div>
    </section>


    <section class="services">
        <div class="services-header">
            <h2>НАШИ</h2>
            <h2>УСЛУГИ</h2>
        </div>
        <div class="cards">
            <div class="card">
                <img src="src/img/service1.png" alt="" class="card-img">
                <div class="card-content">
                    <div class="title_wrapper">
                        <div class="line">
                            <p>Общая съёмка с</p>
                        </div>
                        <div class="line">
                            <p>питомцем</p>
                        </div>
                    </div>
                    <a href="services.php">Подробнее
                        <img src="src/img/arrow.svg" alt="" class="arrow">
                    </a>
                </div>
            </div>
            <div class="card">
                <img src="src/img/service2.png" alt="" class="card-img">
                <div class="card-content">
                    <div class="title_wrapper">
                        <div class="line">
                            <p>Тематические и</p>
                        </div>
                        <div class="line">
                            <p>праздничные сессии</p>
                        </div>
                    </div>
                    <a href="services.php">Подробнее
                        <img src="src/img/arrow.svg" alt="" class="arrow">
                    </a>
                </div>
            </div>
            <div class="card">
                <img src="src/img/service3.png" alt="" class="card-img">
                <div class="card-content">
                    <div class="title_wrapper">
                        <div class="line">
                            <p>Портретная съёмка</p>
                        </div>
                        <div class="line">
                            <p>в студии</p>
                        </div>
                    </div>
                    <a href="services.php">Подробнее
                        <img src="src/img/arrow.svg" alt="" class="arrow">
                    </a>
                </div>
            </div>
            <div class="card">
                <img src="src/img/service4.png" alt="" class="card-img">
                <div class="card-content">
                    <div class="title_wrapper">
                        <div class="line">
                            <p>Выездные локации и</p>
                        </div>
                        <div class="line">
                            <p>пикниковые съёмки</p>
                        </div>
                    </div>
                    <a href="services.php">Подробнее
                        <img src="src/img/arrow.svg" alt="" class="arrow">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="faq">
        <div class="faq-header">
            <h2>ОТВЕТЫ</h2>
            <h2>НА ЧАСТЫЕ ВОПРОСЫ</h2>
        </div>
        <div class="faq-item">
            <div class="faq-title-wrapper">
                <div class="faq-title-text">КАК ПОДГОТОВИТЬ СОБАКУ К СЪЕМКЕ</div>
                <button class="faq-toggle" aria-label="Развернуть/Свернуть">
                    <img src="src/img/plus.svg" alt="" class="plus">
                </button>
            </div>
            <div class="faq-content">
                <p>Перед съёмкой:</p>
                <ul>
                    <li>Прогулка 20–40 минут</li>
                    <li>Кормление за 1–2 часа, вода всегда рядом</li>
                    <li>Чистая шерсть и лапы, привычная амуниция</li>
                    <li>Отрепетировать 2–3 команды с лакомством</li>
                    <li>Тихое место, паузы для отдыха</li>
                    <li>Нервной собаке — короткие позитивные сессии</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-title-wrapper">
                <div class="faq-title-text">РАБОТА СО ЩЕНКАМИ</div>
                <button class="faq-toggle" aria-label="Развернуть/Свернуть">
                    <img src="src/img/plus.svg" alt="" class="plus">
                </button>
            </div>
            <div class="faq-content">
                <ul>
                    <li>Сессии короткие и позитивные, чтобы не утомлять малыша</li>
                    <li>Часто делайте паузы для отдыха</li>
                    <li>Используйте лакомства и игрушки для мотивации</li>
                    <li>Поддерживайте спокойную и доброжелательную атмосферу</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-title-wrapper">
                <div class="faq-title-text">ЕСТЬ ЛИ ПРОКАТ АКСЕССУАРОВ</div>
                <button class="faq-toggle" aria-label="Развернуть/Свернуть">
                    <img src="src/img/plus.svg" alt="" class="plus">
                </button>
            </div>
            <div class="faq-content">
                <ul>
                    <li>В нашей фотостудии прокат аксессуаров возможен, но лучше уточнить заранее</li>
                    <li>Можно также приносить свои аксессуары для создания уникального образа</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-title-wrapper">
                <div class="faq-title-text">ЧТО ВЗЯТЬ С СОБОЙ НА СЪЕМКУ</div>
                <button class="faq-toggle" aria-label="Развернуть/Свернуть">
                    <img src="src/img/plus.svg" alt="" class="plus">
                </button>
            </div>
            <div class="faq-content">
                <ul>
                    <li>Лакомства для поощрения.</li>
                    <li>Игрушки для отвлечения и игр</li>
                    <li>Воду и миску</li>
                    <li>Средства для чистки лап и шерсти</li>
                    <li>Запасную амуницию, если нужно</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-title-wrapper">
                <div class="faq-title-text">СРОКИ ГОТОВНОСТИ ФОТОГРАФИЙ</div>
                <button class="faq-toggle" aria-label="Развернуть/Свернуть">
                    <img src="src/img/plus.svg" alt="Развернуть" class="plus">
                </button>
            </div>
            <div class="faq-content">
                <ul>
                    <li>Фотографии обычно готовы в течение 3–7 рабочих дней</li>
                    <li>В сложных случаях срок может быть до 14 дней</li>
                    <li>Точные сроки оговариваются индивидуально</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="contact">
        <div class="contact-content">
            <div class="photo"><img src="src/img/contact.png" alt=""></div>
            
            <form class="form" id="contactForm" method="POST">
                <div class="form-header">
                    <h2>СВЯЖИТЕСЬ</h2>
                    <h2>С НАМИ</h2>
                </div>
                <input type="text" name="fio" placeholder="ФИО" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <label for="message">Сообщение</label>
                <textarea id="message" name="message" required></textarea>
                <button type="submit" id="contactSubmitBtn">СВЯЗАТЬСЯ</button>
                <p class="privacy-notice">Нажимая кнопку "Связаться" вы соглашаетесь с политикой конфиденциальности</p>
            </form>
        </div>

        <div class="modal-overlay" id="contactSuccessModal">
            <div class="modal-content">
                <button type="button" class="close btn" id="closeContactModal">×</button>
                <h2>Сообщение отправлено!</h2>
                <p>Мы свяжемся с вами в ближайшее время ♥</p>
            </div>
        </div>
    </section>

    <?php require_once "footer.php"; ?>