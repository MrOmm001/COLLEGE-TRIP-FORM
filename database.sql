-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS trip DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE trip;

-- Users table for authentication and user management
CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `email` varchar(100) NOT NULL UNIQUE,
    `password` varchar(255) NOT NULL,
    `role` enum('user','admin') NOT NULL DEFAULT 'user',
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    `last_login` datetime DEFAULT NULL,
    `status` enum('active','inactive') DEFAULT 'active',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trip registration form submissions
CREATE TABLE IF NOT EXISTS `trip` (
    `sno` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `age` int(3) NOT NULL,
    `gender` varchar(10) NOT NULL,
    `email` varchar(100) NOT NULL,
    `phone` varchar(15) NOT NULL,
    `other` text DEFAULT NULL,
    `dt` datetime DEFAULT CURRENT_TIMESTAMP,
    `status` enum('pending','approved','rejected') DEFAULT 'pending',
    PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Login attempts tracking for security
CREATE TABLE IF NOT EXISTS `login_logs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) DEFAULT NULL,
    `email` varchar(100) NOT NULL,
    `status` enum('success','failed') NOT NULL,
    `ip_address` varchar(45) NOT NULL,
    `user_agent` text DEFAULT NULL,
    `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create default admin account
-- Password is 'admin123' (hashed)
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@college.com', '$2y$10$HVMgqGcWkjk9jK1KH7PQV.F2w8oP0fkM2N3o4DKV.fGdYZY6e2Kzi', 'admin');

-- Create some sample users (password is 'password123' for all)
INSERT INTO `users` (`username`, `email`, `password`, `role`) VALUES
('Test User', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Optional: Add some sample trip submissions
INSERT INTO `trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `status`) VALUES
('John Doe', 20, 'Male', 'john@example.com', '1234567890', 'Sample submission', 'pending'),
('Jane Smith', 22, 'Female', 'jane@example.com', '9876543210', 'Another sample', 'approved');

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_trip_email ON trip(email);
CREATE INDEX idx_trip_status ON trip(status);
CREATE INDEX idx_login_logs_created_at ON login_logs(created_at);