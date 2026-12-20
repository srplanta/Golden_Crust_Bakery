# Golden_Crust_Bakery
Golden Crust Bakery in Rawalpindi takes delivery orders by phone and WhatsApp and writes them in a notebook. Orders get missed and the owner can't see daily bookings. This site lets customers view the menu and book online, and staff log in to view and update orders stored in MySQL.
Note: All product names and prices are sample data

## Local setup

This project uses PHP, MySQL and Apache, so it runs locally with XAMPP.

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the project folder `Golden_Crust_Bakery` into `C:\xampp\htdocs\`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Click the **Import** tab, choose `database/schema.sql` from the project, and click **Import**. This creates the `golden_crust_bakery` database and the `tbl_bookings` table.
5. Check the database login in `site/db.php`. The XAMPP defaults are user `root` and an empty password.
6. Open the site at `http://localhost/Golden_Crust_Bakery/site/index.php`.
7. Open the booking page at `http://localhost/Golden_Crust_Bakery/site/bookings.php`.

## Project structure

```
Golden_Crust_Bakery/
├── README.md
├── database/
│   └── schema.sql
└── site/
    ├── index.php
    ├── menu.php
    ├── bookings.php
    ├── confirmation.php
    ├── db.php
    ├── css/
    └── resources/
```