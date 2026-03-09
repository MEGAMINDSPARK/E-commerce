CREATE DATABASE IF NOT EXISTS sahayak_ngo_db;
USE sahayak_ngo_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','donor','volunteer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    designation VARCHAR(100) DEFAULT 'System Administrator',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    skills VARCHAR(255),
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    goal_amount DECIMAL(12,2) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    campaign_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    image_url VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('assigned','in_progress','completed') DEFAULT 'assigned',
    FOREIGN KEY (volunteer_id) REFERENCES volunteers(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE event_reactions (
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    reaction ENUM('like','love','support') NOT NULL,
    reacted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name,email,password,role) VALUES
('Rahul Kumar Rao','rahulkumarraoy399@gmail.com','$2y$12$iYRfoeR4IManamVwxnPyLunfofsGU5gKS9ENAT6duF.NpbcKeNRv2','admin'),
('Demo Donor','donor@example.com','$2y$12$2WfbzxV9qgGTy70J9Hr/su0m/8HFr2bytaupjSHdEbMQ/TgCW6wM.','donor'),
('Demo Volunteer','volunteer@example.com','$2y$12$2WfbzxV9qgGTy70J9Hr/su0m/8HFr2bytaupjSHdEbMQ/TgCW6wM.','volunteer');

INSERT INTO admins (user_id,designation) VALUES (1,'Super Admin');
INSERT INTO donors (user_id,phone,address) VALUES (2,'9999999999','Delhi');
INSERT INTO volunteers (user_id,skills,status) VALUES (3,'Event support','approved');

INSERT INTO campaigns (title,description,goal_amount,status,image_url) VALUES
('Food for Families','Provide monthly ration kits to underprivileged families.',500000,'active','https://picsum.photos/seed/food/800/500'),
('School Readiness','Books and uniforms for government school children.',300000,'active','https://picsum.photos/seed/school/800/500');

INSERT INTO donations (donor_id,campaign_id,amount) VALUES (1,1,1500.00),(1,2,2000.00);
INSERT INTO events (title,description,event_date,location,image_url,created_by) VALUES
('Health Camp','Free health camp with doctors and medicine support.','2026-02-15','Lucknow','https://picsum.photos/seed/event-health/800/500',1),
('Tree Plantation','Community tree plantation drive for a greener city.','2026-03-22','Noida','https://picsum.photos/seed/event-tree/800/500',1);

INSERT INTO tasks (volunteer_id,title,description,due_date,status) VALUES
(1,'Coordinate Registration','Assist attendees at entry desk.','2026-02-14','assigned');
