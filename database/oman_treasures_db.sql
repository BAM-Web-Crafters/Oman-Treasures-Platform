CREATE DATABASE IF NOT EXISTS oman_treasures_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE oman_treasures_db;

-- 1. Destinations table (corresponds to DestinationItem in Part 3)
CREATE TABLE IF NOT EXISTS destinations (
    destination_id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    governorate VARCHAR(100) NOT NULL,
    destination_name VARCHAR(150) NOT NULL,
    best_experience VARCHAR(255) NOT NULL
);

INSERT INTO destinations (category, governorate, destination_name, best_experience) VALUES
('Mountain', 'A''Dakhiliyah', 'Jebel Shams', 'Hiking & Canyon Views'),
('Coastal / Wadi', 'South A''Sharqiyah', 'Wadi Shab', 'Swimming & Cave Exploration'),
('Heritage', 'Muscat', 'Mutrah Souq', 'Traditional Shopping & History'),
('Desert', 'North A''Sharqiyah', 'Sharqiyah Sands', 'Desert Camping & Dune Bashing'),
('Mountain', 'A''Dakhiliyah', 'Jebel Akhdar', 'Terraced Farms & Cool Climate');

-- 2. Itineraries table (corresponds to ItineraryStop in Part 3)
CREATE TABLE IF NOT EXISTS itineraries (
    itinerary_id INT AUTO_INCREMENT PRIMARY KEY,
    day_label VARCHAR(50) NOT NULL,
    time_slot VARCHAR(100) NOT NULL,
    activity VARCHAR(150) NOT NULL,
    governorate VARCHAR(100) NOT NULL,
    notes TEXT NOT NULL
);

INSERT INTO itineraries (day_label, time_slot, activity, governorate, notes) VALUES
('Day 1', '08:00 AM - 11:00 AM', 'Nizwa Fort & Souq', 'A''Dakhiliyah', 'Explore traditional crafts and Omani halwa.'),
('Day 1', '11:30 AM - 02:00 PM', 'Falaj Daris Park', 'A''Dakhiliyah', 'UNESCO heritage site picnic break.'),
('Day 2', '09:00 AM - 01:00 PM', 'Jebel Akhdar Terraced Farms', 'A''Dakhiliyah', '4WD vehicle required. Enjoy cool climate and fruit orchards.'),
('Day 2', '02:00 PM - 06:00 PM', 'Diana''s Point Viewpoint', 'A''Dakhiliyah', 'Breathtaking mountain canyon photography.'),
('Day 3', '08:00 AM - 02:00 PM', 'Jebel Shams (Balcony Walk)', 'A''Dakhiliyah', 'Hike along the Grand Canyon of Arabia.');

-- 3. Hidden gems table (corresponds to HiddenGem from add-gem.html and Part 3)
CREATE TABLE IF NOT EXISTS hidden_gems (
    gem_id INT AUTO_INCREMENT PRIMARY KEY,
    gem_title VARCHAR(150) NOT NULL,
    governorate VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    maps_link VARCHAR(255) DEFAULT NULL,
    gem_desc TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL
);

INSERT INTO hidden_gems (gem_title, governorate, category, maps_link, gem_desc, image_path) VALUES
('Bimmah Sinkhole', 'South A''Sharqiyah', 'Cave', 'https://www.google.com/maps/search/?api=1&query=Bimmah+Sinkhole+Oman', 'Natural turquoise limestone sinkhole ideal for a quick swim.', 'images/bimmah-sinkhole.jpg'),
('Wadi Darbat', 'Dhofar', 'Wadi', 'https://www.google.com/maps/search/?api=1&query=Wadi+Darbat+Salalah', 'Scenic valley with seasonal waterfalls and lush greenery.', 'images/wadi-darbat.jpg'),
('Falaj Daris', 'A''Dakhiliyah', 'Heritage', 'https://www.google.com/maps/search/?api=1&query=Falaj+Daris+Nizwa+Oman', 'Historic UNESCO-listed falaj system in Nizwa.', 'images/falaj-daris.jpg'),
('Khasab Fjords', 'Musandam', 'Beach', 'https://www.google.com/maps/search/?api=1&query=Khasab+Fjords+Musandam', 'Dramatic sea fjords and dhow boat trips.', 'images/khasab-fjords.jpg'),
('Ain Al Kasfah', 'South Al Batinah', 'Wadi', 'https://www.google.com/maps/search/?api=1&query=Ain+Al+Kasfah+Rustaq', 'Warm mineral sulfur spring located in Rustaq.', 'images/ain-alkasfah.jpg');