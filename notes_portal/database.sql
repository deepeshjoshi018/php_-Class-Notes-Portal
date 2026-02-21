CREATE DATABASE IF NOT EXISTS notes_db;
USE notes_db;

CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(100),
    title VARCHAR(200),
    file_name VARCHAR(255),
    upload_date DATE
);
