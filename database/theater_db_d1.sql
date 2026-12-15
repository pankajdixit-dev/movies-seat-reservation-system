-- Cloudflare D1 (SQLite) Schema & Seed Data
-- Movie Seat Reservation System

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS theater (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS theater_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    theater_id INTEGER NOT NULL,
    seat_group TEXT NOT NULL,
    seat_count INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS movies (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    cover_img TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL DEFAULT '',
    duration REAL NOT NULL DEFAULT 0,
    date_showing TEXT NOT NULL DEFAULT '',
    end_date TEXT NOT NULL DEFAULT '',
    trailer_yt_link TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    movie_id INTEGER NOT NULL,
    ts_id INTEGER NOT NULL,
    lastname TEXT NOT NULL,
    firstname TEXT NOT NULL,
    contact_no TEXT NOT NULL,
    qty INTEGER NOT NULL,
    date TEXT NOT NULL,
    time TEXT NOT NULL
);

INSERT OR IGNORE INTO users (id, name, username, password) VALUES
(1, 'Administrator', 'admin', 'admin123'),
(2, 'Rajesh Verma (Cinema Manager)', 'manager', 'manager123'),
(3, 'Priya Sharma (Ticketing Staff)', 'staff', 'staff123');

INSERT OR IGNORE INTO theater (id, name) VALUES
(1, 'Audi 1 - IMAX 3D Laser'),
(2, 'Audi 2 - Dolby Atmos 7.1'),
(3, 'Audi 3 - 4DX Dynamic VIP'),
(4, 'Audi 4 - Director''s Cut');

INSERT OR IGNORE INTO theater_settings (id, theater_id, seat_group, seat_count) VALUES
(1, 1, 'VIP Lounge', 25),
(2, 2, 'Box 1', 20),
(3, 2, 'Box 2', 30),
(4, 1, 'Box 1', 30),
(5, 1, 'Box 2', 30),
(6, 3, 'Motion Pods A', 24),
(7, 3, 'Motion Pods B', 24),
(8, 4, 'Royal Suites', 16);

INSERT OR IGNORE INTO movies (id, title, cover_img, description, duration, date_showing, end_date, trailer_yt_link) VALUES
(1, 'The Matrix', '1600221180_matrix.jpg', 'A computer hacker learns from mysterious rebels about the true nature of his reality.', 2.5, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=vKQi3bBA1y8'),
(4, 'The Wolf of Wall Street', '1600221240_img 2.jpg', 'Based on the true story of Jordan Belfort, from his rise to a wealthy stock-broker to his fall.', 3.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=iszwuX1AK6A'),
(5, 'Greatest Showman', '1600221900_images.jpg', 'Celebrates the birth of show business and tells of a visionary who created a spectacle.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=AXCTMGYUg9A'),
(6, 'Jaws', '1600221900_download.jpg', 'When a killer shark unleashes chaos on a beach community, heroes embark on an epic hunt.', 2.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=U1Fu_sZ744A'),
(7, 'Extractions', '1600222080_extraction-20200423134825-19294.jpg', 'Tyler Rake, a fearless mercenary, embarks on a deadly extraction in Dhaka.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=L6P3nI6VnlY'),
(8, 'Avengers End Game', '1600222200_avengersendgame-20190417122917-18221.jpg', 'The universe is in ruins. The remaining Avengers assemble once more to reverse Thanos'' actions.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=TcMBFSGVi1c'),
(9, 'White House Down', '1600237980_download (1).jpg', 'A Capitol police officer springs into action to save his daughter and protect the president.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=4AXbiCPhXTo');

INSERT OR IGNORE INTO books (id, movie_id, ts_id, lastname, firstname, contact_no, qty, date, time) VALUES
(1, 1, 4, 'Sharma', 'Rahul', '+91 98765 43210', 2, '2026-12-15', '18:30:00'),
(2, 8, 2, 'Verma', 'Pooja', '+91 98112 34567', 3, '2026-12-15', '21:00:00'),
(3, 7, 3, 'Kapoor', 'Aditya', '+91 99201 88321', 1, '2026-12-16', '15:15:00'),
(4, 4, 5, 'Patel', 'Ananya', '+91 97234 11223', 4, '2026-12-16', '19:45:00'),
(5, 5, 1, 'Singh', 'Vikram', '+91 98300 77654', 2, '2026-12-17', '12:00:00'),
(6, 6, 6, 'Gupta', 'Neha', '+91 97112 88441', 2, '2026-12-17', '17:00:00'),
(7, 9, 8, 'Malhotra', 'Rohan', '+91 98230 45678', 2, '2026-12-18', '20:15:00'),
(8, 8, 1, 'Reddy', 'Sneha', '+91 98450 12345', 3, '2026-12-18', '22:30:00');
