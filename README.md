# Golden_Crust_Bakery
Golden Crust Bakery in Rawalpindi takes delivery orders by phone and WhatsApp and writes them in a notebook. Orders get missed and the owner can't see daily bookings. This site lets customers view the menu and book online, and staff log in to view and update orders stored in MySQL.
Note: All product names and prices are sample data

## Live link
Live site: https://goldencrustbakery.infinityfreeapp.com
Demo Video: https://drive.google.com/file/d/170ZM4p0R-XRnfPuyk-DkcxCGjGjj7eG3/view?usp=sharing

**Note:** Chrome may show a "Dangerous site" warning on this free-host address.
This is an automatic Google flag on a new free subdomain with a login form.
It is my own test project. 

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
    ├── css/style.css
    └── resources/[site images]
```

## Database schema

Database: `golden_crust_bakery`
Table: `tbl_bookings`

| Column | Type | Notes |
|---|---|---|
| `id` | INT | Primary key, auto-increment. This is the order number |
| `customer_name` | VARCHAR(100) | Required |
| `phone` | VARCHAR(11) | Required, saved without spaces or hyphens |
| `delivery_address` | VARCHAR(200) | Required |
| `product` | VARCHAR(100) | Required, must be a product from the menu |
| `quantity` | INT | Required, 1 to 20 |
| `delivery_date` | DATE | Required, today up to 7 days ahead |
| `note` | VARCHAR(200) | Optional, stored as NULL when empty |
| `status` | VARCHAR(20) | Defaults to `Pending` |
| `created_at` | TIMESTAMP | Filled in automatically with the current time |

The full SQL is in `database/schema.sql`.

## Task 2: Booking form requirements

| # | Requirement | Status | Where |
|---|---|---|---|
| 1 | Booking page with name, phone, delivery address, product, quantity, delivery date and note | ✅ Done | `site/bookings.php` |
| 2 | Validate every field on the server | ✅ Done | `site/bookings.php` |
| 3 | Show clear error messages next to the wrong field | ✅ Done | `site/bookings.php` |
| 4 | Save valid orders into a MySQL table | ✅ Done | `tbl_bookings` |
| 5 | Use PHP with PDO and prepared statements | ✅ Done | `site/db.php`, `site/bookings.php` |
| 6 | Confirmation page with the order number | ✅ Done | `site/confirmation.php` |
| 7 | All orders are test data | ✅ Done | Entered manually |
| 8 | Setup steps and database schema in the README | ✅ Done | This file, `database/schema.sql` |
| 9 | Short demo link or screen recording | ⏳ Pending | To be added with the final project |

## Validation rules

| Field | Rule |
|---|---|
| Full name | Required, 2 to 100 characters |
| Phone | Required. Mobile (03 followed by 9 digits) or Rawalpindi landline (051 followed by 7 digits). Spaces and hyphens are removed before checking |
| Delivery address | Required, 10 to 200 characters |
| Product | Required, chosen from the list |
| Quantity | Required, whole number from 1 to 20 |
| Delivery date | Required, a real date, not in the past, up to 7 days ahead |
| Note | Optional, up to 200 characters |

## Staff login and admin page

- Staff log in at `site/login.php`. One staff account is stored in `tbl_staff`, and the password is saved with `password_hash()`.
- `site/admin.php` only opens after login. Visitors without a session are sent to the login page.
- The admin page lists all bookings, newest first.
- The search box finds bookings by customer name or phone number.
- A status dropdown on each row sets the order to **New**, **Preparing** or **Delivered**.
- Staff can log out with the Logout link.

The staff username and password are not stored in this repository.

## Order statuses

| Status | Meaning |
|---|---|
| New | Order received, default for every booking |
| Preparing | The bakery is making the order |
| Delivered | The order has been delivered |

## Live demo

- Live site: https://goldencrustbakery.infinityfreeapp.com/index.php
- Booking page: https://goldencrustbakery.infinityfreeapp.com/bookings.php
- Staff login: https://goldencrustbakery.infinityfreeapp.com/login.php

- Staff login details are shared privately with the reviewer and are not stored in this repository.

- Hosted on InfinityFree (free PHP and MySQL hosting). All orders are test data.