-- Run this in phpMyAdmin or MySQL to create the database and table
CREATE DATABASE IF NOT EXISTS project2_db;
USE project2_db;

DROP TABLE IF EXISTS registrations;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob_day INT,
    dob_month VARCHAR(20),
    dob_year INT,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(20),
    gender VARCHAR(10),
    address TEXT,
    city VARCHAR(100),
    pin_code VARCHAR(20),
    state VARCHAR(100),
    country VARCHAR(100),
    hobbies VARCHAR(255),
    hobbies_other VARCHAR(100),
    qual_classx_board VARCHAR(100),
    qual_classx_percent VARCHAR(10),
    qual_classx_year VARCHAR(10),
    qual_classxii_board VARCHAR(100),
    qual_classxii_percent VARCHAR(10),
    qual_classxii_year VARCHAR(10),
    qual_grad_board VARCHAR(100),
    qual_grad_percent VARCHAR(10),
    qual_grad_year VARCHAR(10),
    qual_masters_board VARCHAR(100),
    qual_masters_percent VARCHAR(10),
    qual_masters_year VARCHAR(10),
    course_applied VARCHAR(20),
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
