Vehicle Rental Information System

Case study 4 | Bainor Usman Pilot, BSIT 3rd Year, CETC

A small vehicle rental shop records rentals in a notebook. This system lets the clerk find customer details, correct plate numbers, and update rental start or return dates.

Details

- Database: `vehicle_rental_db`
- Table: `rentals`
- Fields: customer_name, vehicle_plate, rental_start, return_date
- Rule: All fields are required. Dates must be real YYYY-MM-DD dates and the return date must be later than the start date.

Features

Create, list, view, edit and delete. Changes use POST and PDO prepared statements, and output is escaped. An invalid or missing ID shows "Record not found".

How to run

1. Put the `vehicle-rental-system` folder in `C:\xampp\htdocs`.
2. Start Apache and MySQL in XAMPP, then import `database.sql` in phpMyAdmin (`http://localhost/phpmyadmin`).
3. Check `config.php` (XAMPP default: user `root`, empty password).
4. Open `http://localhost/vehicle-rental-system/`

Files

- `index.php`: list of records
- `create.php`, `view.php`, `edit.php`, `delete.php`
- `config.php`: database connection
- `database.sql`: creates the database, table and sample records