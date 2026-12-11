-- USERS

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@gmail.com', '$2y$10$sbhhvhy1mOmu.OB7gHmT9uLT73bZUDm/jOUlW0YWMjvZq5YFpvrEu', 'admin');

-- COUPLES

INSERT INTO couples (groom_name, bride_name, wedding_date, budget, user_id) VALUES
('Jean Claude', 'Alice Uwase', '2027-01-15', 5000000.00, 1);

-- VENDORS

INSERT INTO vendors (name, service_type, price, contact_email) VALUES
('Bright Photography', 'Photography', 750000.00, 'bright@example.com'),
('Royal Catering', 'Catering', 1200000.00, 'catering@example.com'),
('Amazing Decor', 'Decoration', 900000.00, 'decor@example.com');

-- BOOKINGS

INSERT INTO bookings (couple_id, vendor_id, booking_date, amount, status) VALUES
(1, 1, '2027-01-15', 750000.00, 'confirmed'),
(1, 2, '2027-01-15', 1200000.00, 'pending');