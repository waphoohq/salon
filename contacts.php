<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Контакты — Beauty Home';
$activePage = 'contacts';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Контакты</h1>

    <div class="contacts-stack">
        <article class="contact-card">
            <h3>Телефон</h3>
            <p><a href="tel:+78001234567">+7 (800) 123-45-67</a></p>
        </article>
        <article class="contact-card">
            <h3>Email</h3>
            <p><a href="mailto:info@beautyhome.ru">info@beautyhome.ru</a></p>
        </article>
        <article class="contact-card">
            <h3>Режим работы</h3>
            <p>Ежедневно с 9:00 до 21:00</p>
        </article>
        <article class="contact-card">
            <h3>Адрес офиса</h3>
            <p>г. Москва, ул. Красоты, 1</p>
        </article>
    </div>
    
    <div id="map" style="width: 100%; height: 400px;"></div>
    
</div>
<script src="https://api-maps.yandex.ru/2.1/?apikey=1d2b2f65-7bbd-4fdc-9b44-5a2a8e678528&lang=ru_RU"></script>
<script>
ymaps.ready(init);

function init() {

    const salonCoords = [55.73191, 37.61657]; 

    const map = new ymaps.Map("map", {
        center: salonCoords,
        zoom: 16
    });

    const placemark = new ymaps.Placemark(
        salonCoords,
        {
            balloonContent: 'Beauty Home — салон красоты на дому'
        }
    );

    map.geoObjects.add(placemark);

    placemark.balloon.open();
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
