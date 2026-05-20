# Disaster Preparation Information System (DPIS)

A web-based platform designed to provide critical information, disaster preparedness techniques, and management tools to help communities prepare for emergencies.

## 🛠️ Tech Stack
* **Frontend:** HTML, CSS, JavaScript
* **Backend:** PHP
* **Database:** MySQL

## 📁 Project Structure
* `database/dpis .sql` - The database schema file.
* `adminadd.php`, `AdminDashBoard.php` - Admin management panels.
* `home.php`, `disaster.php` - Public user view pages.
* `photo/`, `uploads/` - Media and asset directories.

## 🚀 How to Run Locally

### 1. Prerequisites
Ensure you have a local server environment installed, such as **XAMPP** or **WampServer**.

### 2. Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `dpis`.
3. Click the **Import** tab.
4. Choose the file located at `database/dpis .sql` from this project and click **Import**.

### 3. Running the Project
1. Move or copy this entire project folder into your server's root directory (e.g., `C:/xampp/htdocs/`).
2. Open your web browser and navigate to:
   ```
   http://localhost/DPIS/home.php