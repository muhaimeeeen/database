-- Sample Data for Property Database
-- Run this file after running schema.sql to populate the database with test data

USE property_db;

-- Insert Property Types
INSERT INTO property_types (type_name, description) VALUES
('House', 'Single family home'),
('Apartment', 'Multi-unit residential'),
('Condo', 'Condominium unit'),
('Townhouse', 'Multi-floor attached home'),
('Villa', 'Luxury standalone residence');

-- Insert Sample Properties
INSERT INTO properties (title, description, type_id, price, location, address, city, state, postal_code, bedrooms, bathrooms, area_sqft, year_built, status, featured, listing_date) VALUES
('Modern Downtown Apartment', 'Beautiful modern apartment in the heart of downtown. Features stunning city views, high-end finishes, and walking distance to all amenities.', 2, 450000.00, 'Downtown', '123 Main Street, Unit 505', 'Singapore', 'Central', '123456', 2, 2, 1200, 2020, 'available', TRUE, '2025-10-15'),
('Spacious Family House with Garden', 'Charming 4-bedroom family home with large garden and modern upgrades. Quiet neighborhood with excellent schools nearby.', 1, 850000.00, 'Suburbs', '456 Oak Avenue', 'Singapore', 'East', '234567', 4, 3, 2500, 2015, 'available', TRUE, '2025-10-20'),
('Luxury Waterfront Condo', 'Exclusive waterfront condominium with breathtaking views. Premium finishes throughout, private balcony.', 3, 1200000.00, 'Waterfront', '789 Marina Boulevard, #15-08', 'Singapore', 'South', '345678', 3, 2, 1800, 2022, 'available', TRUE, '2025-11-01'),
('Cozy Studio in Central District', 'Perfect starter home or investment property. Well-maintained studio apartment in prime location.', 2, 280000.00, 'Central', '321 Central Road, #03-12', 'Singapore', 'Central', '456789', 1, 1, 550, 2018, 'available', FALSE, '2025-10-25'),
('Elegant Townhouse with Modern Design', 'Beautifully designed 3-story townhouse featuring contemporary architecture and smart home technology.', 4, 720000.00, 'North District', '654 Elm Street', 'Singapore', 'North', '567890', 3, 2, 1900, 2021, 'available', TRUE, '2025-11-05'),
('Luxury Villa with Private Pool', 'Magnificent luxury villa featuring 5 bedrooms, private swimming pool, and landscaped gardens.', 5, 2500000.00, 'Elite District', '88 Prestige Avenue', 'Singapore', 'West', '678901', 5, 4, 4500, 2023, 'available', TRUE, '2025-11-07');

-- Insert Property Images
INSERT INTO property_images (property_id, image_url, is_primary, display_order) VALUES
(1, 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800', TRUE, 1),
(1, 'https://images.unsplash.com/photo-1502672260066-6bc36a5c3c1b?w=800', FALSE, 2),
(1, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800', FALSE, 3),
(2, 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800', TRUE, 1),
(2, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800', FALSE, 2),
(3, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800', TRUE, 1),
(4, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800', TRUE, 1),
(5, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800', TRUE, 1),
(6, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800', TRUE, 1);

-- Insert Amenities
INSERT INTO amenities (amenity_name, icon_class) VALUES
('Swimming Pool', 'fa-swimming-pool'),
('Gym', 'fa-dumbbell'),
('Parking', 'fa-car'),
('Security', 'fa-shield-alt'),
('Garden', 'fa-tree'),
('Elevator', 'fa-elevator'),
('Air Conditioning', 'fa-wind'),
('Modern Kitchen', 'fa-utensils'),
('BBQ Area', 'fa-fire'),
('Tennis Court', 'fa-tennis-ball');

-- Insert Property Amenities
INSERT INTO property_amenities (property_id, amenity_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 6),
(2, 5), (2, 3), (2, 7), (2, 8),
(3, 1), (3, 2), (3, 3), (3, 9), (3, 10),
(4, 3), (4, 4), (4, 7),
(5, 3), (5, 7), (5, 8),
(6, 1), (6, 2), (6, 3), (6, 4), (6, 5), (6, 7);

-- Insert Sample Inquiries
INSERT INTO inquiries (property_id, name, email, phone, message, status) VALUES
(1, 'John Doe', 'john@example.com', '+65 9123 4567', 'I am interested in viewing this apartment. When can I schedule a visit?', 'new'),
(2, 'Jane Smith', 'jane@example.com', '+65 9234 5678', 'Is this property still available? I would like more information about the neighborhood.', 'contacted'),
(3, 'Michael Chen', 'michael@example.com', '+65 9345 6789', 'Beautiful property! What are the maintenance fees?', 'new');
