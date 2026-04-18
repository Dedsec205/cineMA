CREATE DATABASE IF NOT EXISTS cinema_db;
USE cinema_db;

-- Table for Movies and TV Shows
CREATE TABLE IF NOT EXISTS content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('movie', 'tvshow') NOT NULL,
    category VARCHAR(100) NOT NULL,
    release_year INT NOT NULL,
    description TEXT,
    poster_url VARCHAR(255),
    external_link VARCHAR(255),
    rating DECIMAL(3,1) NOT NULL DEFAULT 8.0,
    language VARCHAR(100) NOT NULL DEFAULT 'English'
);

-- Table for Admin Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
);

-- Insert Default Admin (Password: admin123, Role: admin)
INSERT IGNORE INTO users (username, email, password, role) VALUES 
('admin', 'admin@cinema.com', '$2y$10$Fwkv3q.GN191BTW5QYS1nOCZjZq8k3PDZZp9GYSx7ZeV.sxoHwSBa', 'admin');

-- Insert Sample Data
INSERT INTO content (title, type, category, release_year, description, poster_url, external_link, rating, language) VALUES
-- English
('Inception', 'movie', 'Action', 2010, 'A thief who steals corporate secrets through the use of dream-sharing technology.', 'inception.jpg', 'https://www.netflix.com', 8.8, 'English'),
('Interstellar', 'movie', 'Psychological', 2014, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity survival.', 'interstellar.jpg', 'https://www.primevideo.com', 8.7, 'English'),
('Breaking Bad', 'tvshow', 'Thriller', 2008, 'A high school chemistry teacher diagnosed with inoperable lung cancer turns to manufacturing and selling methamphetamine.', 'breakingbad.jpg', 'https://www.netflix.com', 9.5, 'English'),
-- Tamil
('Vikram', 'movie', 'Action', 2022, 'A special agent investigates a murder committed by a masked group of serial killers.', 'vikram.jpg', 'https://www.hotstar.com', 8.3, 'Tamil'),
('96', 'movie', 'Romance', 2018, 'Two high school sweethearts meet at a reunion after 22 years and reminisce about their past.', '96.jpg', 'https://www.youtube.com', 8.5, 'Tamil'),
('Suzhal: The Vortex', 'tvshow', 'Thriller', 2022, 'In a small town, a simple kidnapping case turns into a dark mystery.', 'suzhal.jpg', 'https://www.primevideo.com', 8.2, 'Tamil'),
-- Telugu
('RRR', 'movie', 'Action', 2022, 'A fictitious story about two legendary revolutionaries and their journey away from home.', 'rrr.jpg', 'https://www.netflix.com', 7.8, 'Telugu'),
('Baahubali: The Beginning', 'movie', 'Action', 2015, 'A child from the Mahishmati kingdom is raised by tribal people and one day learns about his royal heritage.', 'baahubali.jpg', 'https://www.hotstar.com', 8.0, 'Telugu'),
('The Family Man', 'tvshow', 'Comedy', 2019, 'A middle-class man secretly works as an intelligence officer for the T.A.S.C.', 'familyman.jpg', 'https://www.primevideo.com', 8.7, 'Hindi'),
-- Kannada
('KGF: Chapter 1', 'movie', 'Action', 2018, 'Rocky, a young man, seeks power and wealth in order to fulfill a promise to his dying mother.', 'kgf.jpg', 'https://www.primevideo.com', 8.2, 'Kannada'),
('Kantara', 'movie', 'Thriller', 2022, 'When greed paves the way for betrayal, scheming and murder, a young tribal man reluctantly dons the traditions of his ancestors to seek justice.', 'kantara.jpg', 'https://www.netflix.com', 8.3, 'Kannada'),
('Humble Politician Nograj', 'tvshow', 'Comedy', 2018, 'A narcissistic politician who wants to become the Chief Minister at any cost.', 'nograj.jpg', 'https://www.voot.com', 7.5, 'Kannada'),
-- Anime & Others
('Death Note', 'tvshow', 'Anime', 2006, 'An intelligent high school student goes on a secret crusade to eliminate criminals from the world.', 'deathnote.jpg', 'https://www.netflix.com', 8.9, 'Japanese'),
('Spirited Away', 'movie', 'Anime', 2001, 'During her family move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches, and spirits.', 'spiritedaway.jpg', 'https://www.netflix.com', 8.6, 'Japanese'),
('The Conjuring', 'movie', 'Horror', 2013, 'Paranormal investigators Ed and Lorraine Warren work to help a family terrorized by a dark presence in their farmhouse.', 'conjuring.jpg', 'https://www.primevideo.com', 7.5, 'English');
