<?php

    $host    = 'localhost';
    $db      = 'job_portal_core_php';
    $user    = 'root';
    $pass    = '';
    $charset = 'utf8mb4';
    $dsn     = "mysql:host=$host;dbname=$db;charset=$charset";

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo "DB Connection failed: " . $e->getMessage();
        exit;
    }
?>

<!-- CREATE DATABASE job_portal_core_php;
    USE job_portal_core_php;

    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','user') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE category (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_name VARCHAR(100) NOT NULL,
        status BOOLEAN NOT NULL DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE job (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        image VARCHAR(100),
        city VARCHAR(100),
        job_type VARCHAR(50),
        salary DECIMAL(10,2),
        description TEXT,
        responsibility TEXT,
        qualification TEXT,
        post_date DATE,
        vacancy INT,
        company_details TEXT,
        category_id INT,
        FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE CASCADE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    INSERT INTO users (name, email, password, role)
    VALUES ('Admin','admin@jobportal.com',MD5('Password123#'),'admin')
    -->
