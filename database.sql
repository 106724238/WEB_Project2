CREATE DATABASE IF NOT EXISTS edtech
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE edtech;

CREATE TABLE IF NOT EXISTS members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    student_id VARCHAR(40) NOT NULL,
    contribution TEXT NOT NULL,
    quote_vi VARCHAR(500) NOT NULL,
    quote_en VARCHAR(500) NOT NULL
);

INSERT INTO members (name, student_id, contribution, quote_vi, quote_en) VALUES
('Vũ Nhật Minh', '106234601 (SWH03537)', 'Jira, Home page, shared CSS, jobs.php.', 'Chuyen gi den roi se den', 'What will be will be'),
('Nguyễn Duy Bảo Minh', '106722083 (SWH03603)', 'Home page, shared CSS, index.php.', 'Tien la tat ca', 'Money is everything'),
('Lê Sỹ An', '105545344 (SWH02434)', 'Home page, shared CSS, apply.php.', 'La con gai that tuyet', 'Happy to be a woman'),
('Phùng Vương Nguyệt Linh', '106724238 (SWH03940)', 'Home page, shared CSS, about.php.', 'Moi nguoi deu bat dau tu dau do', 'Everyone starts somewhere');
