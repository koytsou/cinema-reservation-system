-- Database schema for the Cinema Reservation System (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS cinema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinema;

CREATE TABLE users (
    u_id   INT AUTO_INCREMENT PRIMARY KEY,
    fname  VARCHAR(50)  NOT NULL,
    lname  VARCHAR(50)  NOT NULL,
    email  VARCHAR(100) NOT NULL UNIQUE,
    pw     VARCHAR(255) NOT NULL,              -- password_hash() output
    tel    VARCHAR(20),
    role   ENUM('user', 'admin') NOT NULL DEFAULT 'user'
);

-- Movies now showing
CREATE TABLE movies (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(150) NOT NULL,
    description  TEXT,
    image_url    LONGBLOB,                     -- poster image
    rating       LONGBLOB,                     -- rating badge image
    category     VARCHAR(50),
    trailer      VARCHAR(255)                  -- YouTube embed URL
);

-- Coming soon
CREATE TABLE shortly LIKE movies;

CREATE TABLE reservations (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    reservation_date  DATE        NOT NULL,
    reservation_time  VARCHAR(10) NOT NULL,
    seat_number       VARCHAR(10) NOT NULL,
    movie_id          INT NOT NULL,
    u_id              INT NOT NULL,
    UNIQUE KEY one_booking_per_seat (movie_id, reservation_date, reservation_time, seat_number),
    FOREIGN KEY (u_id)     REFERENCES users(u_id) ON DELETE CASCADE
);
