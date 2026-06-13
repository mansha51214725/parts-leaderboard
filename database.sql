CREATE DATABASE IF NOT EXISTS parts_leaderboard;
USE parts_leaderboard;

-- صارفین کی ٹیبل
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL UNIQUE,
    city VARCHAR(50) DEFAULT 'Layyah',
    specialty VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- پرزہ جات کی درخواستیں
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    part_name VARCHAR(200),
    part_number VARCHAR(100) NOT NULL,
    device_item VARCHAR(200) NOT NULL,
    device_model VARCHAR(200),
    monthly_qty INT DEFAULT 1,
    points INT DEFAULT 5,
    is_shared TINYINT DEFAULT 0,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_part_number (part_number),
    INDEX idx_device_item (device_item),
    INDEX idx_submission_date (submission_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;