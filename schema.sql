SHOW DATABASES;

CREATE DATABASE IF NOT EXISTS cape_bird_monitoring;

USE cape_bird_monitoring;

CREATE TABLE IF NOT EXISTS bird_observations (
    observation_id INT AUTO_INCREMENT PRIMARY KEY,
    species_name VARCHAR(100) NOT NULL,
    site VARCHAR(100) NOT NULL,
    observation_date DATE NOT NULL,
    bird_count INT NOT NULL CHECK (bird_count >= 0),
    observer VARCHAR(100) NOT NULL
);

SHOW TABLES;

DESCRIBE bird_observations;