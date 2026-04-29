-- Demo users (password for all: 123456)
INSERT INTO users (full_name, email, password, role, phone, zone, area, address) VALUES
('Admin User', 'admin@eco.com', '$2y$10$jlC1C5N76MZd5YNIk4AxOeJX8LN9zU0819kO7AoMqged55ZYZNnXa', 'ADMIN', '01700000000', NULL, NULL, NULL),

('Rahim Resident', 'rahim@eco.com', '$2y$10$jlC1C5N76MZd5YNIk4AxOeJX8LN9zU0819kO7AoMqged55ZYZNnXa', 'RESIDENT', '01811111111', 'Zone-A', 'Mirpur', 'Road 5, House 10'),

('Karim Collector', 'karim@eco.com', '$2y$10$jlC1C5N76MZd5YNIk4AxOeJX8LN9zU0819kO7AoMqged55ZYZNnXa', 'COLLECTOR', '01922222222', 'Zone-A', NULL, NULL),

('Center Manager', 'center@eco.com', '$2y$10$jlC1C5N76MZd5YNIk4AxOeJX8LN9zU0819kO7AoMqged55ZYZNnXa', 'CENTER_CONTROLLER', '01633333333', 'Zone-A', NULL, NULL);
