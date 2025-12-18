CREATE DATABASE car_rental;
USE car_rental;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cars table
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    type ENUM('economy', 'luxury', 'suv', 'sports') NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    seats INT NOT NULL,
    transmission ENUM('manual', 'automatic') NOT NULL,
    fuel_type ENUM('petrol', 'diesel', 'electric') NOT NULL,
    image_path VARCHAR(255),
    available BOOLEAN DEFAULT TRUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    total_days INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- Insert sample cars
INSERT INTO cars (name, brand, type, price_per_day, seats, transmission, fuel_type, image_path, description) VALUES
('Toyota Corolla', 'Toyota', 'economy', 35.00, 5, 'automatic', 'petrol', 'corolla.jpg', 'Reliable and fuel-efficient compact car'),
('Honda Civic', 'Honda', 'economy', 38.00, 5, 'automatic', 'petrol', 'civic.jpg', 'Comfortable and stylish sedan'),
('BMW 3 Series', 'BMW', 'luxury', 85.00, 5, 'automatic', 'petrol', 'bmw3.jpg', 'Luxury sedan with premium features'),
('Mercedes C-Class', 'Mercedes', 'luxury', 90.00, 5, 'automatic', 'petrol', 'mercedes-c.jpg', 'Elegant and powerful luxury car'),
('Toyota RAV4', 'Toyota', 'suv', 55.00, 5, 'automatic', 'petrol', 'rav4.jpg', 'Spacious and versatile SUV'),
('Ford Explorer', 'Ford', 'suv', 60.00, 7, 'automatic', 'diesel', 'explorer.jpg', 'Family-friendly SUV with ample space'),
('Porsche 911', 'Porsche', 'sports', 150.00, 2, 'automatic', 'petrol', 'porsche911.jpg', 'High-performance sports car'),
('Audi R8', 'Audi', 'sports', 160.00, 2, 'automatic', 'petrol', 'audir8.jpg', 'Exotic supercar experience');