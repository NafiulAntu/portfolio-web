-- database/schema.sql
-- SQL schema for biodata project

CREATE DATABASE IF NOT EXISTS biodata_db;

USE biodata_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100),
    age INT,
    height VARCHAR(20),
    occupation VARCHAR(100),
    location VARCHAR(100),
    degree VARCHAR(100),
    institution VARCHAR(100),
    year INT,
    father VARCHAR(100),
    mother VARCHAR(100),
    siblings VARCHAR(100),
    hobbies TEXT,
    email VARCHAR(100),
    phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);