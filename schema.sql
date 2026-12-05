DROP DATABASE IF EXISTS kapeh_anne;
CREATE DATABASE kapeh_anne CHARACTER SET utf8mb4;
USE kapeh_anne;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  has_addons TINYINT(1) DEFAULT 0,
  sort_order INT DEFAULT 0
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  description VARCHAR(255) NULL,
  options VARCHAR(255) NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE addons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(8,2) NOT NULL
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(8,2) NOT NULL,
  addons VARCHAR(255) NULL,
  option_choice VARCHAR(100) NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO categories (id, name, has_addons, sort_order) VALUES
(1, 'Espresso Based', 1, 1),
(2, 'Milk Based', 1, 2),
(3, 'Matcha', 1, 3),
(4, 'Fruit Tea w/ Jelly', 1, 4),
(5, 'Snacks', 0, 5),
(6, 'Fruit Soda', 0, 6);

INSERT INTO products (category_id, name, price) VALUES
(1, 'Americano', 70), (1, 'Cafe Latte', 85), (1, 'Caramel Macchiato', 110),
(1, 'Choco Hazelnut', 110), (1, 'French Vanilla', 100), (1, 'Hazelnut Latte', 100),
(1, 'Mocha', 110), (1, 'Salted Caramel', 110), (1, 'Spanish Latte', 100),
(1, 'White Chocolate', 110), (1, 'Vanilla Latte', 100),
(2, 'Iced Chocolate', 85), (2, 'Oreo Milk', 90), (2, 'Strawberry Milk', 100),
(2, 'Oreo Strawberry', 110),
(3, 'Matcha Milk', 120), (3, 'Matcha Oreo', 130), (3, 'Matcha White Choco', 140),
(3, 'Matcha Strawberry', 140), (3, 'Matcha Espresso', 150);

INSERT INTO products (category_id, name, price, description, options) VALUES
(4, 'Fruit Tea w/ Jelly', 59, 'Choose your flavor', 'Blue Lemonade,Blueberry,Four Season,Green Apple,Lychee,Strawberry'),
(5, 'Crinkle Fries', 50, 'Available flavors: Plain Salted, Cheese, Sour Cream', 'Plain Salted,Cheese,Sour Cream'),
(5, 'Cheese Sticks', 50, '12pcs real and thick cheese', NULL),
(5, 'Cheese Sticks (Uncooked)', 100, '30pcs real and thick cheese', NULL),
(5, 'Chicken Nuggets', 95, '6pcs chicken nuggets', NULL),
(5, 'Combo 1', 80, '6pcs Cheese Sticks + Crinkle Fries', NULL),
(5, 'Combo 2', 95, '3pcs Chicken Nuggets + Crinkle Fries', NULL),
(5, 'Combo 3', 120, '6pcs Cheese Sticks + Crinkle Fries + 3pcs Chicken Nuggets', NULL),
(6, 'Add On Fruit Soda', 35, 'Choose your flavor', 'Blue Lemonade,Blueberry,Four Season,Green Apple,Lychee,Strawberry');

INSERT INTO addons (name, price) VALUES
('Cinnamon', 0), ('Rainbow Jelly', 10), ('Oreo Crumbs', 15),
('Syrup/Sauce', 20), ('Espresso Shot', 30), ('Sub Oatmilk (Oatside)', 30);