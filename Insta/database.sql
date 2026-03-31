CREATE DATABASE insta_pro;
USE insta_pro;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 email VARCHAR(100),
 password VARCHAR(255),
 profile_img VARCHAR(255) DEFAULT 'default.png',
 bio TEXT
);

CREATE TABLE posts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 image VARCHAR(255),
 caption TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE stories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 media VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reels (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 video VARCHAR(255),
 caption TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE follows (
 id INT AUTO_INCREMENT PRIMARY KEY,
 follower_id INT,
 following_id INT
);

CREATE TABLE likes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 post_id INT
);

CREATE TABLE comments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 post_id INT,
 comment TEXT
);

CREATE TABLE messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 sender_id INT,
 receiver_id INT,
 message TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 message TEXT,
 is_read INT DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);