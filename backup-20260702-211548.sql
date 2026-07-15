-- Structural backup. Use mysqldump for full data backup in production.
CREATE DATABASE IF NOT EXISTS mini_computer_center CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_computer_center;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  reset_token VARCHAR(100) NULL,
  reset_expires DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  father_name VARCHAR(150) NULL,
  mobile VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  address TEXT NULL,
  photo_path VARCHAR(255) NULL,
  id_proof_path VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_customer_search (customer_code, name, mobile)
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE,
  default_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE work_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  work_code VARCHAR(30) NOT NULL UNIQUE,
  customer_id INT NOT NULL,
  service_id INT NULL,
  work_type VARCHAR(150) NOT NULL,
  description TEXT NULL,
  work_date DATE NOT NULL,
  status ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  amount_charged DECIMAL(10,2) NOT NULL DEFAULT 0,
  payment_status ENUM('Unpaid','Partial','Paid') NOT NULL DEFAULT 'Unpaid',
  delivery_date DATE NULL,
  remarks TEXT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL,
  INDEX idx_work_search (work_code, work_type, work_date, status)
);

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  work_id INT NULL,
  title VARCHAR(180) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_type VARCHAR(20) NOT NULL,
  file_size INT NOT NULL,
  version_no INT NOT NULL DEFAULT 1,
  replaced_document_id INT NULL,
  uploaded_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (work_id) REFERENCES work_records(id) ON DELETE SET NULL,
  FOREIGN KEY (uploaded_by) REFERENCES admins(id) ON DELETE SET NULL
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  work_id INT NOT NULL,
  customer_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_mode VARCHAR(50) NOT NULL DEFAULT 'Cash',
  payment_date DATE NOT NULL,
  remarks VARCHAR(255) NULL,
  received_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (work_id) REFERENCES work_records(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (received_by) REFERENCES admins(id) ON DELETE SET NULL
);

CREATE TABLE expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  expense_date DATE NOT NULL,
  category VARCHAR(100) NULL,
  remarks VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(80) NOT NULL,
  message VARCHAR(255) NOT NULL,
  related_id INT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE backups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  file_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
);

INSERT INTO services (name, default_charge) VALUES
('Online Form Fill-up', 100), ('Scholarship Forms', 120), ('Job Application Forms', 150),
('College Admission Forms', 200), ('School Admission Forms', 150), ('Government Service Applications', 150),
('PAN Card Services', 200), ('Aadhaar Related Services', 100), ('Voter Card Services', 100),
('Passport Services', 300), ('CSC Services', 100), ('Railway Ticket Booking', 80),
('Flight Ticket Booking', 200), ('Bus Ticket Booking', 50), ('Exam Registration', 150),
('Resume/CV Creation', 250), ('Lamination', 30), ('Printing', 10), ('Photocopy', 3),
('Scanning', 20), ('DTP Work', 200), ('Typing Work', 50), ('Internet Services', 30),
('Other Custom Services', 0);
