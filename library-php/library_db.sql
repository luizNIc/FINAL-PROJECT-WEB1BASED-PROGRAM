-- ============================================
-- CSC 2202 - Library Book Borrowing System
-- Uganda Martyrs University
-- Import this file in phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reg_number VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) UNIQUE NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    due_date DATE NOT NULL,
    return_date TIMESTAMP NULL,
    status ENUM('borrowed', 'returned') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- Default admin account (password: admin123)
INSERT INTO users (reg_number, full_name, email, password, role) VALUES
('ADMIN001', 'Library Admin', 'admin@umu.ac.ug',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin');

-- Sample books
INSERT INTO books (title, author, isbn, category, total_copies, available_copies) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 'Computer Science', 3, 3),
('Clean Code', 'Robert C. Martin', '978-0132350884', 'Software Engineering', 2, 2),
('Database System Concepts', 'Abraham Silberschatz', '978-0078022159', 'Database', 4, 4),
('Computer Networks', 'Andrew Tanenbaum', '978-0132126953', 'Networking', 2, 2),
('Operating System Concepts', 'Abraham Silberschatz', '978-1118063330', 'Operating Systems', 3, 3),
('Learning PHP, MySQL & JavaScript', 'Robin Nixon', '978-1492093824', 'Web Development', 3, 3),
('Artificial Intelligence: A Modern Approach', 'Stuart Russell', '978-0136042594', 'Artificial Intelligence', 2, 2),
('The Pragmatic Programmer', 'David Thomas', '978-0135957059', 'Software Engineering', 2, 2);
