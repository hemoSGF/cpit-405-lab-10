-- Student ID:   2340115
-- Student Name: Ibrahim Alssaggaff
-- CPIT-405 Lab 10 - Database install file
-- Creates a small database that matches the Person / Professor classes (Task 2).
-- Run it in phpMyAdmin (Import tab) or with:  mysql -u root < lab10.sql

DROP DATABASE IF EXISTS cpit405_lab10;
CREATE DATABASE cpit405_lab10 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpit405_lab10;

-- Person: name
CREATE TABLE person (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Professor extends Person: one row per professor, linked to a person row
CREATE TABLE professor (
    person_id INT PRIMARY KEY,
    salary    DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_professor_person
        FOREIGN KEY (person_id) REFERENCES person(id)
        ON DELETE CASCADE
);

-- Sample data
INSERT INTO person (name) VALUES
    ('Ahmed'),
    ('Sara'),
    ('Khalid'),
    ('Noura');

INSERT INTO professor (person_id, salary) VALUES
    (3, 15000.50),   -- Khalid
    (4, 17250.00);   -- Noura

-- Check:
-- SELECT p.name, pr.salary FROM person p JOIN professor pr ON pr.person_id = p.id;
