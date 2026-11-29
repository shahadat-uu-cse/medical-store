# Medical Store Management System

## Setup & Run Instructions (XAMPP)
1. Download or clone this folder into `C:\xampp\htdocs\medical_store\`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create a database named `medical_store`, and create a table `medicines` with columns: `id` (INT, Primary, Auto Increment), `name` (VARCHAR 100), `category` (VARCHAR 50), `buy_price` (DECIMAL 10,2), `sell_price` (DECIMAL 10,2), `quantity` (INT).
4. *(Optional for live email)* Open `billing.php` (Section 1) and enter your Gmail address & 16-digit Google App Password.
5. Open `http://localhost/medical_store/` in your browser.

## Default Admin Credentials
- **Username:** `admin`
- **Password:** `12345`