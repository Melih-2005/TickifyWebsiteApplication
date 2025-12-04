-- ===========================================================
--  MOCK DATA FOR TICKIFY DATABASE
--  This file contains sample data for all tables
--  Execute this AFTER running Group_5_all_SQL.sql
-- ===========================================================

-- ===========================================================
--  USER ACCOUNTS
-- ===========================================================
-- Note: Passwords are plain text here - will be hashed by trigger
-- Password: password123 for all users

-- Admins
INSERT INTO user_account (email, first_name, last_name, sex, date_of_birth, phone_number, permission_id, account_status, user_password) VALUES
('admin@tickify.com', 'Sarah', 'Johnson', 'female', '1985-03-15', '+3161234567890', 'admin', 'active', 'password123'),
('support@tickify.com', 'Michael', 'Chen', 'male', '1990-07-22', '+3169876543210', 'admin', 'active', 'password123');

-- Providers (Event Hosts)
INSERT INTO user_account (email, first_name, last_name, sex, date_of_birth, phone_number, company_name, permission_id, account_status, user_password) VALUES
('john.provider@events.com', 'John', 'Smith', 'male', '1988-05-10', '+3162012345678', 'Smith Events Ltd', 'provider', 'approved', 'password123'),
('emma.concerts@music.com', 'Emma', 'Williams', 'female', '1992-11-30', '+3163456789012', 'Williams Music Productions', 'provider', 'approved', 'password123'),
('alex.sports@arena.com', 'Alex', 'Martinez', 'other', '1987-09-18', '+3164567890123', 'Arena Sports Management', 'provider', 'approved', 'password123'),
('lisa.theater@stage.com', 'Lisa', 'Anderson', 'female', '1995-02-25', '+3165678901234', 'Anderson Theater Group', 'provider', 'pending', 'password123');

-- Customers
INSERT INTO user_account (email, first_name, last_name, sex, date_of_birth, phone_number, default_payment_method, permission_id, account_status, user_password) VALUES
('alice.customer@email.com', 'Alice', 'Brown', 'female', '1998-06-12', '+3166789012345', 'Credit Card', 'customer', 'active', 'password123'),
('bob.jones@email.com', 'Bob', 'Jones', 'male', '1995-08-20', '+3167890123456', 'PayPal', 'customer', 'active', 'password123'),
('carol.davis@email.com', 'Carol', 'Davis', 'female', '2000-01-05', '+3168901234567', 'Credit Card', 'customer', 'active', 'password123'),
('david.miller@email.com', 'David', 'Miller', 'male', '1997-12-15', '+3169012345678', 'Debit Card', 'customer', 'active', 'password123'),
('emily.wilson@email.com', 'Emily', 'Wilson', 'female', '1999-04-08', '+3160123456789', 'Credit Card', 'customer', 'active', 'password123'),
('frank.moore@email.com', 'Frank', 'Moore', 'male', '1996-10-30', '+3161234567012', 'PayPal', 'customer', 'suspended', 'password123');

