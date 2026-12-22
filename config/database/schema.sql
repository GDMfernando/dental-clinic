CREATE DATABASE IF NOT EXISTS dental_clinic
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE dental_clinic;

-- 1. Staff and admin login accounts
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email         VARCHAR(255) NOT NULL UNIQUE,
  role          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  must_change_password TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- 2. Patients (guests, no login)
CREATE TABLE patients (
  patient_id INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(10),
  full_name  VARCHAR(100) NOT NULL,
  phone      VARCHAR(10)  NOT NULL,
  email      VARCHAR(255) NOT NULL,
  nic        VARCHAR(12) NULL
) ENGINE=InnoDB;

-- 3. Dentists
CREATE TABLE dentists (
  dentist_id     INT AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  contact_number VARCHAR(15),
  email          VARCHAR(255)
) ENGINE=InnoDB;

ALTER TABLE dentists ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;

-- 4. Dentist availability and time slots
CREATE TABLE dentist_availability (
  availability_id INT AUTO_INCREMENT PRIMARY KEY,
  dentist_id      INT NOT NULL,
  `date`          DATE NOT NULL,
  start_time      TIME NOT NULL,
  end_time        TIME NOT NULL,
  slot_duration   INT  NOT NULL DEFAULT 15,
  status          ENUM('available','not_available') NOT NULL DEFAULT 'available',
  session         ENUM('morning','evening') NOT NULL,
  attendance_status ENUM('not_arrived','arrived','delayed','not_available')
                    NOT NULL DEFAULT 'not_arrived',
  CONSTRAINT fk_avail_dentist FOREIGN KEY (dentist_id)
    REFERENCES dentists(dentist_id) ON DELETE CASCADE,
  CONSTRAINT uq_avail UNIQUE (dentist_id, `date`, session)
) ENGINE=InnoDB;



-- 5. Appointments
CREATE TABLE appointments (
  appointment_id    INT AUTO_INCREMENT PRIMARY KEY,
  booking_reference VARCHAR(20) NOT NULL UNIQUE,
  booking_token     CHAR(64) NULL UNIQUE,
  patient_id        INT NOT NULL,
  dentist_id        INT NOT NULL,
  appointment_date  DATE NOT NULL,
  time_slot         TIME NOT NULL,
status ENUM('pending_verification','booked','checked_in','in_consultation','completed','cancelled','no_show') NOT NULL DEFAULT 'booked',
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  booked_by         INT NULL,
  CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id)
    REFERENCES patients(patient_id),
  CONSTRAINT fk_appt_dentist FOREIGN KEY (dentist_id)
    REFERENCES dentists(dentist_id),
  CONSTRAINT fk_appt_user FOREIGN KEY (booked_by)
    REFERENCES users(user_id) ON DELETE SET NULL,
  active_slot VARCHAR(40) GENERATED ALWAYS AS (
  IF(status = 'cancelled', NULL, CONCAT(dentist_id, '|', appointment_date, '|', time_slot))
) STORED,
CONSTRAINT uq_active_slot UNIQUE (active_slot)
) ENGINE=InnoDB;

-- 6. Queue records
CREATE TABLE queue_records (
  queue_id       INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL UNIQUE,
  queue_number   INT NOT NULL,
  check_in_time  DATETIME NOT NULL,
  notified_at DATETIME NULL,
  status         ENUM('waiting','called','in_consultation','completed')
                 NOT NULL DEFAULT 'waiting',
  CONSTRAINT fk_queue_appt FOREIGN KEY (appointment_id)
    REFERENCES appointments(appointment_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE otp_codes (
  otp_id         INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL,
  purpose        ENUM('booking','cancel') NOT NULL,
  code_hash      VARCHAR(255) NOT NULL,
  expires_at     DATETIME NOT NULL,
  attempts       TINYINT NOT NULL DEFAULT 0,
  used_at        DATETIME NULL,
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_otp_appt FOREIGN KEY (appointment_id)
    REFERENCES appointments(appointment_id) ON DELETE CASCADE
) ENGINE=InnoDB;