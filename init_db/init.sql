CREATE DATABASE IF NOT EXISTS todos DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todos;

CREATE TABLE IF NOT EXISTS task (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  completed TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- seed one task
INSERT INTO task (title, description, completed) VALUES ('Sample task', 'This is a seeded sample task', 0);
