INSERT INTO Users VALUES
(1, 'Ahmad Rahman', 'ahmad.rahman@example.com', '$2y$10$1TpiKetZoeK67m3Rcep9UeoJlC6x0Wqnj8SI.7wYXr6b6XnZYqOdm', 'member', '2026-05-01'),
(2, 'Nur Aisyah', 'nur.aisyah@example.com', '$2y$10$/YhD..Bzehjub0Jebxy0geFkyuqht/poBTxfXMxWOdlQefNDz.WdC', 'member', '2026-05-02'),
(3, 'Daniel Tan', 'daniel.tan@example.com', '$2y$10$Fr4tbhEik9s8U9fpEmGVxukDSYyk6te8LjK5Alxnn2cq0Tf2zQLlO', 'member', '2026-05-03'),
(4, 'Siti Aminah', 'siti.aminah@example.com', '$2y$10$NfAsTsIc135s0q5Yv95Pz.k/Krv4fw7eAy3e3fL8yXJFCUWhfHAtu', 'member', '2026-05-04'),
(5, 'Muhammad Haziq', 'haziq.muhammad@example.com', '$2y$10$SnyPdFwdiTuw34sEv0C4AOIeNJFYubHs/epu49JaZ5d0tXiJM5VRm', 'member', '2026-05-05'),
(6, 'Priya Nair', 'priya.nair@example.com', '$2y$10$qu2up6E7419WrEWnLI5XleNQ52UfC0XE3M0Z5Igh.ohI5yyniXs12', 'member', '2026-05-06'),
(7, 'Farhan Ismail', 'farhan.ismail@example.com', '$2y$10$1VTePwfRywNhhTI1WsbD7ucnTIhiq4mc31xqNHewPG0elCDrxoTYe', 'member', '2026-05-07'),
(8, 'Mei Ling', 'mei.ling@example.com', '$2y$10$iRhxl49Fa.uuUs/BcP.r5.gzpeElLf58iPMGgUGsJpwKUwDPCTKqy', 'member', '2026-05-08'),
(9, 'Aiman Hakim', 'aiman.hakim@example.com', '$2y$10$BpZ7dgk7LMxBi2GxO11S1eUarjhog97Fy5S3KVkTBVBWPEfERcKpC', 'member', '2026-05-09'),
(10, 'Sofia Abdullah', 'sofia.abdullah@example.com', '$2y$10$d93a.u4Ws9SaLg0xtdxYQ.FuEDtVttFwP6GO1TWSeX8/zKKsBjFZm', 'member', '2026-05-10'),
(11, 'Jamelah Zainal', 'jamelza@gmail.com', '$2y$10$2vx5VqEDFjbL2H94mfVv1uRzQQxsimIWDU3v68Qr7F8CjtDMk1e2K', 'user', '2026-12-22'),
(12, 'Nuha Halim', 'nuhahalim07@gmail.com', '$2y$10$bal7xD8H5/B464M3lCY0TOXK6KM4D10GQ9CIvkGJhxQ1MsezojUpi', 'member', '2026-12-23'),
(13, 'Muhammad Rayyan', 'mrayyan@gmail.com', '$2y$10$7HcCe.Ulp1AMHgi0q3MwzezmJf9mrQ0Ah84RqSBy.J7l53zrDGlC2', 'user', '2026-12-23'),
(14, 'Tony Stark', 'tonystark@example.com', '$2y$10$itVjNdCCNBLtIloBjIdH9eK6PtweXI/huSUW3fiQzj0Gx.HP.KOA2', 'user', '2026-12-23');

INSERT INTO Members VALUES
(1, 1, '2026-05-01 00:00:00'),
(2, 2, '2026-05-02 00:00:00'),
(3, 3, '2026-05-03 00:00:00'),
(4, 4, '2026-05-04 00:00:00'),
(5, 5, '2026-05-05 00:00:00'),
(6, 6, '2026-05-06 00:00:00'),
(7, 7, '2026-05-07 00:00:00'),
(8, 8, '2026-05-08 00:00:00'),
(9, 9, '2026-05-09 00:00:00'),
(10, 10, '2026-05-10 00:00:00'),
(11, 12, '2026-12-23 18:39:31');

INSERT INTO Category VALUES
(1, 'Programming'),
(2, 'Languages'),
(3, 'Graphic Design'),
(4, 'Academic Tutoring'),
(5, 'Web Development'),
(6, 'Database Management'),
(7, 'Video Editing'),
(8, 'Digital Marketing'),
(9, 'Mathematics'),
(10, 'Data Analysis');

INSERT INTO Skills VALUES
(1, 'Python Basics', 'Introductory Python syntax and problem solving', 1, 'Available', '2026-05-11', 1, NULL, 0),
(2, 'English Conversation', 'Practice everyday English speaking', 2, 'Available', '2026-05-11', 2, NULL, 0),
(3, 'Logo Design', 'Create simple logos using design software', 3, 'Busy', '2026-05-12', 3, NULL, 0),
(4, 'Physics Tutoring', 'Help with introductory physics concepts', 4, 'Available', '2026-05-12', 4, NULL, 0),
(5, 'HTML and CSS', 'Build and style basic web pages', 5, 'Available', '2026-05-13', 5, NULL, 0),
(6, 'SQL Fundamentals', 'Learn SELECT queries and basic joins', 6, 'Available', '2026-05-13', 6, NULL, 0),
(7, 'Video Editing', 'Edit short videos and add transitions', 7, 'Busy', '2026-05-14', 7, NULL, 0),
(8, 'Social Media Marketing', 'Plan content for social media pages', 8, 'Available', '2026-05-14', 8, NULL, 0),
(9, 'Algebra Help', 'Practice basic algebra and equations', 9, 'Available', '2026-05-15', 9, NULL, 0),
(10, 'Data Analysis with Python', 'Explore datasets and summarize results', 10, 'Available', '2026-05-15', 1, NULL, 0),
(11, 'Normal Distribution', 'Understand the concepts and do lots of practice.', 9, 'Available', '2026-12-23', 11, 'https://wa.me/601151120716', 1);

INSERT INTO Developers VALUES
(1, 'Khairunnuha', NULL, 'Fullstack Developer', 'nuha.jpg'),
(2, 'Nur Farah', 'Syamimi', 'Database Developer', 'farah.png'),
(3, 'Muhammad', 'Fahmi', 'Database Designer', 'fahmi.png'),
(4, 'Sajid', 'Masrur', 'SQL Developer', 'sajid.png');