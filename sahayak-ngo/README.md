# Sahayak (Sky) NGO Management and Donation System

## Project Folder Structure

```
sahayak-ngo/
├── admin/
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── config/
├── donor/
├── includes/
├── pages/
├── sql/
├── volunteer/
├── index.php
├── login_admin.php
├── login_donor.php
├── login_volunteer.php
├── register_donor.php
├── register_volunteer.php
└── logout.php
```

## Key Features
- Responsive Bootstrap 5 UI with Home, About, Campaigns, Donate, Volunteer, Events, Contact pages.
- Separate login pages for Admin, Donor, and Volunteer.
- Role-based navigation (admin/donor/volunteer hides Donate/Become Volunteer CTAs after login).
- Admin dashboard with management modules for donors, volunteers, campaigns, donations, events, tasks, and contact messages.
- Donor dashboard with campaign donations, donation history, and downloadable receipts.
- Volunteer dashboard with assigned tasks, status, upcoming events, and profile update.
- Event posting with image URLs and donor/volunteer reactions.
- Secure authentication with hashed passwords, prepared statements, and session authorization.

## Default Admin Login
- Email: `rahulkumarraoy399@gmail.com`
- Password: `Rahul@399`

## Example Credentials
- Donor: `donor@example.com` / `Demo@123`
- Volunteer: `volunteer@example.com` / `Demo@123`

## Database Setup (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP.
2. Copy this project folder into `htdocs`.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Import `sql/sahayak_ngo_db.sql`.
5. Visit: `http://localhost/sahayak-ngo/index.php`.

## Notes
- Update `config/db.php` if your MySQL credentials are different.
- Event images and campaign images accept URL strings for quick posting.
