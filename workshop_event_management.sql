CREATE DATABASE IF NOT EXISTS workshop_event_management CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE workshop_event_management;

-- Safe to import repeatedly: never drops, truncates, or alters existing tables.
-- CREATE TABLE IF NOT EXISTS leaves existing tables and their records untouched.

CREATE TABLE IF NOT EXISTS organizers (
  organizer_id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (organizer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS participants (
  participant_id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (participant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS venues (
  venue_id INT(11) NOT NULL AUTO_INCREMENT,
  venue_name VARCHAR(100) NOT NULL,
  location VARCHAR(150) DEFAULT NULL,
  capacity INT(11) DEFAULT NULL,
  PRIMARY KEY (venue_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS events (
  event_id INT(11) NOT NULL AUTO_INCREMENT,
  event_name VARCHAR(150) NOT NULL,
  event_type VARCHAR(50) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  event_date DATE DEFAULT NULL,
  fee DECIMAL(10,2) DEFAULT 0.00,
  capacity INT(11) DEFAULT NULL,
  organizer_id INT(11) DEFAULT NULL,
  venue_id INT(11) DEFAULT NULL,
  PRIMARY KEY (event_id), KEY organizer_id (organizer_id), KEY venue_id (venue_id),
  CONSTRAINT events_ibfk_1 FOREIGN KEY (organizer_id) REFERENCES organizers (organizer_id),
  CONSTRAINT events_ibfk_2 FOREIGN KEY (venue_id) REFERENCES venues (venue_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS registrations (
  registration_id INT(11) NOT NULL AUTO_INCREMENT,
  participant_id INT(11) NOT NULL,
  event_id INT(11) NOT NULL,
  registration_date DATE DEFAULT NULL,
  status VARCHAR(30) DEFAULT NULL,
  PRIMARY KEY (registration_id), UNIQUE KEY participant_id (participant_id,event_id), KEY event_id (event_id),
  CONSTRAINT registrations_ibfk_1 FOREIGN KEY (participant_id) REFERENCES participants (participant_id),
  CONSTRAINT registrations_ibfk_2 FOREIGN KEY (event_id) REFERENCES events (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS attendance (
  attendance_id INT(11) NOT NULL AUTO_INCREMENT,
  registration_id INT(11) NOT NULL,
  attendance_status VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (attendance_id), UNIQUE KEY registration_id (registration_id),
  CONSTRAINT attendance_ibfk_1 FOREIGN KEY (registration_id) REFERENCES registrations (registration_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payments (
  payment_id INT(11) NOT NULL AUTO_INCREMENT,
  registration_id INT(11) NOT NULL,
  amount DECIMAL(10,2) DEFAULT NULL,
  payment_method VARCHAR(50) DEFAULT NULL,
  payment_status VARCHAR(30) DEFAULT NULL,
  payment_date DATE DEFAULT NULL,
  PRIMARY KEY (payment_id), UNIQUE KEY registration_id (registration_id),
  CONSTRAINT payments_ibfk_1 FOREIGN KEY (registration_id) REFERENCES registrations (registration_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS feedback (
  feedback_id INT(11) NOT NULL AUTO_INCREMENT,
  registration_id INT(11) NOT NULL,
  rating INT(11) DEFAULT NULL,
  comments TEXT DEFAULT NULL,
  PRIMARY KEY (feedback_id), UNIQUE KEY registration_id (registration_id),
  CONSTRAINT feedback_ibfk_1 FOREIGN KEY (registration_id) REFERENCES registrations (registration_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Starter data for an empty database only. INSERT IGNORE makes re-imports safe.
INSERT IGNORE INTO organizers (organizer_id,name,email,phone) VALUES
(1,'Ahad Noor','ahad@gmail.com','03001234567'),(2,'Ali Ahmed','ali@gmail.com','03123456789');
INSERT IGNORE INTO participants (participant_id,name,email,phone) VALUES
(1,'Hamza Khan','hamza@gmail.com','03001112222'),(2,'Ayesha Malik','ayesha@gmail.com','03002223333'),(3,'Usman Ali','usman@gmail.com','03003334444'),(4,'Sara Ahmed','sara@gmail.com','03004445555');
INSERT IGNORE INTO venues (venue_id,venue_name,location,capacity) VALUES
(1,'Conference Hall','Multan',200),(2,'Creative Studio','Multan',50);
INSERT IGNORE INTO events (event_id,event_name,event_type,description,event_date,fee,capacity,organizer_id,venue_id) VALUES
(1,'Pottery Workshop','Workshop','A creative pottery workshop','2026-12-10',500.00,30,1,2),
(2,'Photography Seminar','Seminar','Learn basic photography skills','2026-12-15',0.00,100,2,1),
(3,'Painting Workshop','Workshop','Learn painting techniques','2026-12-20',800.00,25,1,2);
INSERT IGNORE INTO registrations (registration_id,participant_id,event_id,registration_date,status) VALUES
(1,1,1,'2026-12-02','Confirmed'),(2,2,1,'2026-12-02','Confirmed'),(3,3,2,'2026-12-02','Confirmed'),(4,4,2,'2026-12-02','Confirmed'),(5,1,3,'2026-12-02','Confirmed');
INSERT IGNORE INTO attendance (attendance_id,registration_id,attendance_status) VALUES
(1,1,'Present'),(2,2,'Present'),(3,3,'Absent'),(4,4,'Present');
-- Payment seeds match each event fee; payment methods are populated.
INSERT IGNORE INTO payments (payment_id,registration_id,amount,payment_method,payment_status,payment_date) VALUES
(1,1,500.00,'Cash','Paid','2026-12-02'),(2,2,500.00,'Card','Paid','2026-12-02'),(3,3,0.00,'Online','Paid','2026-12-02'),(4,4,0.00,'Online','Paid','2026-12-02');
INSERT IGNORE INTO feedback (feedback_id,registration_id,rating,comments) VALUES
(1,1,5,'Excellent workshop'),(2,2,4,'Very good experience'),(3,3,3,'Average experience'),(4,4,5,'Amazing event');
