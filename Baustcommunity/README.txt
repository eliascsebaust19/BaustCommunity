Community Center Booking System (PHP + MySQL + Admin Panel)
============================================================

Features
--------
- User registration and login
- Users can submit booking requests for community center facilities
- Bookings stored in MySQL with status (pending, approved, rejected)
- Admin login and admin dashboard
- Admin can:
  * View all bookings (with filters by status)
  * Approve or reject bookings
- Responsive HTML + CSS front-end

Files
-----
- index.php          : Public home page
- login.php          : User login
- register.php       : User registration
- logout.php         : User logout (destroys session)
- booking.php        : User booking dashboard (submit + view)
- admin_login.php    : Admin login page
- admin_dashboard.php: Admin panel to manage bookings
- admin_logout.php   : Logout for admin
- db.php             : Database connection
- style.css          : Styling
- database.sql       : Creates database, tables, admin, and sample facilities
- README.txt         : Setup help

Default Admin Login
-------------------
Email   : admin@example.com
Password: admin123

How to Run (XAMPP)
------------------
1. Copy the entire folder to your web root:
   C:\xampp\htdocs\community_center_booking_admin

2. Start Apache and MySQL from XAMPP Control Panel.

3. Open phpMyAdmin:
   http://localhost/Baustcommunity

4. Import database.sql:
   - Click "Import"
   - Select the file "database.sql" from this folder
   - Click "Go"

5. Check db.php settings if your MySQL username/password are different.

6. Open the site in your browser:
   http://localhost/community_center_booking_admin/index.php

User flow
---------
- New users:
  * Register via "Register" page
  * Login and go to "My Bookings" (booking.php)
  * Submit requests & see their booking history and status

- Admin:
  * Go to "Admin Login" link in the footer or open admin_login.php
  * Login with the default admin credentials
  * Use admin_dashboard.php to approve/reject bookings

You can extend the system further by:
- Adding email notifications for approved/rejected bookings
- Adding separate page to manage facilities
- Adding role-based access control and multiple admin accounts
