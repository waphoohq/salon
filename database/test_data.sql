-- Тестовые данные для Beauty Home
USE beauty_home;

-- Пароль для всех тестовых пользователей: password
-- Сгенерировано через password_hash('password', PASSWORD_DEFAULT)

INSERT INTO users (username, email, password, is_staff, is_active, date_joined) VALUES
('admin', 'admin@beautyhome.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NOW()),
('client1', 'client1@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, NOW()),
('client2', 'client2@mail.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, NOW()),
('master_anna', 'anna@beautyhome.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, NOW()),
('master_elena', 'elena@beautyhome.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, 1, NOW());

INSERT INTO profiles (user_id, phone_number, district, role) VALUES
(2, '+79991234567', 'Центральный', 'client'),
(3, '+79997654321', 'Северный', 'client'),
(4, '+79991111111', 'Центральный', 'master'),
(5, '+79992222222', 'Южный', 'master');

INSERT INTO services (name, price) VALUES
('Маникюр классический', 1500.00),
('Педикюр', 2000.00),
('Стрижка', 2500.00),
('Окрашивание волос', 4500.00),
('Макияж', 3000.00),
('Массаж лица', 1800.00);

INSERT INTO masters (name, specialization, experience, description, image, user_id) VALUES
('Анна Петрова', 'Маникюр', 5, 'Сертифицированный nail-мастер. Работаю с гель-лаком и дизайном любой сложности.', '', 4),
('Елена Смирнова', 'Парикмахер', 8, 'Стрижки, окрашивание, укладки. Индивидуальный подбор образа.', '', 5);

INSERT INTO bookings (client_id, master_id, service_id, date, address, status, created_at) VALUES
(2, 1, 1, DATE_ADD(NOW(), INTERVAL 1 DAY), 'ул. Ленина, 10, кв. 5, Центральный район', 'pending', NOW()),
(2, 2, 3, DATE_ADD(NOW(), INTERVAL 3 DAY), 'пр. Мира, 25, кв. 12', 'confirmed', NOW()),
(3, 1, 2, CURDATE(), 'ул. Садовая, 3, Центральный', 'pending', NOW());

INSERT INTO reviews (name, service_id, opinon) VALUES
('Ольга', 1, 'Анна — лучший мастер! Маникюр держится три недели, очень аккуратная работа.'),
('Ирина', 3, 'Отличная стрижка, мастер приехала вовремя. Рекомендую Beauty Home!'),
('Наталья', 5, 'Прекрасный макияж на свадьбу. Все гости были в восторге.'),
('Екатерина', 1, 'Удобно, что мастер приезжает домой. Качество салонное.');
