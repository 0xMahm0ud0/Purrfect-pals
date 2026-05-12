-- ============================================================
-- Purrfect Pals — database schema
-- Works with both Linux/MariaDB and Windows/XAMPP-MySQL.
-- Import with:  mysql -u root -p < sql/database.sql
-- ============================================================

DROP DATABASE IF EXISTS purrfect_pals;
CREATE DATABASE purrfect_pals CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE purrfect_pals;

-- ----------------------------------------------------
-- Users
-- ----------------------------------------------------
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  UNIQUE NOT NULL,
    email       VARCHAR(100) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------
-- Cats listed for adoption
-- ----------------------------------------------------
CREATE TABLE cats (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(50)  NOT NULL,
    age          VARCHAR(20)  NOT NULL,
    gender       VARCHAR(10)  DEFAULT 'Unknown',
    description  TEXT         NOT NULL,
    image        VARCHAR(255) DEFAULT 'cat1.jpg',
    status       ENUM('available','adopted') DEFAULT 'available',
    posted_by    INT DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ----------------------------------------------------
-- Adoption applications
-- Mirrors the full adoption form (other pets, children,
-- home ownership, etc.) so each application is reviewable.
-- ----------------------------------------------------
CREATE TABLE adoptions (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT NOT NULL,
    cat_id            INT NOT NULL,
    fullname          VARCHAR(100) NOT NULL,
    email             VARCHAR(100) NOT NULL,
    phone             VARCHAR(20)  NOT NULL,
    address           TEXT         NOT NULL,
    other_pets        VARCHAR(10),
    pet_details       TEXT,
    has_children      VARCHAR(10),
    children_ages     VARCHAR(100),
    home_type         VARCHAR(10),
    landlord_info     TEXT,
    reason            TEXT         NOT NULL,
    application_date  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (cat_id)  REFERENCES cats(id)  ON DELETE CASCADE
);

-- ----------------------------------------------------
-- Sample cats (reuse the 6 available images)
-- ----------------------------------------------------
INSERT INTO cats (name, age, gender, description, image) VALUES
('Whiskers', '2 years',  'Male',   'Playful and friendly tabby who loves to cuddle. Great with kids and other cats. Neutered and vaccinated.',  'cat1.jpg'),
('Luna',     '1 year',   'Female', 'Beautiful black cat with stunning green eyes. Spayed, litter trained, and very affectionate.',              'cat2.jpg'),
('Oliver',   '3 years',  'Male',   'Calm orange cat who loves sunbeams. Perfect for a quiet home. Neutered.',                                  'cat3.jpg'),
('Bella',    '6 months', 'Female', 'Energetic kitten who loves to play. Spayed and vaccinated. Great for an active home.',                     'cat4.jpg'),
('Simba',    '4 years',  'Male',   'Majestic Maine Coon mix. Very loyal and protective. Neutered.',                                             'cat5.jpg'),
('Chloe',    '2 years',  'Female', 'Sweet calico who loves attention and gentle brushing. Spayed.',                                            'cat6.jpg');
