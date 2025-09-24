-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 06:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `recruitment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `application`
--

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

--
-- Dumping data for table `application`
--

INSERT INTO `application` (`id`, `lastname`, `firstname`, `middlename`, `address`, `contact`, `email`, `gender`, `cover_letter`, `position_id`, `resume_path`, `status`, `date_created`) VALUES
(1, 'Kumar', 'Vinoth', NULL, '123 Main St', '1234567890', 'vinoth@gmail.com', 'Male', 'Experienced developer.', 1, NULL, 1, '2025-05-05 11:50:45'),
(4, 'R', 'vinoth', '', 'aSDF', '123456789', 'ram@gmail.com', 'Male', 'eGFE', 1, NULL, 1, '2025-05-05 12:14:19');

-- --------------------------------------------------------

--
-- Table structure for table `jobseeker`
--

CREATE TABLE `jobseeker` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobseeker`
--

INSERT INTO `jobseeker` (`id`, `name`, `lastname`, `email`, `password`, `contact`, `date_created`) VALUES
(2, 'Jane', 'Smith', 'jane@gmail.com', '482c811da5d5b4bc6d497ffa98491e38', '0987654321', '2025-05-05 10:32:08'),
(3, 'ram', 'R', 'ram@gmail.com', 'c9a2c96cd599eca3ba0a2e2a471043e3', '123456789', '2025-05-05 10:39:54'),
(4, 'kanna', 'k', 'kanna@gmail.com', '1f5e4d4ba2d7f8f805851380d8f3265d', '12387513487', '2025-05-12 09:35:04'),
(5, 'vinoth', 'R', 'vinoth@gmail.com', '7ed8e02e77441dd97e2496386ba3db39', '2384952932', '2025-05-12 23:27:07'),
(6, 'vinoth', 'vinoth', 'vinoth1@gmail.com', '$2y$10$euyns.2E4/t4OHy9LUwxUOIajSYzD8HQTtOcTjXz3hFYpreG1x.t2', '1234567891', '2025-09-10 07:59:14'),
(7, 'vashee', 'm', 'vvv@gmail.com', '$2y$10$v0Z0dMdmmGv7YsObaCl1Z.d9ShgHrJnlWLmvWO1Ocw1LTQDCquIzS', '7898765783', '2025-09-10 20:42:54');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `about_content` text DEFAULT NULL,
  `cover_img` varchar(255) DEFAULT NULL,
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `about_content`, `cover_img`, `date_updated`) VALUES
(1, 'Job Portal', 'info@jobportal.com', '+1234567890', 'Welcome to Job Portal, your trusted platform for connecting talent with opportunity. We are dedicated to simplifying the job search and recruitment process by offering a seamless online experience for job seekers and employers alike. Our mission is to empower individuals to find meaningful careers and enable businesses to build exceptional teams. With a user-friendly interface, advanced job matching, and a commitment to excellence, Job Portal bridges the gap between aspiration and achievement. Join us today and take the next step toward your professional success!', NULL, '2025-05-05 12:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` tinyint(1) NOT NULL COMMENT '1=Admin, 2=Staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `type`) VALUES
(8, 'Admin User', 'admin', '$2y$10$j8kL9m0pQ4jN6mX8O.uQ7w9xY1zA2bC3dE4f5gH6iJ8kL9m0pQ4jN', 1);

-- --------------------------------------------------------

--
-- Table structure for table `vacancy`
--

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

--
-- Dumping data for table `vacancy`
--

