# 🚗 VehicalSolution

A PHP-based Vehicle Workshop Management System that connects vehicle owners (customers) with workshops (shop owners), managed by an admin panel.

## 📋 Features

- **Admin Panel** — Manage customers, workshops, reviews, and contact messages
- **Workshop Owner Portal** — View profile, upload shop images, receive customer reviews
- **Customer Portal** — Search for workshops, leave reviews, manage profile
- **Authentication** — Secure login with hashed passwords (`password_hash` / `password_verify`)

## 🛠️ Tech Stack

- **Backend**: PHP (Procedural)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML, CSS, Bootstrap 4/5, FontAwesome, SweetAlert2
- **Server**: Apache (XAMPP recommended)

## ⚙️ Installation & Setup

### 1. Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- Git

### 2. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git
```
Place the folder inside your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\VehicalSolution\
```

### 3. Set Up the Database
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Create a new database named: `vehicalsolution-php-main`
4. Click **Import** and select the `final.sql` file from the project root.

### 4. Configure Database Connection
Copy the example config file and update it with your credentials:
```bash
cp config.example.php config.php
```
Edit `config.php`:
```php
$databaseHost = 'localhost';
$databaseUser = 'root';
$databasePass = '';                        // Your MySQL password
$databaseName = 'vehicalsolution-php-main';
```

### 5. Run the Project
Open your browser and go to:
```
http://localhost/VehicalSolution/index.php
```

## 📁 Folder Structure

```
VehicalSolution/
├── config.example.php      ← Copy to config.php and fill credentials
├── config.php              ← (NOT in repo - add your own)
├── final.sql               ← Database schema
├── index.php               ← Homepage
├── uploaded_img/           ← Customer profile images (empty on clone)
├── shop_img/               ← Shop gallery images (empty on clone)
├── Css/                    ← Stylesheets
├── js/                     ← JavaScript files
├── lib/                    ← Third-party libraries
└── img/                    ← Static assets
```

## 🔐 Security Notes

- `config.php` is excluded from Git via `.gitignore` to protect database credentials.
- Always use `config.example.php` as a template when setting up on a new machine.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
