-- ========================================================
-- SECTION 1: MEDICINES INVENTORY TABLE
-- ========================================================
CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    buy_price DECIMAL(10, 2) NOT NULL,
    sell_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL
);

-- ========================================================
-- SECTION 2: USERS TABLE (SUPER ADMIN & ADMIN)
-- ========================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL
);

TRUNCATE TABLE users;
INSERT INTO users (username, password, email, role) VALUES
('superadmin', '12345', 'sh22629110@gmail.com', 'super_admin'),
('admin', '12345', 'sh22629110@gmail.com', 'admin');

-- ========================================================
-- SECTION 3: PURCHASE LOGS (MEDICINE STOCK PURCHASES)
-- ========================================================
CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    buy_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    total_cost DECIMAL(10, 2) NOT NULL,
    purchase_date DATE NOT NULL
);

-- ========================================================
-- SECTION 4: SALES LOGS (SALES & PROFIT/LOSS TRACKING)
-- ========================================================
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    buy_price DECIMAL(10, 2) NOT NULL,
    sell_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    discount_amount DECIMAL(10, 2) NOT NULL,
    final_bill DECIMAL(10, 2) NOT NULL,
    profit_loss DECIMAL(10, 2) NOT NULL,
    sale_date DATE NOT NULL
);