-- ===========================================================
--  EVENTS
-- ===========================================================
-- Future events (will pass the date check)
INSERT INTO event (event_name, category_id, event_start_time, event_date, event_location_name, event_country, event_city, event_postalcode, event_street_name, event_street_number, event_description, total_tickets, event_status, host_id, event_image) VALUES
('Rock Festival 2025', 1, '18:00:00', '2025-12-15', 'Megaland Arena', 'Netherlands', 'Amsterdam', '1012AB', 'Damrak', '123', 'The biggest rock festival of the year featuring international artists!', 5000, 'active', 4, '/images/events/rock_festival.jpg'),
('Champions League Final', 2, '20:45:00', '2025-12-28', 'Johan Cruijff Arena', 'Netherlands', 'Amsterdam', '1101AX', 'Arena Boulevard', '1', 'Experience the ultimate football showdown live!', 55000, 'active', 5, '/images/events/champions_league.jpg'),
('Shakespeare Nights', 3, '19:30:00', '2026-01-10', 'Royal Theater', 'Netherlands', 'The Hague', '2514AB', 'Korte Voorhout', '3', 'A magical evening of Shakespeare classics performed by renowned actors.', 800, 'active', 6, '/images/events/shakespeare.jpg'),
('Electronic Music Festival', 4, '14:00:00', '2026-02-20', 'Beach Festival Grounds', 'Netherlands', 'Zandvoort', '2041AE', 'Boulevard Paulus Loot', '5', 'Three days of non-stop electronic music at the beach!', 15000, 'active', 4, '/images/events/electronic_fest.jpg'),
('Comedy Night Special', 5, '20:00:00', '2025-12-15', 'Comedy Club Downtown', 'Netherlands', 'Rotterdam', '3011AD', 'Witte de Withstraat', '42', 'Stand-up comedy featuring the best Dutch comedians.', 300, 'active', 3, '/images/events/comedy_night.jpg'),
('Tech Conference 2025', 6, '09:00:00', '2026-03-05', 'Convention Center', 'Netherlands', 'Utrecht', '3521AB', 'Jaarbeursboulevard', '6', 'The largest technology conference in Europe with keynotes from industry leaders.', 2000, 'active', 3, '/images/events/tech_conf.jpg'),
('Jazz in the Park', 1, '16:00:00', '2026-06-30', 'Vondelpark Pavilion', 'Netherlands', 'Amsterdam', '1071AA', 'Vondelpark', '1', 'Smooth jazz performances in the beautiful Vondelpark setting.', 1200, 'active', 4, '/images/events/jazz_park.jpg'),
('Marathon Amsterdam', 2, '09:00:00', '2026-10-15', 'Olympic Stadium', 'Netherlands', 'Amsterdam', '1076DE', 'Olympisch Stadion', '2', 'Join thousands of runners in the annual Amsterdam Marathon!', 25000, 'active', 5, '/images/events/marathon.jpg');

-- ===========================================================
--  TICKET TYPES
-- ===========================================================
-- Rock Festival tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(1, 'vip', 500, 299.99),
(1, 'premium', 1500, 149.99),
(1, 'regular', 3000, 89.99);

-- Champions League Final tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(2, 'vip', 1000, 499.99),
(2, 'premium', 10000, 199.99),
(2, 'regular', 44000, 99.99);

-- Shakespeare Nights tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(3, 'premium', 200, 79.99),
(3, 'regular', 600, 49.99);

-- Electronic Music Festival tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(4, 'vip', 1000, 199.99),
(4, 'regular', 14000, 89.99);

-- Comedy Night tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(5, 'premium', 100, 59.99),
(5, 'regular', 200, 39.99);

-- Tech Conference tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(6, 'vip', 200, 899.99),
(6, 'premium', 800, 499.99),
(6, 'regular', 1000, 299.99);

-- Jazz in the Park tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(7, 'premium', 400, 69.99),
(7, 'regular', 800, 39.99);

-- Marathon tickets
INSERT INTO ticket_type (event_id, ticket_type_name, amount_of_tickets, price) VALUES
(8, 'standard', 25000, 49.99);

-- ===========================================================
--  TICKETS
-- ===========================================================
-- Sample tickets for Rock Festival (event_id = 1)
-- VIP tickets (ticket_type_id = 1)
INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 1, 'not sold' FROM generate_series(1, 450);

INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 1, 'sold' FROM generate_series(1, 50);

-- Premium tickets (ticket_type_id = 2)
INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 2, 'not sold' FROM generate_series(1, 1200);

INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 2, 'sold' FROM generate_series(1, 300);

-- Regular tickets (ticket_type_id = 3)
INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 3, 'not sold' FROM generate_series(1, 2500);

INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 1, 3, 'sold' FROM generate_series(1, 500);

-- Sample tickets for Comedy Night (event_id = 5)
-- Premium tickets (ticket_type_id = 9)
INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 5, 9, 'not sold' FROM generate_series(1, 80);

INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 5, 9, 'sold' FROM generate_series(1, 20);

-- Regular tickets (ticket_type_id = 10)
INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 5, 10, 'not sold' FROM generate_series(1, 150);

INSERT INTO ticket (event_id, ticket_type_id, status) 
SELECT 5, 10, 'sold' FROM generate_series(1, 50);

-- ===========================================================
--  ORDERS
-- ===========================================================
-- Completed orders (paid)
INSERT INTO orders (seller_id, buyer_id, total_price, status) VALUES
(4, 7, 299.97, 'paid'),
(4, 8, 149.99, 'paid'),
(3, 9, 119.98, 'paid'),
(4, 10, 89.99, 'paid'),
(4, 11, 449.97, 'paid');

