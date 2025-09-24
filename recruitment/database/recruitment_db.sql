
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `application` (
  `id` int(11) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `cover_letter` text NOT NULL,
  `position_id` int(11) NOT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Rejected',
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `application` (`id`, `lastname`, `firstname`, `middlename`, `address`, `contact`, `email`, `gender`, `cover_letter`, `position_id`, `resume_path`, `status`, `date_created`) VALUES
(1, 'Kumar', 'Vinoth', NULL, '123 Main St', '1234567890', 'vinoth@gmail.com', 'Male', 'Experienced developer.', 1, NULL, 0, '2025-05-05 11:50:45'),
(4, 'R', 'vinoth', '', 'aSDF', '123456789', 'ram@gmail.com', 'Male', 'eGFE', 1, NULL, 0, '2025-05-05 12:14:19');

-- --------------------------------------------------------



CREATE TABLE `jobseeker` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `jobseeker` (`id`, `name`, `lastname`, `email`, `password`, `contact`, `date_created`) VALUES
(1, 'Vinoth', 'Kumar', 'vinoth@gmail.com', '482c811da5d5b4bc6d497ffa98491e38', '1234567890', '2025-05-05 10:32:08'),
(2, 'Jane', 'Smith', 'jane@gmail.com', '482c811da5d5b4bc6d497ffa98491e38', '0987654321', '2025-05-05 10:32:08'),
(3, 'ram', 'R', 'ram@gmail.com', 'c9a2c96cd599eca3ba0a2e2a471043e3', '123456789', '2025-05-05 10:39:54'),
(4, 'kanna', 'k', 'kanna@gmail.com', '1f5e4d4ba2d7f8f805851380d8f3265d', '12387513487', '2025-05-12 09:35:04');


CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `about_content` text DEFAULT NULL,
  `cover_img` varchar(255) DEFAULT NULL,
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `about_content`, `cover_img`, `date_updated`) VALUES
(1, 'Job Portal', 'info@jobportal.com', '+1234567890', 'Welcome to Job Portal, your trusted platform for connecting talent with opportunity. We are dedicated to simplifying the job search and recruitment process by offering a seamless online experience for job seekers and employers alike. Our mission is to empower individuals to find meaningful careers and enable businesses to build exceptional teams. With a user-friendly interface, advanced job matching, and a commitment to excellence, Job Portal bridges the gap between aspiration and achievement. Join us today and take the next step toward your professional success!', NULL, '2025-05-05 12:42:15');



CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` tinyint(1) NOT NULL COMMENT '1=Admin, 2=Staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `users` (`id`, `name`, `username`, `password`, `type`) VALUES
(1, 'Administrator', 'admin', '0192023a7bbd73250516f069df18b500', 1),
(4, '', 'mca1273', '866511b2ec41b58afe47f002d7a164ea', 2);


CREATE TABLE `vacancy` (
  `id` int(11) NOT NULL,
  `position` varchar(255) NOT NULL,
  `availability` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `date_created` datetime DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `vacancy` (`id`, `position`, `availability`, `description`, `status`, `date_created`, `created_at`, `date_updated`) VALUES
(1, 'Software Engineer', '2', 'Develop and maintain web applications.', 1, '2025-05-05 11:50:45', '2025-05-05 12:12:09', NULL),
(2, 'Data Analyst', '1', 'Analyze data and generate reports.', 1, '2025-05-05 11:50:45', '2025-05-05 12:12:09', NULL);


ALTER TABLE `application`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `jobseeker`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);


ALTER TABLE `vacancy`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `jobseeker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;


ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;


ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `vacancy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

