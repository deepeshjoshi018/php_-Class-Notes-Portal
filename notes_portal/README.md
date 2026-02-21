# 📚 Class Notes Sharing Portal

A simple PHP project for teachers to upload notes (PDF/DOC) and students to view & download them by subject.

## 🚀 Setup Steps

### 1. Database Setup
- Open **phpMyAdmin** or MySQL
- Run `database.sql` to create database and table:
  ```sql
  CREATE DATABASE notes_db;
  USE notes_db;
  
  CREATE TABLE notes (
      id INT AUTO_INCREMENT PRIMARY KEY,
      subject VARCHAR(100),
      title VARCHAR(200),
      file_name VARCHAR(255),
      upload_date DATE
  );
  ```

### 2. Configure `db.php`
Edit these values if needed:
- `$host` = "localhost"
- `$user` = "root"
- `$pass` = "" 
- `$db` = "notes_db"

### 3. Run with XAMPP/WAMP
- Copy `notes_portal` folder to `htdocs`
- Start Apache + MySQL
- Visit: `http://localhost/notes_portal/`

## 📁 Project Structure

| File | Purpose |
|------|---------|
| `index.php` | Student view – list & download notes |
| `upload.php` | Teacher – upload form |
| `save_notes.php` | Save uploaded notes to DB + file |
| `downloads.php` | Download file handler |
| `db.php` | Database connection |
| `uploads/` | Stored PDF/DOC files |

## ✨ Features

- ✅ PDF & DOC only (validation)
- ✅ File size limit: 5MB
- ✅ Subject filter & Search
- ✅ SQL injection protected (prepared statements)
- ✅ Nice UI with gradient background

## 📌 Flow

```
Teacher → upload.php → save_notes.php → Database + uploads/
Student → index.php → downloads.php → File download
```
