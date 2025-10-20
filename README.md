CREATE DATABASE closemate;

```sql
CREATE TABLE signup (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  age INT NOT NULL,
  bio VARCHAR(255) NOT NULL
);

CREATE TABLE clothes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  color VARCHAR(30) NOT NULL,
  photo VARCHAR(255),
  is_favorite TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES signup(id) ON DELETE CASCADE
);

-- Data dummy untuk tabel clothes --
INSERT INTO clothes (user_id, name, category, color, photo) VALUES
(1, 'Blazer Putih', 'Atasan', 'Putih', NULL),
(1, 'Celana Kulot', 'Bawahan', 'Cream', NULL),
(1, 'Dress Floral', 'Dress', 'Pink', NULL),
(2, 'Kemeja Biru', 'Atasan', 'Biru', NULL),
(2, 'Rok Plisket', 'Bawahan', 'Putih', NULL),
(3, 'Jaket Jeans', 'Luar', 'Biru', NULL),
(3, 'Celana Hitam', 'Bawahan', 'Hitam', NULL);

UPDATE clothes SET is_favorite = 1 WHERE id IN (1,3,5);