INSERT INTO `vacancy` (`id`, `position`, `availability`, `description`, `status`, `date_created`, `created_at`, `date_updated`) VALUES
(1, 'Software Engineer', '2', 'Develop and maintain web applications.', 1, '2025-05-05 11:50:45', '2025-05-05 12:12:09', NULL),
(2, 'Data Analyst', '1', 'Analyze data and generate reports.', 1, '2025-05-05 11:50:45', '2025-05-05 12:12:09', NULL),
(4, 'Java Developer (Immediate Joiner)', '5', 'Job description\r\nJava Backend Developer\r\n\r\nJob Title: Java Developer (Java Backend)\r\n\r\nInterview Duration: 30 minutes (Virtual)\r\n\r\nMust-Have Skills:\r\n\r\nJava\r\nMicroservices\r\nSpring Boot\r\n\r\nLocations: Pune, Chennai, Bangalore, Hyderabad, Mumbai\r\n\r\n\r\nRequirements:\r\n\r\nProficiency in Java, Spring Boot, Hibernate/JPA.\r\nExperience with RESTful APIs, Microservices, and Cloud Platforms (AWS, Azure, GCP).\r\nFamiliarity with Docker, Kubernetes, and CI/CD pipelines.\r\nStrong understanding of database management and SQL/NoSQL.\r\nExcellent problem-solving and debugging skills.\r\nRole: IT &amp; Information Security - Other\r\nIndustry Type: IT Services &amp; Consulting\r\nDepartment: IT &amp; Information Security\r\nEmployment Type: Full Time, Permanent\r\nRole Category: IT &amp; Information Security - Other\r\nEducation\r\nUG: Any Graduate, B.Tech/B.E. in Any Specialization\r\nKey Skills\r\nSkills highlighted with &lsquo;&lsquo; are preferred keyskills\r\nJavaSpring BootMicroservices\r\nHibernateSpring MvcJ2EeJEESpring', 1, '2025-05-13 10:22:46', '2025-05-13 10:22:46', NULL),
(5, 'Software Developer', '7', 'Job description\r\nDesign, develop, troubleshoot and debug software programs for databases, applications, tools, networks etc.\r\n\r\nCareer Level - IC2 \r\nAs a member of the software engineering division, you will apply basic to intermediate knowledge of software architecture to perform software development tasks associated with developing, debugging or designing software applications or operating systems according to provided design specifications. Build enhancements within an existing software architecture and occasionally suggest improvements to the architecture.\r\n\r\nRole: Software Developer in Test (SDET)\r\nIndustry Type: IT Services &amp; Consulting\r\nDepartment: Engineering - Software &amp; QA\r\nEmployment Type: Full Time, Permanent\r\nRole Category: Quality Assurance and Testing\r\nEducation\r\nUG: Any Graduate\r\nPG: Any Postgraduate\r\nKey Skills\r\nsoftware architecture Software design Operating systems Debugging Application software Troubleshooting', 1, '2025-05-13 11:28:23', '2025-05-13 11:28:23', NULL),
(6, 'Oracle PL/SQL Developer Godigi Infotech', '6', 'Job description\r\nDesigns, develops, implements and maintains custom oracle applications written in PL/SQL and supports back-end data processing in PL/SQL\r\n\r\nDevelops and customizes oracle reports.\r\nSupports existing applications using PL/SQL developer.\r\nQA process\r\nEducation\r\nUG: B.Tech/B.E. in Any Specialization\r\nPreferred keyskills\r\nPLSQL\r\nSQL Development\r\nPlsql Development\r\nUnix Shell Scripting\r\nEtl Development\r\nInformatica Oracle 10G\r\nRole: Database Developer / Engineer\r\nIndustry Type: Management Consulting\r\nDepartment: Engineering - Software &amp;amp; QA\r\nEmployment Type: Full Time, Permanent\r\nRole Category: DBA / Data warehousing\r\nEducation\r\nUG: Any Graduate\r\nPG: Any Postgraduate\r\nKey Skills\r\nIT servicesOracle \r\nAppsSoftware\r\n QABackendOracle \r\nSQLConsulting \r\nData processing \r\nPLSQLOracle Reports \r\nSoftware engineering', 1, '2025-05-13 11:29:37', '2025-05-13 11:29:37', '2025-05-13 11:34:34'),
(7, 'Full Stack Developer', '8', 'About Us:\r\nAt ClumpCoder, were a dynamic team passionate about building impactful web and mobile solutions. We&rsquo;re looking for a skilled Full Stack Developer who thrives in a fast-paced environment and is eager to work on innovative and scalable products.You will be responsible for developing robust and scalable web application, cross-platform mobile applications and delivering high-quality solutions with our team of designers and developers.\r\n\r\nRoles and Responsibilities:\r\n- Design and develop web applications using the MongoDB, Express.js, React.js, Node.js, Python.\r\n- Developed and maintain cross-platform mobile applications using React Native and TypeScript.\r\n- Collaborate with cross-functional teams to define, design, and ship new features.\r\n- Build reusable components and front-end libraries for future use.\r\n- Optimize components for maximum performance across a vast array of web-capable devices and browsers.\r\n- Develop RESTful APIs to connect the front-end with the back-end services.\r\n- Ensure the technical feasibility of UI/UX designs.\r\n- Write clean, maintainable, and scalable code following best practices.\r\n- Troubleshoot, debug, and upgrade existing applications.\r\n- Participate in code reviews and contribute to continuous improvement of development practices.\r\n- Significantly improved the organization&rsquo;s page speed and scalability through creative combinations of HTML, CSS, JavaScript, TypeScript and AJAX\r\n- Implement efficient state management with Redux, MobX, or Recoil, ensuring optimal data flow.\r\n- Integrate and consume RESTful APIs, GraphQL, WebSockets, and third-party SDKs.\r\n- Develop and bridge native modules in Swift/Objective-C (iOS) and Kotlin/Java (Android) for platform-specific functionality.\r\n- Optimize app performance using tools like Flipper, React DevTools, and native profilers (Xcode/Android Studio).\r\n- Ensure seamless navigation using frameworks like React Navigation or React Native Navigation.\r\n- Implement secure authentication and authorization using OAuth, JWT, and biometric authentication (Face ID, Touch ID).\r\n- Set up and manage CI/CD pipelines with tools such as GitHub Actions, Bitrise, Fastlane, and App Center.\r\n\r\n\r\nRole: Full Stack Developer\r\nIndustry Type: IT Services &amp; Consulting\r\nDepartment: Engineering - Software &amp; QA\r\nEmployment Type: Full Time, Permanent\r\nRole Category: Software Development\r\nEducation\r\nUG: BCA in Computers, B.Tech/B.E. in Computers\r\nPG: MCA in Computers, M.Tech in Computers\r\nKey Skills\r\nSkills highlighted with &lsquo;&lsquo; are preferred keyskills\r\nReactjs\r\nNode js\r\nMongoDB\r\nReact Native\r\nAWS\r\nExpressReduxJson \r\n/ XmlHtml\r\n/Css\r\nTypescript\r\nMySQLSocket.Io\r\nJavascript\r\nBootstrap\r\nAxios\r\nWebpackMaterial \r\n UiPython', 1, '2025-05-13 11:33:19', '2025-05-13 11:33:19', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `application`
--
ALTER TABLE `application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobseeker`
--
ALTER TABLE `jobseeker`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vacancy`
--
ALTER TABLE `vacancy`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `application`
--
ALTER TABLE `application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobseeker`
--
ALTER TABLE `jobseeker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vacancy`
--
ALTER TABLE `vacancy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