-- Pending orders
INSERT INTO orders (seller_id, buyer_id, total_price, status, expires_at) VALUES
(4, 7, 179.98, 'pending_payment', NOW() + INTERVAL '14 minutes 30 seconds'),
(5, 8, 99.99, 'pending_payment', NOW() + INTERVAL '5 minutes');

-- Cart orders
INSERT INTO orders (seller_id, buyer_id, total_price, status, expires_at) VALUES
(3, 9, 79.99, 'cart', NOW() + INTERVAL '15 minutes');

-- ===========================================================
--  ORDER_TICKET (Junction table)
-- ===========================================================
-- Link sold tickets to orders
-- Order 1: 3 VIP tickets for Rock Festival
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(1, 451), (1, 452), (1, 453);

-- Order 2: 1 Premium ticket for Rock Festival
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(2, 501);

-- Order 3: 2 Regular tickets for Comedy Night
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(3, 4301), (3, 4302);

-- Order 4: 1 Regular ticket for Rock Festival
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(4, 2001);

-- Order 5: 3 Regular tickets for Rock Festival
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(5, 2002), (5, 2003), (5, 2004);

-- Order 6 (pending): 2 Premium tickets for Rock Festival
INSERT INTO order_ticket (order_id, ticket_id) VALUES
(6, 502), (6, 503);

-- Order 7 (pending): 1 Regular ticket for Champions League
-- Note: We'd need to create Champions League tickets first, skipping for brevity

-- ===========================================================
--  PAYMENTS
-- ===========================================================
-- Payments for completed orders
INSERT INTO payment (payment_method, bank_account, total_amount, user_id, order_id, approved_status, received_daytime) VALUES
('Credit Card', 'NL91ABNA0417164300', 299.97, 7, 1, 'approved', NOW()),
('PayPal', 'paypal.email@example.com', 149.99, 8, 2, 'approved', NOW()),
('Credit Card', 'NL20INGB0001234567', 119.98, 9, 3, 'approved', NOW()),
('Debit Card', 'NL43RABO0300065264', 89.99, 10, 4, 'approved', NOW()),
('Credit Card', 'NL91ABNA0417164301', 449.97, 11, 5, 'approved', NOW());

-- Pending payments
INSERT INTO payment (payment_method, bank_account, total_amount, user_id, order_id, approved_status) VALUES
('Credit Card', 'NL91ABNA0417164300', 179.98, 7, 6, 'pending'),
('PayPal', 'paypal.email@example.com', 99.99, 8, 7, 'pending');

-- ===========================================================
--  REVIEWS
-- ===========================================================
-- Reviews for events
INSERT INTO review (customer_id, event_id, stars_rating, text_review) VALUES
(7, 1, 5, 'Amazing rock festival! The lineup was incredible and the organization was top-notch.'),
(8, 1, 4, 'Great event overall, though the food stands were quite expensive.'),
(9, 5, 5, 'Hilarious comedy night! All performers were excellent. Highly recommend!'),
(10, 1, 3, 'Good music but the venue was too crowded. Hard to move around.'),
(11, 5, 5, 'Best comedy show I have ever attended. Will definitely come again!');

-- ===========================================================
--  WISHLIST
-- ===========================================================
-- Customers adding events to wishlist
INSERT INTO wishlist (customer_id, event_id) VALUES
(7, 2),  -- Alice wishlists Champions League
(7, 3),  -- Alice wishlists Shakespeare Nights
(8, 4),  -- Bob wishlists Electronic Music Festival
(8, 6),  -- Bob wishlists Tech Conference
(9, 2),  -- Carol wishlists Champions League
(9, 7),  -- Carol wishlists Jazz in the Park
(10, 3), -- David wishlists Shakespeare Nights
(10, 8), -- David wishlists Marathon
(11, 4), -- Emily wishlists Electronic Music Festival
(11, 6); -- Emily wishlists Tech Conference

-- ===========================================================
--  END OF MOCK DATA
-- ===========================================================
-- Summary:
--   - 2 Admins
--   - 4 Providers
--   - 6 Customers
--   - 8 Events across various categories
--   - Multiple ticket types per event
--   - Sample tickets (generated in batches)
--   - 8 Orders (5 paid, 2 pending, 1 cart)
--   - Order-ticket relationships
--   - 7 Payments (5 approved, 2 pending)
--   - 5 Reviews
--   - 10 Wishlist entries
-- ===========================================================
