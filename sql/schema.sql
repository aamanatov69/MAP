CREATE DATABASE IF NOT EXISTS issyk_kul_villages CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE issyk_kul_villages;

CREATE TABLE IF NOT EXISTS districts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ru VARCHAR(150) NOT NULL,
    name_ky VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS villages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    district_id INT NOT NULL,
    name_ru VARCHAR(255) NOT NULL,
    name_ky VARCHAR(255) DEFAULT NULL,
    aiyl_okmotu VARCHAR(255) DEFAULT NULL,
    population INT NOT NULL DEFAULT 0,
    latitude DECIMAL(10, 7) DEFAULT NULL,
    longitude DECIMAL(10, 7) DEFAULT NULL,
    description_ru TEXT,
    description_ky TEXT,
    has_school TINYINT(1) NOT NULL DEFAULT 0,
    has_clinic TINYINT(1) NOT NULL DEFAULT 0,
    has_road TINYINT(1) NOT NULL DEFAULT 0,
    has_mobile TINYINT(1) NOT NULL DEFAULT 0,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_villages_district FOREIGN KEY (district_id) REFERENCES districts(id) ON DELETE CASCADE,
    INDEX idx_villages_name_ru (name_ru),
    INDEX idx_villages_population (population)
);

CREATE TABLE IF NOT EXISTS instructions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_ru VARCHAR(255) NOT NULL,
    title_ky VARCHAR(255) NOT NULL,
    content_ru TEXT NOT NULL,
    content_ky TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 1
);

INSERT INTO districts (name_ru, name_ky)
SELECT * FROM (
    SELECT 'Ак-Суйский район', 'Ак-Суу району' UNION ALL
    SELECT 'Джети-Огузский район', 'Жети-Өгүз району' UNION ALL
    SELECT 'Иссык-Кульский район', 'Ысык-Көл району' UNION ALL
    SELECT 'Тонский район', 'Тоң району' UNION ALL
    SELECT 'Тюпский район', 'Түп району' UNION ALL
    SELECT 'Город Каракол', 'Каракол шаары'
) AS seed(name_ru, name_ky)
WHERE NOT EXISTS (SELECT 1 FROM districts LIMIT 1);

INSERT INTO villages (
    district_id, name_ru, name_ky, aiyl_okmotu, population, latitude, longitude,
    description_ru, description_ky, has_school, has_clinic, has_road, has_mobile, image_path
)
SELECT * FROM (
    SELECT 1, 'Ак-Суу', 'Ак-Суу', 'Ак-Суу айыл окмоту', 5200, 42.4996000, 78.5278000,
           'Крупное село с базовой социальной инфраструктурой и удобным выездом к региональной трассе.',
           'Негизги социалдык инфраструктурасы бар жана аймактык жолго ыңгайлуу чыккан ири айыл.',
           1, 1, 1, 1, NULL
    UNION ALL
    SELECT 3, 'Чырпыкты', 'Чырпыкты', 'Сары-Ой айыл окмоту', 3200, 42.6939000, 77.6133000,
           'Прибрежное село на северном побережье Иссык-Куля, ориентированное на туризм и сельское хозяйство.',
           'Ысык-Көлдүн түндүк жээгиндеги туризм жана айыл чарбасына багытталган жээктеги айыл.',
           1, 0, 1, 1, NULL
    UNION ALL
    SELECT 5, 'Тюп', 'Түп', 'Түп айыл окмоту', 12400, 42.7277000, 78.3659000,
           'Административный центр с развитой транспортной связью и обслуживающей инфраструктурой.',
           'Транспорттук байланышы жана тейлөө инфраструктурасы өнүккөн административдик борбор.',
           1, 1, 1, 1, NULL
) AS seed_villages(
    district_id, name_ru, name_ky, aiyl_okmotu, population, latitude, longitude,
    description_ru, description_ky, has_school, has_clinic, has_road, has_mobile, image_path
)
WHERE NOT EXISTS (SELECT 1 FROM villages LIMIT 1);

INSERT INTO instructions (title_ru, title_ky, content_ru, content_ky, sort_order)
SELECT * FROM (
    SELECT 'Навигация по карте', 'Карта менен иштөө', 'Используйте колесо мыши или кнопки масштаба, чтобы приблизить карту, затем щелкните по маркеру села для подробностей.', 'Картаны чоңойтуу үчүн чычкандын дөңгөлөгүн же масштаб баскычтарын колдонуңуз, андан кийин айылдын маркерин басып толук маалыматты көрүңүз.', 1
    UNION ALL
    SELECT 'Поиск и фильтрация', 'Издөө жана чыпкалоо', 'Фильтруйте список по району, численности населения и наличию инфраструктуры. Экспорт сохраняет текущую выборку.', 'Тизмени район, калктын саны жана инфраструктуранын болушу боюнча чыпкалаңыз. Экспорт учурдагы тандоону сактайт.', 2
    UNION ALL
    SELECT 'Администрирование', 'Администрлөө', 'После регистрации администратора войдите в панель управления, чтобы добавлять, редактировать и удалять записи.', 'Администраторду каттагандан кийин, жазууларды кошуу, оңдоо жана өчүрүү үчүн башкаруу панелине кириңиз.', 3
) AS seed_instructions(title_ru, title_ky, content_ru, content_ky, sort_order)
WHERE NOT EXISTS (SELECT 1 FROM instructions LIMIT 1);