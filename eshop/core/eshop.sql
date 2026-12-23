DROP DATABASE IF EXISTS eshop;
CREATE DATABASE eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE catalog
(
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title   VARCHAR(255)   NOT NULL,
    author  VARCHAR(255)   NOT NULL,
    price   DECIMAL(10, 2) NOT NULL,
    pubyear SMALLINT UNSIGNED NOT NULL
);

CREATE TABLE orders
(
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL UNIQUE,
    customer VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    phone    VARCHAR(64)  NOT NULL,
    address  VARCHAR(255) NOT NULL,
    created  DATETIME     NOT NULL
);

CREATE TABLE ordered_items
(
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64)     NOT NULL,
    item_id  INT UNSIGNED    NOT NULL,
    quantity INT UNSIGNED    NOT NULL
);

CREATE TABLE admins
(
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login    VARCHAR(64)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    created  DATETIME     NOT NULL
);


DELIMITER //

CREATE PROCEDURE spAddItemToCatalog(
    IN p_title   VARCHAR(255),
    IN p_author  VARCHAR(255),
    IN p_price   DECIMAL(10, 2),
    IN p_pubyear SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
    SELECT LAST_INSERT_ID() AS id;
END //

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog
    ORDER BY id;
END //

CREATE PROCEDURE spGetItemsForBasket(IN p_basket JSON)
BEGIN
    SELECT c.id,
           c.title,
           c.author,
           c.price,
           c.pubyear,
           jt.quantity
    FROM JSON_TABLE(p_basket, '$[*]' COLUMNS (
             item_id  INT PATH '$.id',
             quantity INT PATH '$.quantity'
         )) AS jt
             JOIN catalog c ON c.id = jt.item_id
    ORDER BY c.id;
END //

CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(64),
    IN p_customer VARCHAR(255),
    IN p_email    VARCHAR(255),
    IN p_phone    VARCHAR(64),
    IN p_address  VARCHAR(255)
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address, created)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, NOW());
END //

CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(64), IN p_items JSON)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    SELECT p_order_id, jt.item_id, jt.quantity
    FROM JSON_TABLE(p_items, '$[*]' COLUMNS (
             item_id  INT PATH '$.id',
             quantity INT PATH '$.quantity'
         )) AS jt;
END //

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created
    FROM orders
    ORDER BY created DESC, id DESC;
END //

CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64))
BEGIN
    SELECT c.id,
           c.title,
           c.author,
           c.price,
           c.pubyear,
           oi.quantity
    FROM ordered_items oi
             JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id
    ORDER BY oi.id;
END //

CREATE PROCEDURE spSaveAdmin(
    IN p_login    VARCHAR(64),
    IN p_password VARCHAR(255),
    IN p_email    VARCHAR(255)
)
BEGIN
    INSERT INTO admins (login, password, email, created)
    VALUES (p_login, p_password, p_email, NOW());
END //

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(64))
BEGIN
    SELECT id, login, password, email, created
    FROM admins
    WHERE login = p_login;
END //

DELIMITER ;


INSERT INTO catalog (title, author, price, pubyear)
VALUES ('Мастер и Маргарита', 'Михаил Булгаков', 780.00, 1967),
       ('1984', 'Джордж Оруэлл', 650.50, 1949),
       ('Гарри Поттер и философский камень', 'Джоан Роулинг', 990.00, 1997),
       ('Чистый код', 'Роберт Мартин', 1450.00, 2008),
       ('Совершенный код', 'Стив Макконнелл', 1890.00, 2004);