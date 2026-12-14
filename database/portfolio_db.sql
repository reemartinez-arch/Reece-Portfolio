DROP DATABASE IF EXISTS portfolio_db;
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;
SET NAMES utf8mb4;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE personal_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100),
    title VARCHAR(150),
    bio TEXT,
    email VARCHAR(100),
    github_link VARCHAR(255),
    facebook_link VARCHAR(255) DEFAULT 'https://facebook.com',
    instagram_link VARCHAR(255) DEFAULT 'https://instagram.com',
    profile_image VARCHAR(255),
    resume_file VARCHAR(255)
);

CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_title VARCHAR(120),
    icon_name VARCHAR(50),
    description TEXT
);

CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    skill_name VARCHAR(100),
    category VARCHAR(50),
    proficiency INT NOT NULL
);

CREATE TABLE experience (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_or_degree VARCHAR(150),
    company_or_school VARCHAR(150),
    date_range VARCHAR(50),
    description TEXT
);

CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_title VARCHAR(150),
    tech_stack VARCHAR(150),
    description TEXT,
    project_link VARCHAR(255),
    image_url VARCHAR(255)
);

CREATE TABLE certifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cert_title VARCHAR(150),
    issuer VARCHAR(150),
    date_issued VARCHAR(50),
    credential_url VARCHAR(255)
);

CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) VALUES
('admin', '$2y$10$LneamzMcxV9W5qsJIS2c1OwBJqP3T7vupBk.b/wz7wxkga33weyVm');

INSERT INTO personal_info
(full_name, title, bio, email, github_link, facebook_link, instagram_link, profile_image, resume_file) VALUES
('Reece Henri A. Martinez',
 '3rd Year BSIT Student | Full-Stack Web Developer',
 'I am a third-year BSIT student in the Philippines who enjoys turning everyday problems into useful, well-crafted web applications. I work across responsive interfaces, PHP backends, and MySQL databases, and I value clear communication, accessible design, and code that is easy to maintain. Through coursework, capstone preparation, and personal projects, I am steadily building practical full-stack skills and looking forward to learning with a collaborative development team.',
 'reece.martinez@student.edu.ph',
 'https://github.com',
 'https://facebook.com',
 'https://instagram.com',
 'profile.svg',
 '');

INSERT INTO services (service_title, icon_name, description) VALUES
('Custom Web System Development', 'code', 'Student and small-organization web systems built with PHP and MySQL, including authentication, CRUD workflows, dashboards, and clear documentation.'),
('Responsive Frontend & UI/UX Design', 'spark', 'Mobile-first interfaces using HTML, CSS, JavaScript, and Bootstrap, with accessible layouts, consistent components, and user-friendly flows.'),
('Database Design & API Integration', 'database', 'Well-structured relational schemas, prepared-query data access, validation, and practical integrations between web applications and APIs.'),
('Website Deployment & Maintenance', 'spark', 'Basic deployment assistance, content updates, backups, compatibility checks, and troubleshooting for student and small-business websites.');

INSERT INTO skills (skill_name, category, proficiency) VALUES
('HTML5', 'Frontend', 95),
('CSS3 & Responsive Layout', 'Frontend', 93),
('JavaScript', 'Frontend', 84),
('Bootstrap & Tailwind CSS', 'Frontend', 82),
('PHP', 'Backend', 88),
('REST API Integration', 'Backend', 78),
('MySQL & Relational Databases', 'Database', 86),
('Git & GitHub', 'Tools', 84),
('Figma & Interface Prototyping', 'Tools', 80),
('XAMPP & Local Development', 'Tools', 79);

INSERT INTO experience (role_or_degree, company_or_school, date_range, description) VALUES
('BS Information Technology - 3rd Year Student', 'Camarines Sur Polytechnic Colleges, Nabua, Camarines Sur', '2023 - Present', 'Studying programming, systems analysis, database management, networking, and user-centered design. Applying classroom concepts through team assignments and progressively larger web application projects.'),
('Work Immersion', 'USANT', '2024', '');

INSERT INTO projects (project_title, tech_stack, description, project_link, image_url)
SELECT activity.project_title, activity.tech_stack, activity.description, activity.project_link, activity.image_url
FROM (
    SELECT 'PHP Strings & Numbers' AS project_title, 'PHP' AS tech_stack, 'Six exercises covering string operations, number types, infinity and NaN, math functions, and random values.' AS description, 'Activities/php-strings-and-numbers/' AS project_link, 'project2.svg' AS image_url
    UNION ALL SELECT 'PHP Arrays', 'PHP · HTML', 'Two exercises demonstrating indexed and associative arrays, foreach iteration, and counting array values.', 'Activities/php-arrays/', 'project3.svg'
    UNION ALL SELECT 'PHP Conditionals & Switch', 'PHP', 'Four exercises using if/else conditions, score ranges, switch statements, and arithmetic operations.', 'Activities/php-conditionals-switch/', 'project1.svg'
    UNION ALL SELECT 'Personal Profile Website', 'HTML5 · CSS3 · JavaScript · PHP', 'A multi-page personal website built with HTML and CSS, with a PHP-powered About page and JavaScript interactions.', 'Activities/personal-profile-website/', 'project2.svg'
    UNION ALL SELECT 'PHP Dates, Files & Includes', 'PHP · HTML', 'Exercises for date and time formatting, reading and writing text files, and including reusable page content.', 'Activities/php-date-time-files-includes/', 'project3.svg'
    UNION ALL SELECT 'PHP Uploads, Cookies, Sessions & JavaScript', 'PHP · HTML · JavaScript', 'Browser exercises for PHP file-upload forms, cookies, sessions, and JavaScript alert, prompt, and confirm dialogs.', 'Activities/php-upload-cookies-sessions-javascript/', 'project1.svg'
    UNION ALL SELECT 'PHP Forms', 'PHP · HTML', 'Six exercises covering POST and GET submissions, registration fields, feedback, checkboxes, and input validation.', 'Activities/php-forms/', 'project2.svg'
) AS activity
WHERE NOT EXISTS (
    SELECT 1 FROM projects existing WHERE existing.project_title = activity.project_title
);

INSERT INTO certifications (cert_title, issuer, date_issued, credential_url) VALUES
('Responsive Web Design', 'freeCodeCamp', '2024', 'https://www.freecodecamp.org/'),
('SQL & Relational Database Foundations', 'Oracle Academy', '2024', 'https://academy.oracle.com/'),
('PHP & Web Security Fundamentals', 'Online Coursework · Practical Study', '2025', 'https://www.php.net/manual/en/security.php'),
('Git & GitHub Version Control', 'Great Learning Academy', '2025', 'https://www.mygreatlearning.com/');
