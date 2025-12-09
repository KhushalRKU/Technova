-- Fix admin passwords with correct bcrypt hashes
-- Admin: username 'admin', password 'admin123'
-- Bcrypt hash: $2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm

UPDATE admins SET password='$2y$10$mREeJFMXKvQGBQeFfqOGkeLfXYP3qVaYcb./WqDmKGvRrZhXL8aAm' WHERE username='admin';

-- Editor: username 'editor', password 'editor123'
-- Bcrypt hash: $2y$10$k8xdBLRZd7FlKsBqL/C5.OhGfV3sxvX/H6Y5v5nHWoJi1e5nI.Zdi

UPDATE admins SET password='$2y$10$k8xdBLRZd7FlKsBqL/C5.OhGfV3sxvX/H6Y5v5nHWoJi1e5nI.Zdi' WHERE username='editor';

-- Verify the updates
SELECT id, name, email, username, role_id, LENGTH(password) as pass_len FROM admins ORDER BY id;
