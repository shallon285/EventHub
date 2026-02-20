-- ============================================================
-- Event Booking Website - Database Schema
-- Compatible with MySQL 5.7+ / MariaDB 10.3+
-- Run this file in phpMyAdmin or MySQL CLI to set up the DB
-- ============================================================

-- Create the database
CREATE DATABASE IF NOT EXISTS event_booking
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE event_booking;

-- ============================================================
-- USERS TABLE
-- Stores registered users and admins
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    email       VARCHAR(150)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,               -- bcrypt hash
    role        ENUM('user', 'admin') DEFAULT 'user',   -- role-based access
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_email (email),
    INDEX idx_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- EVENTS TABLE
-- Stores all events created by admins
-- ============================================================
CREATE TABLE IF NOT EXISTS events (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(200)    NOT NULL,
    description     TEXT            NOT NULL,
    event_date      DATETIME        NOT NULL,
    location        VARCHAR(255)    NOT NULL,
    price           DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    total_seats     INT             NOT NULL DEFAULT 100,
    available_seats INT             NOT NULL DEFAULT 100,
    image           VARCHAR(255)    DEFAULT 'default-event.jpg',
    created_at      DATETIME        DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_event_date (event_date),
    INDEX idx_available  (available_seats)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- BOOKINGS TABLE
-- Stores ticket bookings linking users to events
-- ============================================================
CREATE TABLE IF NOT EXISTS bookings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT             NOT NULL,
    event_id    INT             NOT NULL,
    num_tickets INT             NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    booking_ref VARCHAR(20)     NOT NULL UNIQUE,        -- e.g., BK-20260219-A3F8
    status      ENUM('confirmed', 'cancelled') DEFAULT 'confirmed',
    created_at  DATETIME        DEFAULT CURRENT_TIMESTAMP,

    -- Foreign key: user_id → users(id)
    -- ON DELETE CASCADE: if user is deleted, their bookings are removed
    -- ON UPDATE CASCADE: if user id changes, bookings update accordingly
    CONSTRAINT fk_bookings_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    -- Foreign key: event_id → events(id)
    -- ON DELETE CASCADE: if event is deleted, related bookings are removed
    -- ON UPDATE CASCADE: if event id changes, bookings update accordingly
    CONSTRAINT fk_bookings_event
        FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_user_id    (user_id),
    INDEX idx_event_id   (event_id),
    INDEX idx_booking_ref(booking_ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin user (password: Admin@123)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@eventbooking.com', '$2y$10$8KzQGZ5K5y0nh6r9NU7X8eN3MjKxMNzVFfGh1C8j0bRdFq3FtNdKe', 'admin');

-- Regular users (password for both: User@123)
INSERT INTO users (name, email, password, role) VALUES
('John Doe',  'john@example.com',  '$2y$10$vI8aWBnW3fID.ZQ4XoDAduTghHIzG9MjPGaLHBqUaChsYi6Q5ly4O', 'user'),
('Jane Smith', 'jane@example.com', '$2y$10$vI8aWBnW3fID.ZQ4XoDAduTghHIzG9MjPGaLHBqUaChsYi6Q5ly4O', 'user');

-- Sample Events
INSERT INTO events (title, description, event_date, location, price, total_seats, available_seats, image) VALUES
(
    'Tech Innovation Summit 2026',
    'Join industry leaders and innovators at the premier technology conference of the year. Explore cutting-edge advancements in AI, blockchain, IoT, and cloud computing. Network with top professionals and gain insights into the future of tech.',
    '2026-04-15 09:00:00',
    'Kigali Convention Centre, Kigali',
    75.00,
    500,
    485,
    'default-event.jpg'
),
(
    'Live Jazz Night',
    'An unforgettable evening of smooth jazz performances by world-renowned musicians. Enjoy a curated selection of classic and contemporary jazz in an intimate setting with premium drinks and appetizers.',
    '2026-03-20 19:00:00',
    'Blue Note Lounge, Kigali',
    35.00,
    150,
    142,
    'default-event.jpg'
),
(
    'Marathon for Charity',
    'Run for a cause! Participate in our annual charity marathon supporting education for underprivileged children. Categories include 5K, 10K, half-marathon, and full marathon. All fitness levels welcome.',
    '2026-05-10 06:00:00',
    'Amahoro National Stadium, Kigali',
    15.00,
    2000,
    1950,
    'default-event.jpg'
),
(
    'Digital Art Exhibition',
    'Discover the intersection of art and technology at this immersive exhibition featuring digital installations, VR experiences, and NFT galleries from artists around the globe.',
    '2026-06-01 10:00:00',
    'Inema Arts Center, Kigali',
    20.00,
    300,
    290,
    'default-event.jpg'
),
(
    'Startup Pitch Competition',
    'Watch 20 of the most promising startups pitch their ideas to a panel of investors and industry experts. Great networking opportunity for entrepreneurs, investors, and tech enthusiasts.',
    '2026-04-28 14:00:00',
    'Norrsken House, Kigali',
    0.00,
    200,
    180,
    'default-event.jpg'
),
(
    'Cooking Masterclass: African Fusion',
    'Learn to create stunning African-fusion dishes from celebrity chef Amara Osei. Hands-on session covering modern techniques with traditional African flavors. Ingredients and tools provided.',
    '2026-03-30 11:00:00',
    'Marriott Hotel, Kigali',
    50.00,
    40,
    35,
    'default-event.jpg'
);

-- Sample Bookings
INSERT INTO bookings (user_id, event_id, num_tickets, total_price, booking_ref) VALUES
(2, 1, 3, 225.00, 'BK-20260219-X7K2'),
(2, 2, 2, 70.00,  'BK-20260219-M4P9'),
(3, 1, 2, 150.00, 'BK-20260219-R1T5');
