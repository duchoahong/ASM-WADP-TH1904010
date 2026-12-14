-- Phone book database
CREATE DATABASE IF NOT EXISTS phonebook
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE phonebook;

CREATE TABLE IF NOT EXISTS contacts_table (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  phone_number VARCHAR(20)  NOT NULL
);

-- Sample data
INSERT INTO contacts_table (name, phone_number) VALUES
  ('Vuong Ha Linh', '0901234567'),
  ('Le Dung',   '0912345678'),
  ('Nguyen Hoai Phuong',   '+44 7123 456789');
