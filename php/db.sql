-- tabslides in Action - Database Schema
CREATE DATABASE IF NOT EXISTS tabslides CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tabslides;

-- Categories (Tabs / Accordion items)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon_path VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Slides (per category)
CREATE TABLE IF NOT EXISTS slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    tag_label VARCHAR(100),
    title VARCHAR(255) NOT NULL,
    learn_more_url VARCHAR(255) DEFAULT '#',
    image_path VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- category data
INSERT INTO categories (name, icon_path, sort_order) VALUES
('Learning', 'assets/DL-learning.svg', 1),
('Technology', 'assets/DL-Technology.svg', 2),
('Communication', 'assets/DL-communication.svg', 3);

INSERT INTO slides (category_id, tag_label, title, learn_more_url, image_path, sort_order) VALUES
(1, 'DIGITAL LEARNING INFRASTRUCTURE', 'Usability enhancement and Training for Transaction Portal for Customers', '#', 'assets/ai.jpg', 1),
(1, 'LEARNING MANAGEMENT', 'Comprehensive e-Learning Solutions for Enterprise Teams', '#', 'assets/cloud.jpg', 2),
(1, 'WORKFORCE DEVELOPMENT', 'Scalable Training Programs Driving Organisational Growth', '#', 'assets/DL-Technology.jpg', 3),
(2, 'TECHNOLOGY INNOVATION', 'Cutting-Edge Technology Solutions for Modern Businesses', '#', 'assets/cloud.jpg', 1),
(2, 'CLOUD INFRASTRUCTURE', 'Robust and Scalable Cloud Architecture for Enterprises', '#', 'assets/ai.jpg', 2),
(2, 'DIGITAL TRANSFORMATION', 'End-to-End Digital Transformation Strategy and Execution', '#', 'assets/DL-Technology.jpg', 3),
(3, 'COMMUNICATION PLATFORMS', 'Unified Communication Tools for Distributed Teams', '#', 'assets/DL-Technology.jpg', 1),
(3, 'DIGITAL OUTREACH', 'Targeted Communication Campaigns with Measurable Impact', '#', 'assets/cloud.jpg', 2),
(3, 'STAKEHOLDER ENGAGEMENT', 'Strategic Communication Frameworks for Stakeholder Success', '#', 'assets/ai.jpg', 3);
