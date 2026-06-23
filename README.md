# Beauty Home — Салон красоты на дому

Веб-приложение для записи к мастерам красоты с выездом на дом.

## Технологии

- PHP
- MySQL
- HTML/CSS/JavaScript

## Требования

- PHP 8.0 или выше
- MySQL 5.7 или выше
- Веб-сервер Apache или Nginx (или XAMPP/OpenServer для локального запуска)

## Установка и запуск

### Шаг 1 — Клонировать репозиторий

git clone ССЫЛКА_НА_РЕПОЗИТОРИЙ
cd beauty-home

### Шаг 2 — Создать базу данных

Открыть phpMyAdmin или MySQL консоль и выполнить:

CREATE DATABASE beauty_home;

### Шаг 3 — Импортировать структуру базы данных

В phpMyAdmin выбрать базу данных beauty_home, перейти на вкладку "Импорт" и загрузить файлы sql, которые находятся в папке database

### Шаг 4 — Настройка подключения к базе данных

Открыть файл config.php и указать свои данные:

define('DB_HOST', 'localhost');
define('DB_NAME', 'beauty_home');
define('DB_USER', 'root');
define('DB_PASS', '');

### Шаг 5 — Запуск проекта


OpenServer:
- Скопировать папку проекта в domains/localhost/
- Запуск OpenServer
- Открыть браузер и перейти на страницу http://localhost/php/index.php

## Страницы сайта

- Главная - /index.php
- Мастера - /masters.php
- Услуги и цены - /services.php
- Отзывы - /reviews.php
- Контакты - /contacts.php
- Запись онлайн - /booking.php
- Регистрация - /register.php
- Вход — /login.php
- Выход - /logout.php
- Личный кабинет - /cabinet.php
- Таблицы представлений - /queries.php
- Админ панель - /admin/index.php

## API

На странице контактов подключено Яндекс Карты API для отображения местоположения салона.