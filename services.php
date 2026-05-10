<?php
$title = "Pawsy - Услуги";
require_once "header.php";

function getServices($pdo){
    $stmt = $pdo->prepare("SELECT * FROM service_info");
    $stmt->execute();
    $services = $stmt->fetchAll();

    foreach ($services as $ser){
        echo "
            <div class='service'>
                <img class='service-photo' src='{$ser['image_url']}' alt='Общая съемка' />
                <div class='service-info'>
                    <h2>{$ser['service_name']}</h2>
                    <div class='service-list'>
                        <div class='service-item'>
                            <img src='src/img/com.svg' alt=''>
                            <p>{$ser['description']}</p>
                        </div>
                        <div class='service-item'>
                            <img src='src/img/time.svg' alt=''>
                            <p>{$ser['time']}</p>
                        </div>
                        <div class='service-item'>
                            <img src='src/img/info.svg' alt=''>
                            <p>{$ser['quantity']}</p>
                        </div>
                    </div>
                    <div class='cta-row'>
                        <a class='btn' href='form.php'>ЗАПИСАТЬСЯ</a>
                        <div class='price'>{$ser['price']} РУБ.</div>
                    </div>
                </div>
            </div>
        ";
    }
}
?>

    <div class="service-container">
        <div class="service-header">
            <h1>НАШИ</h1>
            <h1>УСЛУГИ</h1>
        </div> 
        <div class="service-content">
            <?php getServices($pdo);?>
        </div>
    </div>

    <section class="additional-services">
        <h2 class="section-subtitle">ДОПОЛНИТЕЛЬНО</h2>
        <div class="extras">
            <div class="extra">
                <p class="extra-title">Дополнительные фото</p>
                <p class="extra-description">Стоимость за каждое фото, добавленное сверх базового пакета, для
                    расширения
                    количества снимков в заказе.</p>
                <div class="extra-price">300 руб/шт</div>
            </div>
            <div class="extra">
                <p class="extra-title">Печать фото</p>
                <p class="extra-description">Печать на высокой плотности бумаге с долговечными чернилами,
                    сохраняющими
                    яркие и насыщенные цвета.</p>
                <div class="extra-price">100 руб/шт</div>
            </div>
            <div class="extra">
                <p class="extra-title">Создание альбома</p>
                <p class="extra-description">Включает оформление, верстку и печать, чтобы ваши фото были удобно
                    структурированы и красиво представлены.</p>
                <div class="extra-price">От 2500 руб</div>
            </div>
        </div>
    </section>

    <?php
    require_once "footer.php";
    ?>