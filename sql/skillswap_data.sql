INSERT INTO Users (user_id, full_name, email, pass, u_role, date_created) VALUES
(1, 'Ahmad Rahman', 'ahmad.rahman@example.com', 'ahmmad425', 'member', '2026-05-01'),
(2, 'Nur Aisyah', 'nur.aisyah@example.com', 'babyshark', 'member', '2026-05-02'),
(3, 'Daniel Tan', 'daniel.tan@example.com', 'neverlie', 'member', '2026-05-03'),
(4, 'Siti Aminah', 'siti.aminah@example.com', 'siti4221', 'member', '2026-05-04'),
(5, 'Muhammad Haziq', 'haziq.muhammad@example.com', 'haziqisdead', 'member', '2026-05-05'),
(6, 'Priya Nair', 'priya.nair@example.com', 'nevergiveup', 'member', '2026-05-06'),
(7, 'Farhan Ismail', 'farhan.ismail@example.com', 'ismail123', 'member', '2026-05-07'),
(8, 'Mei Ling', 'mei.ling@example.com', 'mei1940', 'member', '2026-05-08'),
(9, 'Aiman Hakim', 'aiman.hakim@example.com', 'hakim@555', 'member', '2026-05-09'),
(10, 'Sofia Abdullah', 'sofia.abdullah@example.com', 'sofia123', 'member', '2026-05-10');

INSERT INTO Members (member_id, user_id, date_joined) VALUES
(1,1,'2026-05-01'), (2,2,'2026-05-02'), (3,3,'2026-05-03'), (4,4,'2026-05-04'), (5,5,'2026-05-05'),
(6,6,'2026-05-06'), (7,7,'2026-05-07'), (8,8,'2026-05-08'), (9,9,'2026-05-09'), (10,10,'2026-05-10');

INSERT INTO Category (category_id, category_name) VALUES
(1,'Programming'), (2,'Languages'), (3,'Graphic Design'), (4,'Academic Tutoring'), (5,'Web Development'),
(6,'Database Management'), (7,'Video Editing'), (8,'Digital Marketing'), (9,'Mathematics'), (10,'Data Analysis');

INSERT INTO Skills (skill_id, member_id, skill_name, skill_desc, category_id, skills_avail, date_skill_created) VALUES
(1,1,'Python Basics','Introductory Python syntax and problem solving',1,'Available','2026-05-11'),
(2,2,'English Conversation','Practice everyday English speaking',2,'Available','2026-05-11'),
(3,3,'Logo Design','Create simple logos using design software',3,'Busy','2026-05-12'),
(4,4,'Physics Tutoring','Help with introductory physics concepts',4,'Available','2026-05-12'),
(5,5,'HTML and CSS','Build and style basic web pages',5,'Available','2026-05-13'),
(6,6,'SQL Fundamentals','Learn SELECT queries and basic joins',6,'Available','2026-05-13'),
(7,7,'Video Editing','Edit short videos and add transitions',7,'Busy','2026-05-14'),
(8,8,'Social Media Marketing','Plan content for social media pages',8,'Available','2026-05-14'),
(9,9,'Algebra Help','Practice basic algebra and equations',9,'Available','2026-05-15'),
(10,1,'Data Analysis with Python','Explore datasets and summarize results',10,'Available','2026-05-15');

INSERT INTO Developers VALUES 
(1, "Khairunnuha", "", "Fullstack Developer", "nuha.jpg"),
(2, "Nur Farah", "Syamimi", "Database Developer", "farah.png"),
(3, "Muhammad", "Fahmi", "Database Designer", "fahmi.png"),
(4, "Sajid", "Masrur", "SQL Developer", "sajid.png");