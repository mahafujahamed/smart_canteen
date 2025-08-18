-- Create database
CREATE DATABASE IF NOT EXISTS smart_canteen;
USE smart_canteen;

-- Admin Table (hardcoded login possible)
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert a sample admin (username: admin, password: admin123)
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- Food Items Table
CREATE TABLE IF NOT EXISTS food (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

-- Users Table (optional)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100)
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    food_id INT,
    quantity INT,
    total_price DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ALTER TABLE orders 
-- ADD COLUMN customer_name VARCHAR(100),
-- ADD COLUMN customer_email VARCHAR(100),
-- ADD COLUMN customer_phone VARCHAR(20),
-- ADD COLUMN pickup_time DATETIME,
-- ADD COLUMN status ENUM('Pending','Confirmed','Ready','Completed','Cancelled') DEFAULT 'Pending';


-- CREATE DATABASE IF NOT EXISTS smart_canteen;
-- USE smart_canteen;

-- -- Admin
-- CREATE TABLE IF NOT EXISTS admin (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     username VARCHAR(50),
--     password VARCHAR(255)
-- );
-- INSERT INTO admin (username,password) VALUES ('admin','admin123');

-- -- Food
-- CREATE TABLE IF NOT EXISTS food (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     name VARCHAR(100),
--     description TEXT,
--     price DECIMAL(10,2),
--     image VARCHAR(255)
-- );

-- -- Pre-fill food
-- INSERT INTO food (name,description,price,image) VALUES
-- ('Veggie Burger','Fresh veggie burger',5.99,'veggie_burger.jpg'),
-- ('Cheese Pizza','Cheese pizza with crust',8.50,'cheese_pizza.jpg'),
-- ('Chicken Wrap','Juicy chicken wrap',6.99,'chicken_wrap.jpg'),
-- ('French Fries','Crispy fries',2.99,'french_fries.jpg');

-- -- Orders
-- CREATE TABLE IF NOT EXISTS orders (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     user_id INT,
--     food_id INT,
--     quantity INT,
--     total_price DECIMAL(10,2),
--     customer_name VARCHAR(100),
--     customer_email VARCHAR(100),
--     customer_phone VARCHAR(20),
--     pickup_time DATETIME,
--     status ENUM('Pending','Confirmed','Ready','Completed','Cancelled') DEFAULT 'Pending'
-- );

-- CREATE TABLE IF NOT EXISTS reviews (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     order_id INT,
--     customer_name VARCHAR(100),
--     food_id INT,
--     review_text TEXT,
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );

-- CREATE TABLE `menu` (
--   `id` INT PRIMARY KEY AUTO_INCREMENT,
--   `name` VARCHAR(100) NOT NULL,
--   `description` TEXT,
--   `price` DECIMAL(10,2) NOT NULL,
--   `image` VARCHAR(255) NOT NULL,
--   `discount_percent` INT DEFAULT 0
-- );

-- -- Example data with some discounts
-- INSERT INTO `menu` (`name`, `description`, `price`, `image`, `discount_percent`) VALUES
-- ('Burger Deluxe', 'Juicy beef burger with cheese', 250, 'burger.jpg', 10),
-- ('Pizza Supreme', 'Loaded with veggies & meat', 600, 'pizza.jpg', 0),
-- ('Pasta Alfredo', 'Creamy white sauce pasta', 350, 'pasta.jpg', 15),
-- ('Fried Chicken', 'Crispy golden fried chicken', 180, 'chicken.jpg', 5);

-- latest

-- ========================================
-- Database: smart_canteen
-- ========================================

-- CREATE DATABASE IF NOT EXISTS smart_canteen;
-- USE smart_canteen;

-- -- ========================================
-- -- Table: menu
-- -- ========================================
-- DROP TABLE IF EXISTS menu;
-- CREATE TABLE menu (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     name VARCHAR(100) NOT NULL,
--     description TEXT,
--     price DECIMAL(10,2) NOT NULL,
--     image VARCHAR(100),
--     discount_percent INT DEFAULT 0,
--     rating INT DEFAULT 0
-- );

-- -- Insert 12 sample food items
-- INSERT INTO menu (name, description, price, image, discount_percent, rating) VALUES
-- ('Burger', 'Juicy beef burger with cheese', 5.99, 'burger.jpg', 10, 4),
-- ('Pizza', 'Cheese pizza with tomato sauce', 8.99, 'pizza.jpg', 15, 5),
-- ('Pasta', 'Creamy Alfredo pasta', 7.50, 'pasta.jpg', 0, 4),
-- ('Sandwich', 'Fresh veggie sandwich', 4.50, 'sandwich.jpg', 0, 3),
-- ('Fried Chicken', 'Crispy fried chicken', 6.99, 'fried_chicken.jpg', 20, 5),
-- ('Salad', 'Healthy green salad', 4.00, 'salad.jpg', 0, 3),
-- ('Taco', 'Spicy chicken taco', 3.99, 'taco.jpg', 5, 4),
-- ('Sushi', 'Fresh salmon sushi', 12.99, 'sushi.jpg', 0, 5),
-- ('Ice Cream', 'Vanilla ice cream scoop', 2.99, 'icecream.jpg', 0, 4),
-- ('Fries', 'Golden french fries', 2.50, 'fries.jpg', 10, 3),
-- ('Steak', 'Grilled beef steak', 15.99, 'steak.jpg', 0, 5),
-- ('Wrap', 'Chicken wrap with veggies', 5.50, 'wrap.jpg', 5, 4);

-- -- ========================================
-- -- Table: reviews
-- -- ========================================
-- DROP TABLE IF EXISTS reviews;
-- CREATE TABLE reviews (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     order_id INT,
--     customer_name VARCHAR(100),
--     food_id INT,
--     review_text TEXT,
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     FOREIGN KEY (food_id) REFERENCES menu(id)
-- );

-- -- Sample reviews
-- INSERT INTO reviews (order_id, customer_name, food_id, review_text) VALUES
-- (1,'Alice',1,'Delicious burger!'),
-- (2,'Bob',2,'Pizza was perfect!'),
-- (3,'Charlie',3,'Loved the pasta.'),
-- (4,'David',5,'Fried chicken is amazing!'),
-- (5,'Eve',7,'Tacos were spicy and good.'),
-- (6,'Frank',9,'Ice cream is smooth and tasty.');

-- -- ========================================
-- -- Table: orders
-- -- ========================================
-- DROP TABLE IF EXISTS orders;
-- CREATE TABLE orders (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     user_id INT,
--     food_id VARCHAR(255),
--     quantity VARCHAR(255),
--     total_price DECIMAL(10,2),
--     order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     customer_name VARCHAR(100),
--     customer_email VARCHAR(100),
--     customer_phone VARCHAR(20),
--     pickup_time TIME,
--     status VARCHAR(50),
--     payment_method VARCHAR(50)
-- );

-- -- Optional: insert empty orders table ready to accept orders


-- updated database

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES menu(id)
);
