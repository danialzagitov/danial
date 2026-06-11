CREATE DATABASE korochki CHARACTER SET utf8;

USE korochki;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50),
    password VARCHAR(50),
    fio VARCHAR(100),
    phone VARCHAR(30),
    email VARCHAR(100)
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    course VARCHAR(100),
    start_date VARCHAR(30),
    payment VARCHAR(50),
    status VARCHAR(50)
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    text TEXT
);
