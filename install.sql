DROP DATABASE IF EXISTS gestionVideo;
CREATE DATABASE IF NOT EXISTS gestionVideo;
USE gestionVideo;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE videos (
    id_video INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    filename VARCHAR(255) NOT NULL,
    thumbnail VARCHAR(255),
    status ENUM('uploaded','processing','processed','published') DEFAULT 'uploaded',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE video_processing (
    id_process INT AUTO_INCREMENT PRIMARY KEY,
    id_video INT NOT NULL,
    process_type ENUM('compression','resize','filter','watermark','cut') NOT NULL,
    status ENUM('pending','running','done','failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    finished_at TIMESTAMP NULL,
    FOREIGN KEY (id_video) REFERENCES videos(id_video)
);

CREATE TABLE comments (
    id_comment INT AUTO_INCREMENT PRIMARY KEY,
    id_video INT NOT NULL,
    id_user INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_video) REFERENCES videos(id_video),
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE tags (
    id_tag INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE video_tags (
    id_video INT NOT NULL,
    id_tag INT NOT NULL,
    PRIMARY KEY(id_video, id_tag),
    FOREIGN KEY (id_video) REFERENCES videos(id_video),
    FOREIGN KEY (id_tag) REFERENCES tags(id_tag)
);
