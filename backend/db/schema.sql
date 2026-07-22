-- GharRide normalized schema (up to 4NF)
-- Create database first, then run this schema file.

CREATE TABLE roles (
  role_id INT AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(32) NOT NULL UNIQUE
);

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(32) NOT NULL,
  city VARCHAR(100) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

CREATE TABLE user_addresses (
  address_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  address_line1 VARCHAR(190) NOT NULL,
  address_line2 VARCHAR(190) DEFAULT NULL,
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) DEFAULT NULL,
  country VARCHAR(80) DEFAULT 'India',
  postal_code VARCHAR(20) DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE listings (
  listing_id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NOT NULL,
  listing_type VARCHAR(20) NOT NULL,
  title VARCHAR(160) NOT NULL,
  description TEXT,
  city VARCHAR(100) NOT NULL,
  price_amount DECIMAL(10,2) NOT NULL,
  price_unit VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES users(user_id)
);

CREATE TABLE listing_media (
  media_id INT AUTO_INCREMENT PRIMARY KEY,
  listing_id INT NOT NULL,
  media_url VARCHAR(255) NOT NULL,
  media_type VARCHAR(30) DEFAULT 'image',
  FOREIGN KEY (listing_id) REFERENCES listings(listing_id)
);

CREATE TABLE booking_addons (
  addon_id INT AUTO_INCREMENT PRIMARY KEY,
  addon_name VARCHAR(120) NOT NULL,
  addon_price DECIMAL(10,2) NOT NULL
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  listing_id INT NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  guests INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES users(user_id),
  FOREIGN KEY (listing_id) REFERENCES listings(listing_id)
);

CREATE TABLE booking_addon_items (
  booking_id INT NOT NULL,
  addon_id INT NOT NULL,
  PRIMARY KEY (booking_id, addon_id),
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
  FOREIGN KEY (addon_id) REFERENCES booking_addons(addon_id)
);

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method VARCHAR(30) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  reference_id VARCHAR(80) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

CREATE TABLE user_sessions (
  session_id VARCHAR(128) PRIMARY KEY,
  user_id INT NOT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_seen TIMESTAMP NULL DEFAULT NULL,
  expires_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE email_logs (
  email_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  email_type VARCHAR(40) NOT NULL,
  to_email VARCHAR(190) NOT NULL,
  subject VARCHAR(190) NOT NULL,
  status VARCHAR(20) NOT NULL,
  error_message TEXT,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Nested FIFO queues for booking processing
CREATE TABLE queue_groups (
  group_id INT AUTO_INCREMENT PRIMARY KEY,
  queue_name VARCHAR(40) NOT NULL,
  group_key VARCHAR(80) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_queue_group (queue_name, group_key)
);

CREATE TABLE queue_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  group_id INT NOT NULL,
  payload_json TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  processed_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (group_id) REFERENCES queue_groups(group_id)
);

-- Seed roles
INSERT INTO roles (role_name) VALUES ('customer'), ('owner'), ('admin');
