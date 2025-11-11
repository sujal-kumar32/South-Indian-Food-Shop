-- create DB
CREATE DATABASE IF NOT EXISTS south_food_vendor DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE south_food_vendor;

-- menu table
CREATE TABLE IF NOT EXISTS menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dish_name VARCHAR(100) NOT NULL,
  price DECIMAL(7,2) NOT NULL,
  image VARCHAR(255),
  description TEXT
);

-- orders table (basic)
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  dish_id INT,
  quantity INT,
  total DECIMAL(9,2),
  order_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  message TEXT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample data
INSERT INTO menu (dish_name, price, image, description) VALUES
('Masala Dosa', 80.00, 'assets/img/dosa.jpg', 'Crispy dosa filled with spicy potato masala.'),
('Idli (2 pcs)', 30.00, 'assets/img/idli.jpg', 'Soft steamed idlis served with sambar and chutney.'),
('Vada', 25.00, 'assets/img/vada.jpg', 'Crispy medu vada served with chutney.'),
('Sambar Rice', 70.00, 'assets/img/sambar_rice.jpg', 'Rice with flavorful sambar and vegetable pieces.');
