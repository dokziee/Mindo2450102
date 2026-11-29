# Product Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database (for example, XAMPP).

## Database
- Database name: `product_db`
- Main table: `products`

## Setup
1. Copy the `product-system` folder into your web server document root (for XAMPP, usually `htdocs`).
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`. The SQL file creates the database, table, and three fictional sample records.
4. Open `config.php` and set the database username and password supplied by your instructor. The default is `root` with a blank password, which is common in a local XAMPP setup but may differ.
5. Open the local URL below.

## Local URL
`http://localhost/product-system/index.php`

## Features
- Create, list, view, edit, and delete records.
- Uses PDO prepared statements for database operations.
- Uses POST for create, edit, and confirmed deletion.
- Escapes database values before displaying them.
- Checks positive record IDs and handles missing records.
- Case-specific validation: Price must be nonnegative with at most two decimal places. Stock must be a nonnegative whole number. Display price with two decimals.

## Project Files
`config.php`, `index.php`, `create.php`, `view.php`, `edit.php`, `delete.php`, `database.sql`, and `README.md`.

## Notes
This is a basic classroom CRUD project using plain HTML. CSS, JavaScript, login systems, and frameworks are not required by the examination instructions.
