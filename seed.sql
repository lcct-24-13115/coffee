-- kapeh.anne : starting menu data
-- Run ONCE, right after schema.sql, on an EMPTY database.
-- Running it again will duplicate the menu.

USE kapeh_anne;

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
