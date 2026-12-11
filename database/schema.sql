-- =========================================
-- ONLINE WEDDING PLANNING SYSTEM
-- DATABASE STRUCTURE
-- =========================================

CREATE DATABASE IF NOT EXISTS wedding_db;

USE wedding_db;

-- =========================================
-- TABLE 1: USERS
-- =========================================

CREATE TABLE users (

    user_id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    role ENUM('admin', 'couple', 'vendor')
    NOT NULL DEFAULT 'couple',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE (username)

) ENGINE=InnoDB;


-- =========================================
-- TABLE 2: COUPLES
-- =========================================

CREATE TABLE couples (

    couple_id INT AUTO_INCREMENT PRIMARY KEY,

    groom_name VARCHAR(100) NOT NULL,

    bride_name VARCHAR(100) NOT NULL,

    wedding_date DATE NOT NULL,

    budget DECIMAL(12,2) NOT NULL,

    user_id INT NOT NULL UNIQUE,

    CONSTRAINT fk_couples_users

    FOREIGN KEY (user_id)

    REFERENCES users(user_id)

    ON UPDATE CASCADE

    ON DELETE CASCADE

) ENGINE=InnoDB;


-- =========================================
-- TABLE 3: VENDORS
-- =========================================

CREATE TABLE vendors (

    vendor_id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,

    service_type VARCHAR(100) NOT NULL,

    price DECIMAL(12,2) NOT NULL,

    contact_email VARCHAR(150) NOT NULL UNIQUE

) ENGINE=InnoDB;


-- =========================================
-- TABLE 4: BOOKINGS
-- =========================================

CREATE TABLE bookings (

    booking_id INT AUTO_INCREMENT PRIMARY KEY,

    couple_id INT NOT NULL,

    vendor_id INT NOT NULL,

    booking_date DATE NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    status ENUM(
        'pending',
        'confirmed',
        'cancelled',
        'completed'
    ) NOT NULL DEFAULT 'pending',

    CONSTRAINT fk_bookings_couples

    FOREIGN KEY (couple_id)

    REFERENCES couples(couple_id)

    ON UPDATE CASCADE

    ON DELETE CASCADE,

    CONSTRAINT fk_bookings_vendors

    FOREIGN KEY (vendor_id)

    REFERENCES vendors(vendor_id)

    ON UPDATE CASCADE

    ON DELETE RESTRICT

) ENGINE=InnoDB;


-- =========================================
-- DATABASE INDEXES
-- =========================================

CREATE INDEX idx_vendor_service
ON vendors(service_type);

CREATE INDEX idx_booking_date
ON bookings(booking_date);

CREATE INDEX idx_booking_status
ON bookings(status);


-- =========================================
-- END OF DATABASE STRUCTURE
-- =========================================