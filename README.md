# 🏫 Barcode-Based Student Attendance System

A comprehensive, web-based academic administration and attendance portal specifically designed for educational institutions (MTs and MA). This system streamlines the daily attendance process by utilizing real-time barcode scanning, eliminating the need for manual data entry, and providing accurate, automated reporting.

## ✨ Key Features
- **Real-Time Barcode Scanning:** Allows students to record their attendance instantly using unique barcodes.
- **Role-Based Access Control:** Dedicated modules and dashboards for **Admin** (system management) and **Guru/Teachers** (monitoring and class management).
- **Automated Reporting:** Generates downloadable, print-ready PDF attendance reports seamlessly using the FPDF library.
- **Academic Management:** Efficiently manages student records, teacher data, and class schedules for MTs and MA levels.

## 🛠️ Tech Stack
- **Backend:** PHP (Native)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Libraries/Plugins:** FPDF (for PDF generation)

## 🚀 How to Run Locally (Installation Guide)

Follow these steps to test the application on your local machine:

1. **Prerequisites:** Make sure you have [XAMPP](https://www.apachefriends.org/) (or any similar local server stack) installed.
2. **Clone the Repository:**
   ```bash
   git clone [https://github.com/muchammadikbal/absensi-siswa.git](https://github.com/muchammadikbal/absensi-siswa.git)

Move the Project: Place the cloned folder into your local server directory (e.g., C:\xampp\htdocs\absensi_siswa).

Database Setup:

Open phpMyAdmin (http://localhost/phpmyadmin).

Create a new database named db_absensi.

Import the provided absensi_siswa.sql file into this newly created database.

Configuration: Check the config.php file in the root directory to ensure the database connection matches your local setup (default XAMPP credentials usually work without changes).

Launch: Open your web browser and navigate to:

Plaintext
http://localhost/absensi_siswa
🔐 Default Login Credentials
(Note: Please change these after the first login)

Admin Username: admin

Admin Password: 12345
(Note to reviewer: Please check the database for exact active credentials).

Developed by [Muchammad Ikbal Maulana] - Building efficient digital solutions for education.
3. **Clone the Repository:**
   ```bash
   git clone [https://github.com/muchammadikbal/absensi-siswa.git](https://github.com/muchammadikbal/absensi-siswa.git)
