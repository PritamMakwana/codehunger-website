-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 02:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `code-hunger`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expiration` timestamp NULL DEFAULT NULL,
  `profile_pic` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `role_id`, `email`, `phone_number`, `otp`, `otp_expiration`, `profile_pic`, `email_verified_at`, `password`, `created_at`, `updated_at`, `remember_token`) VALUES
(1, 'Admin', 9, 'admin@admin.com', NULL, '8982', '2025-07-17 00:32:44', NULL, NULL, '$2y$10$RI94fEfhdoEcPhlwk0XT4OFNPpovpTSsJegZwf8Uibo0iKCJMeL4C', NULL, '2025-07-17 00:32:44', NULL),
(5, 'Pritam Makwana', 5, 'pritam@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$z1EeSe/tC38nYit09xbln.NV32s7JZ.FfktDXWrJHT3iDPc2Bw3qW', '2024-12-31 03:35:39', '2024-12-31 05:15:46', NULL),
(6, 'Gopal makwana', 8, 'gopal@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$AcMFozUvdK1YA7z0O3TvW.SvCa/Y6YPLucVe1BM4A3QKLMOsHuOC.', '2024-12-31 03:36:24', '2024-12-31 03:50:54', NULL),
(7, 'Kevel makwana', 7, 'kevel@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$7CMrt6t.txqZNV6utJA4quNbhZDhhfQTpC3nWs5HnA0fUChPS13Oi', '2024-12-31 03:37:46', '2024-12-31 03:51:10', NULL),
(8, 'Admin', 8, 'admin12@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$10$q14kpNmGyhPV90FGFZgNueK5liFmo7ZJErgRRACFo/A/IsFRqWz1O', '2025-01-10 06:29:48', '2025-01-10 06:29:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `is_published` enum('true','false') NOT NULL DEFAULT 'false',
  `publish_date` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `user_id`, `title`, `slug`, `content`, `views`, `is_published`, `publish_date`, `featured_image`, `created_at`, `updated_at`) VALUES
(25, NULL, 'Animi accusantium d', 'animi-accusantium-d', '<p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1736781896-a07c7ce4e3.jpg\">Aut dolorum nemo vol.</p><p><br></p><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><div class=\"ql-code-block\">dwdaw</div><div class=\"ql-code-block\">adwd</div><div class=\"ql-code-block\">dawd</div><div class=\"ql-code-block\">dawd</div><div class=\"ql-code-block\">awdawd</div><div class=\"ql-code-block\">adwawd</div></div><p><br></p><p>dawddaw</p><p><br></p><p>d</p><p>aw</p><p>d</p><p>aw</p><p>d</p><p>aw</p><p>d</p><p>awd</p><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><div class=\"ql-code-block\">// the hello world program</div><div class=\"ql-code-block\">console.log(\'Hello World\');</div></div><p><br></p><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><div class=\"ql-code-block\">&lt;!DOCTYPE html&gt;</div><div class=\"ql-code-block\">&lt;html&gt;</div><div class=\"ql-code-block\">&lt;body&gt;</div><div class=\"ql-code-block\"><br></div><div class=\"ql-code-block\">&lt;h1&gt;My first PHP page&lt;/h1&gt;</div><div class=\"ql-code-block\"><br></div><div class=\"ql-code-block\">&lt;?php</div><div class=\"ql-code-block\">echo \"Hello World!\";</div><div class=\"ql-code-block\">?&gt;</div><div class=\"ql-code-block\"><br></div><div class=\"ql-code-block\">&lt;/body&gt;</div><div class=\"ql-code-block\">&lt;/html&gt;</div></div><p><br></p><p>hello world</p>', 5, 'true', '1985-11-04', 'featured-image/1736781866-1b86b54545.jpg', '2025-01-13 09:54:26', '2025-06-19 03:48:45'),
(26, NULL, 'At adipisicing sed i', 'at-adipisicing-sed-i', '<p>Assumenda impedit, r.</p>', 1, 'false', '2012-11-22', 'featured-image/1742190630-18eab06e31.png', '2025-03-17 00:20:30', '2025-05-31 01:21:57'),
(27, NULL, 'Laborum Hic irure i', 'laborum-hic-irure-i', '<p>Aliquip non in sunt .<strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742205340-3ebaefd4fc.png\"></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742205354-744536487e.png\"></p><p><br></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikis</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;are powered by&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;software, also known as&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>wiki</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;engines. Being a form of content management system, these differ from other web-based systems such as&nbsp;...</span></p>', 2, 'true', '2014-12-20', 'featured-image/1742205387-6ef315069e.jpg', '2025-03-17 04:26:27', '2025-06-19 04:30:12'),
(28, NULL, 'How To Visit Huemul Glacier From El Chalten, Patagonia', 'how-to-visit-huemul-glacier-from-el-chalten-patagonia', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The Huemul glacier is a nice little hike near the town of El Chalten, in the Patagonia region of Argentina.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">I did this hike recently and really enjoyed it! It’s short, easy, and relatively inexpensive, and you get to see some nice mountains, a glacier, and a bright blue lake.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">It’s a great way to spend a rest day between bigger hikes like&nbsp;</span><a href=\"https://theworldtravelguy.com/fitz-roy-patagonia-hike/\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: rgb(255, 255, 255); color: rgb(255, 138, 101);\">Fitz Roy</a><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">&nbsp;and Laguna Torre, and most people visiting El Chalten don’t know about this spot yet, so it’s still a bit of a hidden gem.</span></p><p><br></p><h2><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Quick Facts*</strong></h2><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Distance:</strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">&nbsp;3 kilometers (1.9 mi)</span></li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Elevation Gain:</strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">&nbsp;215 meters (700 ft)</span></li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Max Altitude:</strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">&nbsp;725 meters (2,375 ft)</span></li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Difficulty:</strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">&nbsp;Easy</span></li></ol><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">*These stats are for the round trip hike</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742207095-9a7fd7d2fc.jpg\"></p>', 2, 'true', '2025-03-17', 'featured-image/1742207200-99c1c37a18.jpg', '2025-03-17 04:56:40', '2025-06-19 00:50:14'),
(29, NULL, 'Molestiae enim perfe', 'molestiae-enim-perfe', '<p>Veritatis sunt ut ob.</p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The best views on the way to Huemul are out the left window, where you can see Fitz Roy and some other great mountains.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">I took the bus at 8 AM, and then came back at 4 PM. That gave me 6 hours of free time, which was more than enough time to do the hike and also see the nearby Lago del Desierto.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">There’s also a 9:30 AM bus if you want to start a bit later. Otherwise, you can use the extra time to join a boat ride around the Lago del Desierto!</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742207261-5875c1e084.jpg\"></p>', 1, 'true', '1991-03-26', 'featured-image/1742207264-06d4986979.jpg', '2025-03-17 04:57:44', '2025-06-19 04:30:39'),
(30, NULL, 'Vel do cum dolor vol', 'vel-do-cum-dolor-vol', '<p>Labore voluptatem, r.</p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742207299-0c2769e551.jpg\"></p><h2><strong style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">Entrance Fee</strong></h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">There is an entrance fee for the Huemul glacier hike since it’s located on private property.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The fee is 10k pesos (~$9 USD) per person as of 2025, and you can pay it with cash or credit card.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The trailhead has plenty of parking spaces, restrooms, and a small kiosk where you can buy snacks, drinks, and souvenirs.</span></p><p class=\"ql-align-center\"><br></p><p><br></p>', 2, 'true', '2025-02-28', 'featured-image/1742207302-45985af439.jpg', '2025-03-17 04:58:22', '2025-06-19 04:24:08'),
(31, NULL, 'Aut travel velit impedit s', 'aut-travel-velit-impedit-s', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The island of Misool has some of the most amazing sights in the Raja Ampat archipelago, and because of its remoteness, it’s still kind of a hidden gem in Indonesia.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">I spent a week in Misool recently and this place has it all: stunning scenery, great snorkeling, heart-shaped lagoons, limestone caves, and even a lake where you can swim with stingless jellyfish.</span></p><p><br></p>', 1, 'true', '2013-06-25', 'featured-image/1742207388-71b9a73694.jpg', '2025-03-17 04:59:48', '2025-06-19 04:27:52'),
(32, NULL, 'Tempore travel mollitia de', 'tempore-travel-mollitia-de', '<p>Veniam, asperiores d.</p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The island of Misool has some of the most amazing sights in the Raja Ampat archipelago, and because of its remoteness, it’s still kind of a hidden gem in Indonesia.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">I spent a week in Misool recently and this place has it all: stunning scenery, great snorkeling, heart-shaped lagoons, limestone caves, and even a lake where you can swim with stingless jellyfish.</span></p><p><br></p>', 1, 'true', '1972-02-05', 'featured-image/1742207405-d9d8552ed5.jpg', '2025-03-17 05:00:05', '2025-06-19 00:31:12'),
(33, NULL, 'Voluptas travel magni dolor', 'voluptas-travel-magni-dolor', '<p>Omnis accusamus irur.</p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">The island of Misool has some of the most amazing sights in the Raja Ampat archipelago, and because of its remoteness, it’s still kind of a hidden gem in Indonesia.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(49, 49, 49);\">I spent a week in Misool recently and this place has it all: stunning scenery, great snorkeling, heart-shaped lagoons, limestone caves, and even a lake where you can swim with stingless jellyfish.</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742207427-d54ed24d0d.jpg\"></p>', 1, 'true', '1979-09-07', 'featured-image/1742207438-2193a9169a.webp', '2025-03-17 05:00:38', '2025-06-19 04:28:09'),
(34, NULL, 'Ex fashion nostrud qui ipsum', 'ex-fashion-nostrud-qui-ipsum', '<p>Reiciendis officia v.</p><p><span style=\"color: rgb(0, 0, 0); background-color: rgb(255, 255, 255);\">Small shifts can have a big impact. Deciding to mend our clothing, shop secondhand, or breathe new life into the clothes we already own through clever styling are simple yet impactful ways to reduce our fashion footprint.</span></p><p><span style=\"color: rgb(0, 0, 0); background-color: rgb(255, 255, 255);\">With that in mind, Nobanzi Sokhuthu asked five stylish people what shifts they’re making towards a more sustainable wardrobe. Here’s what they had to say:</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208467-de5549f1aa.jpg\"></p>', 3, 'true', '1970-08-30', 'featured-image/1742208481-aba5dd3cf0.png', '2025-03-17 05:18:01', '2025-06-19 04:28:32'),
(35, NULL, 'Odit fashion  pariatur Provi', 'odit-fashion-pariatur-provi', '<p>Sint sunt, aliquam s.</p><p><br></p><h4><span style=\"background-color: var(--bg-grey); color: rgb(49, 49, 49);\">In This Story:</span></h4><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index1\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Shrug</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index2\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Jean jacket</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index3\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">All White</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index4\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Denim jeans</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index5\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Embellished dupatta</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index6\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Accessories</a></li></ol><p><span style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">One thing we&nbsp;</span><em style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">desi&nbsp;</em><span style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">fashion lovers can concur on is that a white kurti is an unmatched staple in your traditional or indo-western wardrobe. Similar to a classic white button-down shirt, one can do no wrong when they decide to don a white kurti. As comfortable and effortless as a white kurta can be, it can inadvertently look mundane. So, here are 7 tips on how to style a white kurti to make your outfit sharp, smart, and stylish.</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208539-7b2551e8ba.jpg\"></p>', 2, 'true', '2008-11-11', 'featured-image/1742208542-7e990f4974.jpg', '2025-03-17 05:19:02', '2025-06-19 04:31:12'),
(36, NULL, 'Rerum fashion adipisci ad re', 'rerum-fashion-adipisci-ad-re', '<p>Molestiae nesciunt, .</p><p><br></p><h4><span style=\"background-color: var(--bg-grey); color: rgb(49, 49, 49);\">In This Story:</span></h4><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index1\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Shrug</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index2\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Jean jacket</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index3\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">All White</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index4\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Denim jeans</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index5\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Embellished dupatta</a></li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><a href=\"https://www.nykaafashion.com/style-files/howtoblog/how-to-style-white-kurti/#index6\" rel=\"noopener noreferrer\" target=\"_blank\" style=\"background-color: var(--bg-grey); color: rgb(0, 0, 0);\">Accessories</a></li></ol><p><span style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">One thing we&nbsp;</span><em style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">desi&nbsp;</em><span style=\"background-color: rgb(255, 255, 255); color: rgba(0, 19, 37, 0.92);\">fashion lovers can concur on is that a white kurti is an unmatched staple in your traditional or indo-western wardrobe. Similar to a classic white button-down shirt, one can do no wrong when they decide to don a white kurti. As comfortable and effortless as a white kurta can be, it can inadvertently look mundane. So, here are 7 tips on how to style a white kurti to make your outfit sharp, smart, and stylish.</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208613-336176dde6.jpg\"></p>', 1, 'true', '1973-02-17', 'featured-image/1742208615-cb99afac86.jpg', '2025-03-17 05:20:15', '2025-06-19 04:28:41'),
(37, NULL, 'Sunt lifestyle  qui magni qui', 'sunt-lifestyle-qui-magni-qui', '<p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208747-e6c8c53124.jpeg\">Omnis velit, harum n.</p><p><br></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">Support&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men\'s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Health —&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Live Six Years Less Than Women. This is Not Just a Statistic, it\'s a Call to Action. The Gender Lifespan Gap is at its Widest Point in Three Decades. It is Time For Action. STIs.</span></p><p><br></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">Support&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men\'s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Health —&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Live Six Years Less Than Women. This is Not Just a Statistic, it\'s a Call to Action. The Gender Lifespan Gap is at its Widest Point in Three Decades. It is Time For Action. STIs.</span></p>', 1, 'true', '1988-08-14', 'featured-image/1742208781-c9ed2eb231.jpeg', '2025-03-17 05:23:01', '2025-06-19 04:31:42'),
(38, NULL, 'Incidunt lifestyle architecto', 'incidunt-architecto', '<p>Temporibus Nam dolor.</p><p><br></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Personal Growth Plan — Join our&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;community for workshops, group meetings, and personal development. Find a safe and supportive environment for&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;personal growth and wellness. Learn More Today.</span></p><p><br></p><p><br></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Personal Growth Plan — Join our&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;community for workshops, group meetings, and personal development. Find a safe and supportive environment for&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;personal growth and wellness. Learn More Today.</span></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Personal Growth Plan — Join our&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;community for workshops, group meetings, and personal development. Find a safe and supportive environment for&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;personal growth and wellness. Learn More Today.</span></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Personal Growth Plan — Join our&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;community for workshops, group meetings, and personal development. Find a safe and supportive environment for&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;personal growth and wellness. Learn More Today.</span></p><p><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;Personal Growth Plan — Join our&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;community for workshops, group meetings, and personal development. Find a safe and supportive environment for&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>men’s</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;personal growth and wellness. Learn More Today.</span></p><p>v<img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208834-2efb266b60.jpeg\"></p>', 1, 'true', '2012-05-01', 'featured-image/1742208837-143bc3f076.jpg', '2025-03-17 05:23:57', '2025-06-19 04:31:51'),
(39, NULL, 'Hic lifestyle  duis perferendis', 'hic-lifestyle-duis-perferendis', '<p>Deserunt eveniet, su.</p><p><br></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(31, 31, 31);\">GQ. A well-known men\'s magazine focused on men\'s fashion, style, grooming, and improving lifestyle habits. There are fitness tips and nutrition advice as well as articles on men\'s culture</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(31, 31, 31);\">GQ. A well-known men\'s magazine focused on men\'s fashion, style, grooming, and improving lifestyle habits. There are fitness tips and nutrition advice as well as articles on men\'s culture</span></p><p>v</p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742208929-100bf6a11f.jpg\"></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(31, 31, 31);\">GQ. A well-known men\'s magazine focused on men\'s fashion, style, grooming, and improving lifestyle habits. There are fitness tips and nutrition advice as well as articles on men\'s culture</span></p>', 1, 'true', '2008-12-16', 'featured-image/1742208930-26ee5109ac.jpg', '2025-03-17 05:25:30', '2025-06-19 04:32:00'),
(40, NULL, 'Est news  pariatur Debit', 'est-news-pariatur-debit', '<p>Adipisci molestias n.</p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">The Additional Superintendent of Police (ASP) further examined the case and confirmed the authenticity of the accusations. Following the investigation report, the police registered an FIR and initiated legal proceedings against Rajneesh.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Videos of the proctor sexually assaulting students of the college are now going viral on social media, sparking widespread outrage. Reports claimed that he has been sexually assaulting girls for the past 20 years.</span></p><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Earlier also an FIR was reportedly lodged against him, but he was proved innocent. The professor used to call the girls to his office or bungalow and lure them with the promise of good grades in exams or giving them jobs. He reportedly also filmed videos and blackmailed the students to keep them silent.</span></p><p><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742209154-adde77557f.jpg\"></p><p>Adipisci molestias n.</p><p><span style=\"color: rgb(0, 0, 0); background-color: rgb(255, 255, 255);\">The Additional Superintendent of Police (ASP) further examined the case and confirmed the authenticity of the accusations. Following the investigation report, the police registered an FIR and initiated legal proceedings against Rajneesh.</span></p><p><span style=\"color: rgb(0, 0, 0); background-color: rgb(255, 255, 255);\">Videos of the proctor sexually assaulting students of the college are now going viral on social media, sparking widespread outrage. Reports claimed that he has been sexually assaulting girls for the past 20 years.</span></p><p><span style=\"color: rgb(0, 0, 0); background-color: rgb(255, 255, 255);\">Earlier also an FIR was reportedly lodged against him, but he was proved innocent. The professor used to call the girls to his office or bungalow and lure them with the promise of good grades in exams or giving them jobs. He reportedly also filmed videos and blackmailed the students to keep them silent.</span></p>', 2, 'true', '1988-06-28', 'featured-image/1742209161-fff53b0be9.jpg', '2025-03-17 05:29:21', '2025-06-19 04:32:08'),
(41, NULL, 'Ut news reprehenderit est', 'ut-news-reprehenderit-est', '<p>Irure est consequatu.</p><h2><strong style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">The funding will go towards providing food, health services and emergency shelters, as well as protective measures for the particularly vulnerable, according to the German Foreign Ministry</strong></h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(51, 51, 51);\">Germany’s Foreign Minister Annalena Baerbock speaks with the media as she arrives for a meeting of EU foreign ministers at the European Council building in Brussels, Monday, March 17, 2025 | Photo Credit: AP</span></p>', 1, 'true', '2014-09-29', 'featured-image/1742209212-e70f495499.jpg', '2025-03-17 05:30:12', '2025-06-19 04:35:21'),
(42, NULL, 'Sit news dolorem rerum vo', 'sit-news-dolorem-rerum-vo', '<p>Sit nostrum incidunt.</p><h1><strong style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Quashing of Munambam judicial commission’s appointment plunges land issue into further legal complications&nbsp;</strong></h1><h1><strong style=\"background-color: initial; color: rgb(0, 0, 0);\"><a href=\"https://www.thehindu.com/premium/\" rel=\"noopener noreferrer\" target=\"_blank\">Premium</a></strong></h1><h2><strong style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Though Kerala government, represented by its Advocate General, keenly contested the petition of the Kerala Waqf Land Samrakshana Vedi for the dissolution of Mr. Nair’s appointment before Kerala High Court, the court found merit in the contentions of Vedi and ruled in its favour</strong></h2><h1><strong style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Quashing of Munambam judicial commission’s appointment plunges land issue into further legal complications&nbsp;</strong></h1><h1><img src=\"http://127.0.0.1:8000/storage/blog-content-image/1742209244-753e674cfb.jpg\"></h1><h2><strong style=\"background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);\">Though Kerala government, represented by its Advocate General, keenly contested the petition of the Kerala Waqf Land Samrakshana Vedi for the dissolution of Mr. Nair’s appointment before Kerala High Court, the court found merit in the contentions of Vedi and ruled in its favour</strong></h2><p><br></p>', 1, 'true', '1998-04-26', 'featured-image/1742209252-b306614211.jpg', '2025-03-17 05:30:52', '2025-06-19 04:33:37'),
(43, NULL, '11Vel magna et saepe q', '11vel-magna-et-saepe-q', '<p>Harum occaecat ea cu.</p>', 5, 'true', '2023-01-08', 'featured-image/1742308335-08dc983b32.jpg', '2025-03-18 09:02:15', '2025-06-19 03:48:23'),
(44, NULL, 'heading', 'heading', '<h1> daikjw </h1><p><br></p><h1>daw</h1><div class=\"ql-code-block-container\" spellcheck=\"false\"><div class=\"ql-code-block\">&lt;h1&gt;heading&lt;/h1&gt;</div></div>', 3, 'true', '2025-03-20', 'featured-image/1742470036-49e5d23257.jpg', '2025-03-20 05:57:16', '2025-06-19 04:33:16'),
(45, NULL, 'Quia quis tempora et', 'quia-quis-tempora-et', '<p>Consectetur, volupta.</p>', 2, 'true', '1998-07-20', 'featured-image/1744381658-4938952d7c.png', '2025-04-11 08:57:38', '2025-06-19 04:33:09'),
(46, NULL, 'Non fugit consequat', 'non-fugit-consequat', '<p>Cupidatat dolore est.</p><div class=\"ql-code-block-container\" spellcheck=\"false\"><div class=\"ql-code-block\">dawd</div><div class=\"ql-code-block\">adwd</div><div class=\"ql-code-block\"><br></div><div class=\"ql-code-block\">awd</div><div class=\"ql-code-block\">awd</div><div class=\"ql-code-block\">awd</div><div class=\"ql-code-block\">awd</div></div>', 2, 'true', '2021-01-12', 'featured-image/1744614878-c9f6b198b0.png', '2025-04-14 01:44:38', '2025-06-19 04:33:01'),
(47, NULL, 'blog test', 'blog-test', '<p>Et sint sed Nam a se.</p>', 3, 'true', '2024-03-09', 'featured-image/1744879865-37b3342037.png', '2025-04-17 03:21:05', '2025-06-19 04:32:55'),
(49, NULL, 'Est magni ut est ip', 'est-magni-ut-est-ip', '<p>https://www.w3schools.com/tags/mov_bbb.mp4</p><p>&lt;video width=\"400\" controls&gt;</p><p>  &lt;source src=\"https://www.w3schools.com/tags/mov_bbb.mp4\" type=\"video/mp4\"&gt;</p><p>&lt;/video&gt;</p><p><br></p><p>&lt;video width=\"400\" controls&gt;</p><p>&lt;source src=\"https://www.w3schools.com/tags/mov_bbb.mp4\" type=\"video/mp4\"&gt;</p><p>&lt;/video&gt;</p>', 2, 'true', '2020-06-26', 'featured-image/1747996023-8cdf8c0219.jpg', '2025-05-23 04:57:03', '2025-06-19 04:32:48'),
(51, NULL, 'Et sequi nisi ipsa', 'et-sequi-nisi-ipsa', '<p>Cum adipisicing volu.</p><iframe class=\"ql-video\" frameborder=\"0\" allowfullscreen=\"true\" src=\"http://127.0.0.1:8000/storage/quill/videos/1748003344-a4db43caed.mp4\"></iframe><iframe class=\"ql-video\" frameborder=\"0\" allowfullscreen=\"true\" src=\"https://www.youtube.com/embed/nkAnhRMGXBw?rel=0\"></iframe><p><br></p>', 1, 'true', '1998-01-24', 'featured-image/1748003386-a8c7aa1058.png', '2025-05-23 06:59:46', '2025-06-19 04:32:20'),
(52, NULL, 'Edwdwa adwt sequi nisi ipsa', 'edwdwa-adwt-sequi-nisi-ipsa', '<p>Cum adipisicing volu.</p><iframe class=\"ql-video\" frameborder=\"0\" allowfullscreen=\"true\" src=\"http://127.0.0.1:8000/storage/quill/videos/1748003344-a4db43caed.mp4\"></iframe><iframe class=\"ql-video\" frameborder=\"0\" allowfullscreen=\"true\" src=\"https://www.youtube.com/embed/nkAnhRMGXBw?rel=0\"></iframe><p><br></p>', 5, 'true', '1998-01-24', 'featured-image/1748003409-e74f0610a6.png', '2025-05-23 07:00:09', '2025-06-19 04:32:30'),
(56, NULL, 'Bolg one test Qui dolorum nihil ni', 'bolg-test-qui-dolorum-nihil-ni', '<h1>heading 1 one</h1><h2>heading 1 2 one</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">100+ articles ...&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikipedia</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;is hosted by the Wikimedia Foundation, a non-profit organization that also hosts a range of other projects. You can support our work</span></p><h2>heading 1 2 one</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">100+ articles ...&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikipedia</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;is hosted by the Wikimedia Foundation, a non-profit organization that also hosts a range of other projects. You can support our work</span></p><h1>heading 2 two</h1><h2>heading 1 2 one</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">100+ articles ...&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikipedia</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;is hosted by the Wikimedia Foundation, a non-profit organization that also hosts a range of other projects. You can support our work</span></p><h1>heading 1 three</h1><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">100+ articles ...&nbsp;</span><strong style=\"background-color: rgb(255, 255, 255); color: rgb(118, 118, 118);\"><em>Wikipedia</em></strong><span style=\"background-color: rgb(255, 255, 255); color: rgb(71, 71, 71);\">&nbsp;is hosted by the Wikimedia Foundation, a non-profit organization that also hosts a range of other projects. You can support our work</span></p>', 4, 'true', '1972-03-04', 'featured-image/1748673562-b79358832c.jpg', '2025-05-31 01:09:22', '2025-07-15 06:58:47'),
(57, NULL, 'Et ad lorem porro el', 'et-ad-lorem-porro-el', '<p>dawdawdawd</p><p><br></p><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><select class=\"ql-ui\" contenteditable=\"false\"><option value=\"plain\">Plain</option><option value=\"bash\">Bash</option><option value=\"cpp\">C++</option><option value=\"cs\">C#</option><option value=\"css\">CSS</option><option value=\"diff\">Diff</option><option value=\"xml\">HTML/XML</option><option value=\"java\">Java</option><option value=\"javascript\">JavaScript</option><option value=\"markdown\">Markdown</option><option value=\"php\">PHP</option><option value=\"python\">Python</option><option value=\"ruby\">Ruby</option><option value=\"sql\">SQL</option></select><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">&lt;?php</span></div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-variable\">$txt</span> = <span class=\"ql-token hljs-string\">\"PHP\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-keyword\">echo</span> <span class=\"ql-token hljs-string\">\"I love $txt!\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">?&gt;</span></div></div><p><br></p><p>dawdawd</p><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><select class=\"ql-ui\" contenteditable=\"false\"><option value=\"plain\">Plain</option><option value=\"bash\">Bash</option><option value=\"cpp\">C++</option><option value=\"cs\">C#</option><option value=\"css\">CSS</option><option value=\"diff\">Diff</option><option value=\"xml\">HTML/XML</option><option value=\"java\">Java</option><option value=\"javascript\">JavaScript</option><option value=\"markdown\">Markdown</option><option value=\"php\">PHP</option><option value=\"python\">Python</option><option value=\"ruby\">Ruby</option><option value=\"sql\">SQL</option></select><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">&lt;?php</span></div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-variable\">$txt</span> = <span class=\"ql-token hljs-string\">\"PHP\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-keyword\">echo</span> <span class=\"ql-token hljs-string\">\"I love $txt!\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">?&gt;</span></div></div>', 2, 'true', '2009-03-23', 'featured-image/1748682046-d5b7cac8af.jpg', '2025-05-31 03:30:46', '2025-06-05 05:42:08'),
(58, NULL, 'Assumenda occaecat a', 'assumenda-occaecat-a', '<p>Voluptatem dolor num.</p><p>daw</p><div class=\"ql-code-block-container\" spellcheck=\"false\"><select class=\"ql-ui\" contenteditable=\"false\"><option value=\"plain\">Plain</option><option value=\"bash\">Bash</option><option value=\"cpp\">C++</option><option value=\"cs\">C#</option><option value=\"css\">CSS</option><option value=\"diff\">Diff</option><option value=\"xml\">HTML/XML</option><option value=\"java\">Java</option><option value=\"javascript\">JavaScript</option><option value=\"markdown\">Markdown</option><option value=\"php\">PHP</option><option value=\"python\">Python</option><option value=\"ruby\">Ruby</option><option value=\"sql\">SQL</option></select><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">&lt;?php</span></div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-variable\">$txt</span> = <span class=\"ql-token hljs-string\">\"PHP\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-keyword\">echo</span> <span class=\"ql-token hljs-string\">\"I love $txt!\"</span>;</div><div class=\"ql-code-block\" data-language=\"php\"><span class=\"ql-token hljs-meta\">?&gt;</span></div></div><p><br></p><div class=\"ql-code-block-container\" spellcheck=\"false\"><select class=\"ql-ui\" contenteditable=\"false\"><option value=\"plain\">Plain</option><option value=\"bash\">Bash</option><option value=\"cpp\">C++</option><option value=\"cs\">C#</option><option value=\"css\">CSS</option><option value=\"diff\">Diff</option><option value=\"xml\">HTML/XML</option><option value=\"java\">Java</option><option value=\"javascript\">JavaScript</option><option value=\"markdown\">Markdown</option><option value=\"php\">PHP</option><option value=\"python\">Python</option><option value=\"ruby\">Ruby</option><option value=\"sql\">SQL</option></select><div class=\"ql-code-block\" data-language=\"javascript\"><span class=\"ql-token hljs-keyword\">const</span> x = <span class=\"ql-token hljs-variable\">document</span>.<span class=\"ql-token hljs-title\">getElementById</span>(<span class=\"ql-token hljs-string\">\"demo\"</span>);</div><div class=\"ql-code-block\" data-language=\"javascript\"><br></div><div class=\"ql-code-block\" data-language=\"javascript\"><span class=\"ql-token hljs-keyword\">function</span> <span class=\"ql-token hljs-title\">getLocation</span>() {</div><div class=\"ql-code-block\" data-language=\"javascript\">  <span class=\"ql-token hljs-keyword\">try</span> {</div><div class=\"ql-code-block\" data-language=\"javascript\">    navigator.<span class=\"ql-token hljs-property\">geolocation</span>.<span class=\"ql-token hljs-title\">getCurrentPosition</span>(showPosition);</div><div class=\"ql-code-block\" data-language=\"javascript\">  } <span class=\"ql-token hljs-keyword\">catch</span>(err) {</div><div class=\"ql-code-block\" data-language=\"javascript\">    x.<span class=\"ql-token hljs-property\">innerHTML</span> = err;</div><div class=\"ql-code-block\" data-language=\"javascript\">  }</div><div class=\"ql-code-block\" data-language=\"javascript\">}</div><div class=\"ql-code-block\" data-language=\"javascript\"><br></div><div class=\"ql-code-block\" data-language=\"javascript\"><span class=\"ql-token hljs-keyword\">function</span> <span class=\"ql-token hljs-title\">showPosition</span>(<span class=\"ql-token hljs-params\">position</span>) {</div><div class=\"ql-code-block\" data-language=\"javascript\">  x.<span class=\"ql-token hljs-property\">innerHTML</span> = <span class=\"ql-token hljs-string\">\"Latitude: \"</span> + position.<span class=\"ql-token hljs-property\">coords</span>.<span class=\"ql-token hljs-property\">latitude</span> + </div><div class=\"ql-code-block\" data-language=\"javascript\">  <span class=\"ql-token hljs-string\">\"&lt;br&gt;Longitude: \"</span> + position.<span class=\"ql-token hljs-property\">coords</span>.<span class=\"ql-token hljs-property\">longitude</span>;</div><div class=\"ql-code-block\" data-language=\"javascript\">}</div></div>', 4, 'true', '2000-01-10', 'featured-image/1748684438-bbd1905be0.png', '2025-05-31 04:10:38', '2025-06-19 00:25:10');
INSERT INTO `blogs` (`id`, `user_id`, `title`, `slug`, `content`, `views`, `is_published`, `publish_date`, `featured_image`, `created_at`, `updated_at`) VALUES
(59, NULL, 'Blog Heading', 'blog-heading', '<h1>Heading 1</h1><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h2>h2</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h2>h3</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h4>h4</h4><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h5>h5</h5><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h6>h6</h6><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><u style=\"background-color: initial; color: rgb(48, 86, 169);\"><a href=\"https://en.wikipedia.org/wiki/Chief_superintendent\" rel=\"noopener noreferrer\" target=\"_blank\">Chief superintendent</a></u><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">, a rank in the British and several other police forces</span></li></ol><h1>Heading 2</h1><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h2>h3</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h1>Heading 3</h1><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><h2>h2</h2><p><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">a </span><em style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\">grande école</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(32, 33, 34);\"> in the graduate engineering school of Paris-Saclay University, France</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><br></p>', 6, 'true', '2025-07-01', 'featured-image/1750327807-48c2b4be9c.png', '2025-06-19 04:40:07', '2025-07-24 00:23:29');
INSERT INTO `blogs` (`id`, `user_id`, `title`, `slug`, `content`, `views`, `is_published`, `publish_date`, `featured_image`, `created_at`, `updated_at`) VALUES
(60, NULL, 'Cumque occaecat dolo', 'cumque-occaecat-dolo', '<p>Ab nihil error exerc.</p><p>dawd</p><p>aw</p><p><a href=\"https://mailtrap.io/inboxes/3863287/messages/4989900282\" rel=\"noopener noreferrer\" target=\"_blank\">daw</a></p><p>d</p><p>aw</p><p>dawdd</p><p>dwadwdaw</p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><em style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">Yemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of the deceased agreeing to settle for indemnity</em><span style=\"background-color: rgb(255, 255, 255); color: rgb(26, 26, 26);\">The Centre has told the Supreme Court that payment of blood money is the only option left for saving Kerala-origin nurse Nimisha Priya from the death row in Yemen. Such payments are permitted under Sharia law, the system of jurisprudence practised in many Islamic countries. Here\'s how it works:What is Sharia?Sharia is an Arabic term meaning \"the way\" or \"the correct path\". It embodies rules and principles derived from the Quran, the Islamic holy book that is regarded as the direct word of God, and the Hadith, which represent the sayings and actions of Prophet Muhammad. Sharia, thus, is taken to lay down how Muslims should conduct themselves in their personal lives, social and commercial dealings, and spiritual pursuits.The legal dimension of Sharia is based on interpretations by Islamic jurists through a process known as \'fiqh\'. These interpretations ensure the adaptability of precepts of the Sharia to evolving practical realities. So, while Sharia is not synonymous with Islamic law, the latter is derived from the Sharia based on fiqh. Given that interpretations stretch across time and geographies, there can be varying reckoning of Islamic laws based on the Sharia.</span></p><p><br></p><p><br></p>', 2, 'true', '1976-09-05', 'featured-image/1752582195-dd290dfadd.png', '2025-07-15 06:53:15', '2025-07-16 06:54:21'),
(62, NULL, 'Ea minima consequatu', 'ea-minima-consequatu', '<p>Mollitia voluptatem .</p><table><tbody><tr><td data-row=\"row-115u\">d</td><td data-row=\"row-115u\">1</td><td data-row=\"row-115u\">dwd</td></tr><tr><td data-row=\"row-glg8\">d</td><td data-row=\"row-glg8\">we </td><td data-row=\"row-glg8\">do you </td></tr><tr><td data-row=\"row-drxv\">d</td><td data-row=\"row-drxv\">dwelling </td><td data-row=\"row-drxv\">dawd</td></tr></tbody></table><p><br></p>', 2, 'true', '1981-02-03', 'featured-image/1752741692-0d41104f42.png', '2025-07-17 03:11:32', '2025-07-24 00:21:20');

-- --------------------------------------------------------

--
-- Table structure for table `blog_blog_category`
--

CREATE TABLE `blog_blog_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `blog_category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_blog_category`
--

INSERT INTO `blog_blog_category` (`id`, `blog_id`, `blog_category_id`, `created_at`, `updated_at`) VALUES
(38, 25, 8, NULL, NULL),
(39, 25, 9, NULL, NULL),
(42, 27, 6, NULL, NULL),
(43, 27, 7, NULL, NULL),
(44, 27, 8, NULL, NULL),
(45, 28, 6, NULL, NULL),
(46, 28, 9, NULL, NULL),
(47, 29, 6, NULL, NULL),
(48, 29, 8, NULL, NULL),
(50, 30, 6, NULL, NULL),
(51, 30, 7, NULL, NULL),
(52, 30, 9, NULL, NULL),
(53, 31, 6, NULL, NULL),
(54, 31, 8, NULL, NULL),
(55, 31, 9, NULL, NULL),
(56, 32, 6, NULL, NULL),
(57, 32, 9, NULL, NULL),
(58, 33, 6, NULL, NULL),
(59, 33, 9, NULL, NULL),
(60, 34, 7, NULL, NULL),
(61, 34, 8, NULL, NULL),
(62, 35, 8, NULL, NULL),
(63, 35, 9, NULL, NULL),
(64, 35, 6, NULL, NULL),
(65, 35, 7, NULL, NULL),
(66, 36, 7, NULL, NULL),
(67, 36, 9, NULL, NULL),
(68, 37, 8, NULL, NULL),
(69, 37, 9, NULL, NULL),
(70, 38, 7, NULL, NULL),
(71, 38, 8, NULL, NULL),
(72, 39, 7, NULL, NULL),
(73, 39, 8, NULL, NULL),
(74, 39, 9, NULL, NULL),
(75, 40, 7, NULL, NULL),
(76, 40, 9, NULL, NULL),
(77, 41, 8, NULL, NULL),
(78, 41, 9, NULL, NULL),
(79, 42, 7, NULL, NULL),
(80, 43, 7, NULL, NULL),
(81, 43, 8, NULL, NULL),
(82, 43, 9, NULL, NULL),
(83, 44, 7, NULL, NULL),
(84, 44, 8, NULL, NULL),
(85, 45, 9, NULL, NULL),
(86, 46, 8, NULL, NULL),
(87, 47, 7, NULL, NULL),
(88, 47, 8, NULL, NULL),
(89, 47, 9, NULL, NULL),
(92, 49, 7, NULL, NULL),
(96, 51, 7, NULL, NULL),
(97, 52, 7, NULL, NULL),
(98, 56, 7, NULL, NULL),
(99, 56, 8, NULL, NULL),
(100, 56, 9, NULL, NULL),
(101, 57, 7, NULL, NULL),
(102, 58, 7, NULL, NULL),
(103, 58, 8, NULL, NULL),
(104, 58, 11, NULL, NULL),
(105, 49, 11, NULL, NULL),
(106, 38, 11, NULL, NULL),
(107, 33, 11, NULL, NULL),
(108, 34, 11, NULL, NULL),
(109, 59, 6, NULL, NULL),
(110, 59, 7, NULL, NULL),
(111, 59, 8, NULL, NULL),
(112, 60, 8, NULL, NULL),
(116, 62, 8, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `user_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(6, 7, 'Travel', 'travel', '2025-01-10 09:51:28', '2025-01-10 09:51:28'),
(7, 8, 'Fashion', 'fashion', '2025-01-10 09:51:44', '2025-01-10 09:51:44'),
(8, 9, 'Lifestyle', 'lifestyle', '2025-01-10 09:51:58', '2025-01-10 09:51:58'),
(9, 9, 'News', 'news', '2025-01-10 09:52:22', '2025-01-10 09:52:22'),
(11, 10, 'Case Study', 'case-study', '2025-06-05 06:00:08', '2025-06-05 06:00:08');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `guest_id` int(11) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `blog_id`, `guest_id`, `ip`, `name`, `email`, `status`, `content`, `created_at`, `updated_at`) VALUES
(1, 26, NULL, NULL, 'pritam 1', 'pritam@gmail.com', 'pending', 'hello word hello word hello word hello word hello word hello word hello word hello word ', '2025-03-20 14:27:49', '2025-03-20 14:27:49'),
(2, 28, NULL, '', 'gopal', 'gopal@gmail.com', 'approved', 'Weki Meki was a South Korean girl group formed by Fantagio in 2017. The group consisted of eight members: Suyeon, Elly, Yoojung, Doyeon, Sei, Lua, Rina,', '2025-03-20 14:27:49', '2025-03-20 14:27:49'),
(3, 35, NULL, '', 'keval', 'keval@gmail@com', 'rejected', 'Weki Mek', '2025-03-20 14:29:46', '2025-03-20 14:29:46'),
(4, 26, NULL, NULL, 'pritam 1', 'pritam@gmail.com', 'pending', 'hello word hello word hello word hello word hello word hello word hello word hello word ', '2025-03-20 14:27:49', '2025-03-20 14:27:49'),
(5, 28, NULL, '', 'gopal', 'gopal@gmail.com', 'approved', 'Weki Meki was a South Korean girl group formed by Fantagio in 2017. The group consisted of eight members: Suyeon, Elly, Yoojung, Doyeon, Sei, Lua, Rina,', '2025-03-20 14:27:49', '2025-03-20 14:27:49'),
(6, 35, NULL, '', 'keval', 'keval@gmail@com', 'rejected', 'Weki Mek', '2025-03-20 14:29:46', '2025-03-20 14:29:46'),
(8, 28, NULL, '', 'gopal', 'gopal@gmail.com', 'approved', 'Weki Meki was a South Korean girl group formed by Fantagio in 2017. The group consisted of eight members: Suyeon, Elly, Yoojung, Doyeon, Sei, Lua, Rina,', '2025-03-20 14:27:49', '2025-03-20 14:27:49'),
(9, 35, NULL, '', 'keval', 'keval@gmail@com', 'rejected', 'Weki Mek', '2025-03-20 14:29:46', '2025-03-20 14:29:46'),
(10, 26, NULL, NULL, 'pritam 1', 'pritam@gmail.com', 'pending', 'hello word hello word hello word hello word hello word hello word hello word hello word ', '2025-03-20 14:27:49', '2025-03-20 14:27:49');

-- --------------------------------------------------------

--
-- Table structure for table `blog_promotions`
--

CREATE TABLE `blog_promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `default` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_promotions`
--

INSERT INTO `blog_promotions` (`id`, `image`, `link`, `default`, `created_at`, `updated_at`) VALUES
(1, 'http://127.0.0.1:8000/blog-promotion/17526465957aa40b851f.webp', 'https://www.wikipedia.org/', 'default', '2025-07-15 08:50:34', '2025-07-16 00:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `blog_related`
--

CREATE TABLE `blog_related` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `related` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`related`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_related`
--

INSERT INTO `blog_related` (`id`, `blog_id`, `related`, `created_at`, `updated_at`) VALUES
(1, 43, '\"[\\\"27\\\",\\\"28\\\",\\\"29\\\",\\\"35\\\"]\"', '2025-03-18 09:02:16', '2025-03-18 09:02:16'),
(2, 34, '\"[\\\"25\\\",\\\"26\\\",\\\"27\\\",\\\"28\\\"]\"', '2025-03-19 04:57:40', '2025-03-19 04:57:40'),
(3, 44, '\"[\\\"26\\\",\\\"27\\\",\\\"28\\\"]\"', '2025-03-20 05:57:16', '2025-03-20 05:57:16'),
(4, 45, '\"[\\\"26\\\",\\\"28\\\",\\\"30\\\",\\\"32\\\",\\\"33\\\",\\\"34\\\",\\\"35\\\",\\\"36\\\",\\\"37\\\",\\\"38\\\",\\\"41\\\",\\\"43\\\",\\\"44\\\"]\"', '2025-04-11 08:57:38', '2025-04-11 08:57:38'),
(5, 25, '\"[]\"', '2025-04-14 00:19:07', '2025-04-14 00:19:07'),
(6, 46, '\"[\\\"26\\\",\\\"29\\\",\\\"30\\\",\\\"32\\\",\\\"41\\\",\\\"44\\\"]\"', '2025-04-14 01:44:38', '2025-04-14 01:44:38'),
(7, 47, '\"[\\\"28\\\",\\\"30\\\",\\\"32\\\",\\\"36\\\",\\\"37\\\",\\\"40\\\",\\\"42\\\",\\\"43\\\",\\\"45\\\"]\"', '2025-04-17 03:21:05', '2025-04-17 03:21:05'),
(9, 49, '\"[\\\"26\\\",\\\"27\\\",\\\"30\\\",\\\"31\\\",\\\"34\\\",\\\"35\\\",\\\"36\\\",\\\"38\\\",\\\"39\\\",\\\"42\\\",\\\"43\\\",\\\"46\\\"]\"', '2025-05-23 04:57:03', '2025-05-23 04:57:03'),
(11, 51, '\"[\\\"26\\\",\\\"27\\\",\\\"29\\\",\\\"30\\\",\\\"31\\\",\\\"34\\\",\\\"36\\\",\\\"37\\\",\\\"38\\\",\\\"41\\\",\\\"43\\\",\\\"49\\\",\\\"50\\\"]\"', '2025-05-23 06:59:46', '2025-05-23 06:59:46'),
(12, 52, '\"[\\\"26\\\",\\\"27\\\",\\\"29\\\",\\\"30\\\",\\\"31\\\",\\\"34\\\",\\\"36\\\",\\\"37\\\",\\\"38\\\",\\\"41\\\",\\\"43\\\",\\\"49\\\",\\\"50\\\"]\"', '2025-05-23 07:00:09', '2025-05-23 07:00:09'),
(14, 56, '\"[\\\"26\\\",\\\"27\\\",\\\"29\\\",\\\"30\\\",\\\"32\\\",\\\"33\\\",\\\"37\\\",\\\"38\\\",\\\"39\\\",\\\"40\\\",\\\"43\\\",\\\"45\\\"]\"', '2025-05-31 01:09:23', '2025-05-31 01:09:23'),
(15, 57, '\"[\\\"27\\\",\\\"29\\\",\\\"44\\\",\\\"50\\\"]\"', '2025-05-31 03:30:46', '2025-05-31 03:30:46'),
(16, 58, '\"[\\\"27\\\",\\\"28\\\",\\\"30\\\",\\\"31\\\",\\\"32\\\",\\\"36\\\",\\\"38\\\",\\\"43\\\",\\\"44\\\",\\\"49\\\",\\\"52\\\",\\\"56\\\"]\"', '2025-05-31 04:10:38', '2025-05-31 04:10:38'),
(17, 38, '\"[]\"', '2025-06-05 06:22:56', '2025-06-05 06:22:56'),
(18, 33, '\"[]\"', '2025-06-05 06:23:08', '2025-06-05 06:23:08'),
(19, 59, '\"[\\\"26\\\",\\\"31\\\",\\\"32\\\"]\"', '2025-06-19 04:40:07', '2025-06-19 04:40:07'),
(20, 60, '\"[\\\"26\\\",\\\"27\\\",\\\"28\\\",\\\"29\\\",\\\"30\\\",\\\"31\\\",\\\"32\\\",\\\"34\\\",\\\"38\\\",\\\"40\\\",\\\"43\\\",\\\"45\\\",\\\"46\\\",\\\"51\\\",\\\"56\\\",\\\"58\\\"]\"', '2025-07-15 06:53:15', '2025-07-16 03:12:05'),
(22, 62, '\"[\\\"27\\\",\\\"28\\\",\\\"30\\\",\\\"33\\\",\\\"34\\\",\\\"35\\\",\\\"36\\\",\\\"37\\\",\\\"39\\\",\\\"40\\\",\\\"41\\\",\\\"42\\\",\\\"43\\\",\\\"44\\\",\\\"45\\\",\\\"47\\\",\\\"49\\\",\\\"52\\\",\\\"56\\\",\\\"57\\\"]\"', '2025-07-17 03:11:32', '2025-07-17 03:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `blog_seos`
--

CREATE TABLE `blog_seos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `json_ld` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_seos`
--

INSERT INTO `blog_seos` (`id`, `blog_id`, `title`, `description`, `keywords`, `json_ld`, `created_at`, `updated_at`) VALUES
(22, 25, 'Animi in adipisicin', 'Dolore quia nihil ex', 'Et aut possimus iur', '{\"@context\":\"https://schema.org\",\"@type\":\"BlogPosting\",\"headline\":\"Animi accusantium d\",\"image\":null,\"datePublished\":\"1985-11-04\",\"author\":{\"@type\":\"Person\",\"name\":\"Admin\"},\"publisher\":{\"@type\":\"Organization\",\"name\":\"Laravel\",\"logo\":{\"@type\":\"ImageObject\",\"url\":\"\"}},\"description\":\"Aut dolorum nemo vol.dwdawadwddawddawdawdawdadwawddawddawdawdawdawdawd// the hello world programconsole.log(\'Hello World\');&lt;!DOCTYPE html&gt;&lt;ht...\"}', '2025-01-13 09:54:26', '2025-04-14 00:26:22'),
(23, 26, 'Ullamco ipsum eligen', 'Amet amet obcaecat', 'Laborum voluptate cu', NULL, '2025-03-17 00:20:30', '2025-03-17 00:20:30'),
(24, 27, 'seo tital Suscipit id nostrum', 'seo desc Quasi qui fugiat ap', 'seo,keyword,Cupidatat esse provi', NULL, '2025-03-17 04:26:27', '2025-03-17 04:26:27'),
(25, 28, 'How To Visit Huemul Glacier From El Chalten, Patagonia', 'The Huemul glacier is an easy hike near the town of El Chalten in Patagonia, Argentina. Here&#039;s a guide for how to get there by car or bus!', 'How,To Visit Huem,ul Glacier From, El Chal,ten, Patagonia', NULL, '2025-03-17 04:56:40', '2025-03-17 04:56:40'),
(26, 29, 'Quia eveniet perfer', 'Amet similique dolo', 'Consectetur qui rem', NULL, '2025-03-17 04:57:44', '2025-03-17 04:57:44'),
(27, 30, 'Ad tempora vel in pr', 'Nesciunt ut nisi at', 'Laudantium et numqu', NULL, '2025-03-17 04:58:22', '2025-03-17 04:58:22'),
(28, 31, 'Ea incididunt sit s', 'Vel eu adipisicing c', 'Quia repellendus Vo', NULL, '2025-03-17 04:59:48', '2025-03-17 04:59:48'),
(29, 32, 'Inventore dolore fug', 'Assumenda enim offic', 'In rerum aspernatur', NULL, '2025-03-17 05:00:05', '2025-03-17 05:00:05'),
(30, 33, 'Nulla rerum voluptat', 'Aspernatur est quas', 'Sunt iste obcaecati', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Voluptas travel magni dolor\",\"datePublished\":\"1979-09-07\",\"dateModified\":\"2025-06-05T11:53:08+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\"},\"wordCount\":66,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742207438-2193a9169a.webp\",\"keywords\":[\"Sunt iste obcaecati\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\",\"url\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\",\"name\":\"Voluptas travel magni dolor\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742207438-2193a9169a.webp\",\"datePublished\":\"1979-09-07\",\"dateModified\":\"2025-06-05T11:53:08+00:00\",\"description\":\"Omnis accusamus irur.The island of Misool has some of the most amazing sights in the Raja Ampat archipelago, and because of its remoteness, it’s still...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1742207438-2193a9169a.webp\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742207438-2193a9169a.webp\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Voluptas travel magni dolor\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/voluptas-travel-magni-dolor\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-03-17 05:00:38', '2025-06-05 06:23:08'),
(31, 34, 'Sequi adipisci conse', 'Dolores est rerum n', 'Amet sint et labori', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Ex fashion nostrud qui ipsum\",\"datePublished\":\"1970-08-30\",\"dateModified\":\"2025-06-05T11:54:05+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\"},\"wordCount\":67,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208481-aba5dd3cf0.png\",\"keywords\":[\"Amet sint et labori\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\",\"url\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\",\"name\":\"Ex fashion nostrud qui ipsum\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208481-aba5dd3cf0.png\",\"datePublished\":\"1970-08-30\",\"dateModified\":\"2025-06-05T11:54:05+00:00\",\"description\":\"Reiciendis officia v.Small shifts can have a big impact. Deciding to mend our clothing, shop secondhand, or breathe new life into the clothes we alrea...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1742208481-aba5dd3cf0.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208481-aba5dd3cf0.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Ex fashion nostrud qui ipsum\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/ex-fashion-nostrud-qui-ipsum\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-03-17 05:18:01', '2025-06-05 06:24:05'),
(32, 35, 'Dolorem cumque et es', 'Excepturi perferendi', 'Ab consequuntur eaqu', NULL, '2025-03-17 05:19:02', '2025-03-17 05:19:02'),
(33, 36, 'Molestias duis amet', 'Veniam libero deser', 'Aut incididunt itaqu', NULL, '2025-03-17 05:20:15', '2025-03-17 05:20:15'),
(34, 37, 'Velit fugit quam mo', 'Sit aut cum odio cup', 'Blanditiis nostrum e', NULL, '2025-03-17 05:23:01', '2025-03-17 05:23:01'),
(35, 38, 'Deserunt est ea corr', 'Cumque odio eiusmod', 'Asperiores elit ips', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Incidunt lifestyle architecto\",\"datePublished\":\"2012-05-01\",\"dateModified\":\"2025-06-05T11:52:56+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto\"},\"wordCount\":194,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208837-143bc3f076.jpg\",\"keywords\":[\"Asperiores elit ips\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/incidunt-architecto#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto\",\"url\":\"http://127.0.0.1:8000/blog/incidunt-architecto\",\"name\":\"Incidunt lifestyle architecto\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208837-143bc3f076.jpg\",\"datePublished\":\"2012-05-01\",\"dateModified\":\"2025-06-05T11:52:56+00:00\",\"description\":\"Temporibus Nam dolor.Men’s&nbsp;Personal Growth Plan — Join our&nbsp;men’s&nbsp;community for workshops, group meetings, and personal development. Fin...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/incidunt-architecto\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1742208837-143bc3f076.jpg\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1742208837-143bc3f076.jpg\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/incidunt-architecto#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Incidunt lifestyle architecto\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/incidunt-architecto\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-03-17 05:23:57', '2025-06-05 06:22:56'),
(36, 39, 'Aut qui consequuntur', 'Quia voluptatibus ea', 'Dolor magni quia ame', NULL, '2025-03-17 05:25:30', '2025-03-17 05:25:30'),
(37, 40, 'Minus dolorem rerum', 'Excepteur sed est co', 'In esse voluptate n', NULL, '2025-03-17 05:29:21', '2025-03-17 05:29:21'),
(38, 41, 'Molestiae sunt sit b', 'Est adipisicing qui', 'Architecto deleniti', NULL, '2025-03-17 05:30:12', '2025-03-17 05:30:12'),
(39, 42, 'Ducimus voluptas ve', 'Inventore blanditiis', 'Eum dolores aut quas', NULL, '2025-03-17 05:30:52', '2025-03-17 05:30:52'),
(40, 43, 'Quos occaecat est qu', 'Adipisicing ipsum d', 'Enim error fugiat es', NULL, '2025-03-18 09:02:16', '2025-03-18 09:02:16'),
(41, 44, 'Dolores fugit est a', 'daw dawd ge', 'hello,two', NULL, '2025-03-20 05:57:16', '2025-03-20 05:57:16'),
(42, 45, 'Non aliquid aliquam', 'Qui natus qui veniam', 'Volu,ptatem,obcaecati', '{\"@context\":\"https://schema.org\",\"@type\":\"BlogPosting\",\"headline\":\"Quia quis tempora et\",\"image\":\"featured-image/1744381658-4938952d7c.png\",\"datePublished\":\"1998-07-20\",\"author\":{\"@type\":\"Person\",\"name\":\"Admin\"},\"publisher\":{\"@type\":\"Organization\",\"name\":\"Laravel\",\"logo\":{\"@type\":\"ImageObject\",\"url\":\"\"}},\"description\":\"Consectetur, volupta.\"}', '2025-04-11 08:57:38', '2025-04-11 08:57:38'),
(43, 46, 'Accusantium commodo', 'Voluptatem voluptate', 'Consectetur culpa re', '{\"@context\":\"https://schema.org\",\"@type\":\"BlogPosting\",\"headline\":\"Non fugit consequat\",\"image\":null,\"datePublished\":\"2021-01-12\",\"author\":{\"@type\":\"Person\",\"name\":\"Admin\"},\"publisher\":{\"@type\":\"Organization\",\"name\":\"Laravel\",\"logo\":{\"@type\":\"ImageObject\",\"url\":\"\"}},\"description\":\"Cupidatat dolore est.dawdadwdawdawdawdawd\"}', '2025-04-14 01:44:38', '2025-04-14 01:44:51'),
(44, 47, 'Deserunt cupidatat i', 'Consectetur impedit', 'Vol,uptat,esnesciunt', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/blog-test#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/99eacb5870f13268a65fa2041f172b44\"},\"headline\":\"blog test\",\"datePublished\":\"2024-03-09\",\"dateModified\":\"2025-04-30T14:47:54+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test\"},\"wordCount\":6,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1744879865-37b3342037.png\",\"keywords\":[\"Vol\",\"uptat\",\"esnesciunt\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/blog-test#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/blog-test\",\"url\":\"http://127.0.0.1:8000/blog/blog-test\",\"name\":\"blog test\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1744879865-37b3342037.png\",\"datePublished\":\"2024-03-09\",\"dateModified\":\"2025-04-30T14:47:54+00:00\",\"description\":\"Et sint sed Nam a se.\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-test#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/blog-test\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/blog-test#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1744879865-37b3342037.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1744879865-37b3342037.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/blog-test#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"blog test\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"Laravel\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"Laravel\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/99eacb5870f13268a65fa2041f172b44\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/99eacb5870f13268a65fa2041f172b44?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/99eacb5870f13268a65fa2041f172b44?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/pritam-makwana\"}]}', '2025-04-17 03:21:05', '2025-04-30 09:17:54'),
(46, 49, 'At ut maiores omnis', 'Dicta voluptatem eni', 'Sint qui aut in ali', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Est magni ut est ip\",\"datePublished\":\"2020-06-26\",\"dateModified\":\"2025-06-05T11:52:41+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\"},\"wordCount\":57,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1747996023-8cdf8c0219.jpg\",\"keywords\":[\"Sint qui aut in ali\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\",\"url\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\",\"name\":\"Est magni ut est ip\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1747996023-8cdf8c0219.jpg\",\"datePublished\":\"2020-06-26\",\"dateModified\":\"2025-06-05T11:52:41+00:00\",\"description\":\"https://www.w3schools.com/tags/mov_bbb.mp4&lt;video width=\\\"400\\\" controls&gt;  &lt;source src=\\\"https://www.w3schools.com/tags/mov_bbb.mp4\\\" type=\\\"video/...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1747996023-8cdf8c0219.jpg\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1747996023-8cdf8c0219.jpg\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Est magni ut est ip\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/est-magni-ut-est-ip\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-05-23 04:57:03', '2025-06-05 06:22:41'),
(48, 51, 'Dolorum neque sed es', 'Quae ea consequatur', 'Culpa culpa cumque v', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Et sequi nisi ipsa\",\"datePublished\":\"1998-01-24\",\"dateModified\":\"2025-05-23T12:29:46+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa\"},\"wordCount\":3,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003386-a8c7aa1058.png\",\"keywords\":[\"Culpa culpa cumque v\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa\",\"url\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa\",\"name\":\"Et sequi nisi ipsa\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003386-a8c7aa1058.png\",\"datePublished\":\"1998-01-24\",\"dateModified\":\"2025-05-23T12:29:46+00:00\",\"description\":\"Cum adipisicing volu.\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1748003386-a8c7aa1058.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003386-a8c7aa1058.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/et-sequi-nisi-ipsa#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Et sequi nisi ipsa\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"Laravel\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"Laravel\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"}]}', '2025-05-23 06:59:46', '2025-05-23 06:59:46'),
(49, 52, 'Dolorum neque sed es', 'Quae ea consequatur', 'Culpa culpa cumque v', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Edwdwa adwt sequi nisi ipsa\",\"datePublished\":\"1998-01-24\",\"dateModified\":\"2025-05-23T12:30:09+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa\"},\"wordCount\":3,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003409-e74f0610a6.png\",\"keywords\":[\"Culpa culpa cumque v\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa\",\"url\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa\",\"name\":\"Edwdwa adwt sequi nisi ipsa\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003409-e74f0610a6.png\",\"datePublished\":\"1998-01-24\",\"dateModified\":\"2025-05-23T12:30:09+00:00\",\"description\":\"Cum adipisicing volu.\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1748003409-e74f0610a6.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748003409-e74f0610a6.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/edwdwa-adwt-sequi-nisi-ipsa#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Edwdwa adwt sequi nisi ipsa\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"Laravel\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"Laravel\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"}]}', '2025-05-23 07:00:09', '2025-05-23 07:00:09'),
(53, 56, 'Neque quis ex deleni', 'Quasi rerum velit do', 'Dicta non facere fug', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Bolg one test Qui dolorum nihil ni\",\"datePublished\":\"1972-03-04\",\"dateModified\":\"2025-05-31T06:39:48+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\"},\"wordCount\":111,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748673562-b79358832c.jpg\",\"keywords\":[\"Dicta non facere fug\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\",\"url\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\",\"name\":\"Bolg one test Qui dolorum nihil ni\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748673562-b79358832c.jpg\",\"datePublished\":\"1972-03-04\",\"dateModified\":\"2025-05-31T06:39:48+00:00\",\"description\":\"heading 1 oneheading 1 2 one100+ articles ...&nbsp;Wikipedia&nbsp;is hosted by the Wikimedia Foundation, a non-profit organization that also hosts a r...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1748673562-b79358832c.jpg\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748673562-b79358832c.jpg\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Bolg one test Qui dolorum nihil ni\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/bolg-test-qui-dolorum-nihil-ni\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-05-31 01:09:22', '2025-05-31 01:09:48'),
(54, 57, 'Consectetur omnis u', 'Sunt est tempora ill', 'Voluptate ut nisi il', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Et ad lorem porro el\",\"datePublished\":\"2009-03-23\",\"dateModified\":\"2025-05-31T09:34:22+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\"},\"wordCount\":26,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748682046-d5b7cac8af.jpg\",\"keywords\":[\"Voluptate ut nisi il\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\",\"url\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\",\"name\":\"Et ad lorem porro el\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748682046-d5b7cac8af.jpg\",\"datePublished\":\"2009-03-23\",\"dateModified\":\"2025-05-31T09:34:22+00:00\",\"description\":\"dawdawdawdPlainBashC++C#CSSDiffHTML/XMLJavaJavaScriptMarkdownPHPPythonRubySQL&lt;?php$txt = \\\"PHP\\\";echo \\\"I love $txt!\\\";?&gt;dawdawdPlainBashC++C#CSSDif...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1748682046-d5b7cac8af.jpg\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748682046-d5b7cac8af.jpg\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Et ad lorem porro el\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/et-ad-lorem-porro-el\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-05-31 03:30:46', '2025-05-31 04:04:22');
INSERT INTO `blog_seos` (`id`, `blog_id`, `title`, `description`, `keywords`, `json_ld`, `created_at`, `updated_at`) VALUES
(55, 58, 'Quas quaerat ex inci', 'Culpa perspiciatis', 'Est at aut qui moles', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Assumenda occaecat a\",\"datePublished\":\"2000-01-10\",\"dateModified\":\"2025-06-05T11:43:35+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\"},\"wordCount\":52,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748684438-bbd1905be0.png\",\"keywords\":[\"Est at aut qui moles\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\",\"url\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\",\"name\":\"Assumenda occaecat a\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748684438-bbd1905be0.png\",\"datePublished\":\"2000-01-10\",\"dateModified\":\"2025-06-05T11:43:35+00:00\",\"description\":\"Voluptatem dolor num.dawPlainBashC++C#CSSDiffHTML/XMLJavaJavaScriptMarkdownPHPPythonRubySQL&lt;?php$txt = \\\"PHP\\\";echo \\\"I love $txt!\\\";?&gt;PlainBashC++C...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1748684438-bbd1905be0.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1748684438-bbd1905be0.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Assumenda occaecat a\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/assumenda-occaecat-a\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-05-31 04:10:38', '2025-06-05 06:13:35'),
(56, 59, '1Ea aute quia molesti', 'dawd', 'dawd,dawd,,dawd', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Blog Heading\",\"datePublished\":\"2025-07-01\",\"dateModified\":\"2025-07-16T08:45:37+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading\"},\"wordCount\":2529,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1750327807-48c2b4be9c.png\",\"keywords\":[\"dawd\",\"dawd\",\"\",\"dawd\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/blog-heading#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/blog-heading\",\"url\":\"http://127.0.0.1:8000/blog/blog-heading\",\"name\":\"Blog Heading\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1750327807-48c2b4be9c.png\",\"datePublished\":\"2025-07-01\",\"dateModified\":\"2025-07-16T08:45:37+00:00\",\"description\":\"Heading 1a grande école in the graduate engineering school of Paris-Saclay University, Franceh2a grande école in the graduate engineering school of Pa...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/blog-heading\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1750327807-48c2b4be9c.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1750327807-48c2b4be9c.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/blog-heading#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Blog Heading\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/blog-heading\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-06-19 04:40:07', '2025-07-16 03:15:37'),
(57, 60, 'Assumenda repellendu', 'Et excepteur eaque a', 'Corrupti optio del', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Cumque occaecat dolo\",\"datePublished\":\"1976-09-05\",\"dateModified\":\"2025-07-16T08:45:02+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\"},\"wordCount\":4800,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752582195-dd290dfadd.png\",\"keywords\":[\"Corrupti optio del\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\",\"url\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\",\"name\":\"Cumque occaecat dolo\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752582195-dd290dfadd.png\",\"datePublished\":\"1976-09-05\",\"dateModified\":\"2025-07-16T08:45:02+00:00\",\"description\":\"Ab nihil error exerc.dawdawdawdawdawdddwadwdawYemen has stayed the execution of nurse Nimisha Priya in a murder case, with hope resting on the kin of...\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1752582195-dd290dfadd.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752582195-dd290dfadd.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Cumque occaecat dolo\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/cumque-occaecat-dolo\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-07-15 06:53:15', '2025-07-16 03:15:02'),
(59, 62, 'Ut nobis inventore o', 'Tempora voluptas con', 'Maiores adipisci exc', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Article\",\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#article\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu\"},\"author\":{\"name\":\"CodeHunger Pvt. Ltd.\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\"},\"headline\":\"Ea minima consequatu\",\"datePublished\":\"1981-02-03\",\"dateModified\":\"2025-07-17T08:41:32+00:00\",\"mainEntityOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu\"},\"wordCount\":8,\"commentCount\":0,\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752741692-0d41104f42.png\",\"keywords\":[\"Maiores adipisci exc\"],\"articleSection\":[\"Web Development\"],\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"CommentAction\",\"name\":\"Comment\",\"target\":[\"http://127.0.0.1:8000/blog/ea-minima-consequatu#respond\"]}]},{\"@type\":\"WebPage\",\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu\",\"url\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu\",\"name\":\"Ea minima consequatu\",\"isPartOf\":{\"@id\":\"http://127.0.0.1:8000/#website\"},\"primaryImageOfPage\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#primaryimage\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#primaryimage\"},\"thumbnailUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752741692-0d41104f42.png\",\"datePublished\":\"1981-02-03\",\"dateModified\":\"2025-07-17T08:41:32+00:00\",\"description\":\"Mollitia voluptatem .d1dwddwe do you ddwelling dawd\",\"breadcrumb\":{\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#breadcrumb\"},\"inLanguage\":\"en-US\",\"potentialAction\":[{\"@type\":\"ReadAction\",\"target\":[\"http://127.0.0.1:8000/blog/ea-minima-consequatu\"]}]},{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#primaryimage\",\"url\":\"http://127.0.0.1:8000/storage/featured-image/1752741692-0d41104f42.png\",\"contentUrl\":\"http://127.0.0.1:8000/storage/featured-image/1752741692-0d41104f42.png\",\"width\":1200,\"height\":627,\"caption\":\"Blog featured image\"},{\"@type\":\"BreadcrumbList\",\"@id\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Home\",\"item\":\"http://127.0.0.1:8000//\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Ea minima consequatu\"}]},{\"@type\":\"WebSite\",\"@id\":\"http://127.0.0.1:8000/#website\",\"url\":\"http://127.0.0.1:8000/\",\"name\":\"Laravel\",\"description\":\"Website and Application Developement Company\",\"publisher\":{\"@id\":\"http://127.0.0.1:8000/#organization\"},\"potentialAction\":[{\"@type\":\"SearchAction\",\"target\":{\"@type\":\"EntryPoint\",\"urlTemplate\":\"http://127.0.0.1:8000/?s={search_term_string}\"},\"query-input\":\"required name=search_term_string\"}],\"inLanguage\":\"en-US\"},{\"@type\":\"Organization\",\"@id\":\"http://127.0.0.1:8000/#organization\",\"name\":\"CodeHunger Private Limited\",\"url\":\"http://127.0.0.1:8000/\",\"logo\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\",\"url\":\"http://127.0.0.1:8000/logo.png\",\"contentUrl\":\"http://127.0.0.1:8000/logo.png\",\"width\":512,\"height\":512,\"caption\":\"http://127.0.0.1:8000/blog/ea-minima-consequatu\"},\"image\":{\"@id\":\"http://127.0.0.1:8000/#/schema/logo/image/\"},\"sameAs\":[\"https://www.facebook.com/codehunger\",\"https://twitter.com/codehunger2\",\"https://www.instagram.com/code_hunger/?hl=en\",\"https://www.youtube.com/codehunger\"],\"contactPoint\":[{\"@type\":\"ContactPoint\",\"telephone\":\"+91-9470759951\",\"contactType\":\"Customer Service\",\"areaServed\":\"IN\",\"availableLanguage\":[\"English\",\"Hindi\"]}]},{\"@type\":\"Person\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/64e1b8d34f425d19e1ee2ea7236d3028\",\"name\":\"CodeHunger Pvt. Ltd.\",\"image\":{\"@type\":\"ImageObject\",\"inLanguage\":\"en-US\",\"@id\":\"http://127.0.0.1:8000/#/schema/person/image/\",\"url\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"contentUrl\":\"https://secure.gravatar.com/avatar/64e1b8d34f425d19e1ee2ea7236d3028?s=96&d=mm&r=g\",\"caption\":\"CodeHunger Pvt. Ltd.\"},\"url\":\"http://127.0.0.1:8000/author/admin\"},{\"@type\":\"Service\",\"name\":\"Website and Mobile App Development\",\"provider\":{\"@type\":\"Organization\",\"name\":\"CodeHunger Pvt. Ltd.\",\"url\":\"https://www.codehunger.in/\"},\"serviceType\":\"Custom Web Development, Android App Development, iOS App Development\",\"areaServed\":{\"@type\":\"Country\",\"name\":[\"India\",\"USA\",\"UK\"]},\"offers\":{\"@type\":\"Offer\",\"priceCurrency\":\"USD\",\"price\":\"$100\",\"url\":\"https://www.codehunger.in/contact\",\"description\":\"Starting from $100 for portfolio websites, custom quotes for advanced solutions.\"}}]}', '2025-07-17 03:11:32', '2025-07-17 03:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `blog_wise_promotions`
--

CREATE TABLE `blog_wise_promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `promotion_image` varchar(255) DEFAULT NULL,
  `promotion_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_wise_promotions`
--

INSERT INTO `blog_wise_promotions` (`id`, `blog_id`, `promotion_image`, `promotion_link`, `created_at`, `updated_at`) VALUES
(2, 60, 'http://127.0.0.1:8000/blog-wise-promotion/17526553258c4479d505.jpg', 'https://www.codehunger.in/', '2025-07-16 03:12:05', '2025-07-16 03:12:05'),
(3, 59, NULL, NULL, '2025-07-16 03:15:37', '2025-07-16 03:15:37'),
(4, 62, NULL, 'https://www.xesynim.us', '2025-07-17 03:11:32', '2025-07-17 03:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `contact_infos`
--

CREATE TABLE `contact_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `msg_subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_infos`
--

INSERT INTO `contact_infos` (`id`, `name`, `email`, `phone_number`, `msg_subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Aurora Douglas', 'kewuzi@mailinator.com', '1 (642) 721-3422', 'Join-Codehunger', 'Lorem impedit esse', '2024-09-09 03:27:04', '2024-09-09 03:27:04'),
(2, 'Aurora Douglas', 'kewuzi@mailinator.com', '1 642 721 3422', 'Join-Codehunger', 'Lorem impedit esse', '2024-09-09 03:27:46', '2024-09-09 03:27:46'),
(3, 'Aurora Douglas', 'kewuzi@mailinator.com', '642 721 3422', 'Join-Codehunger', 'Lorem impedit esse', '2024-09-09 03:28:01', '2024-09-09 03:28:01'),
(4, 'Christen Dunlap', 'tuwal@mailinator.com', '1 (199) 353-4919', 'Enquiry', 'Dignissimos sint est', '2024-09-09 03:31:53', '2024-09-09 03:31:53'),
(5, 'Christopher Jenkins', 'nakomejoh@mailinator.com', '1 (533) 273-8817', 'Enquiry', 'Tempore irure odit', '2024-09-09 03:34:21', '2024-09-09 03:34:21'),
(6, 'Dara Cervantes', 'cokiqoc@mailinator.com', '1 (721) 385-5696', 'Enquiry', 'Cum eius dolorem vol', '2024-09-09 03:45:23', '2024-09-09 03:45:23'),
(7, 'Nigel Oneil', 'dufutifuhy@mailinator.com', '1 (805) 417-2913', 'Enquiry', 'Minim facilis dicta', '2024-09-09 03:47:21', '2024-09-09 03:47:21'),
(8, 'Ariana Rocha', 'zubehi@mailinator.com', '1 (805) 904-8294', 'Enquiry', 'Magna dolorem maxime', '2024-09-09 03:49:36', '2024-09-09 03:49:36'),
(9, 'Hasad Wolfe', 'pritamcodehanger22@gmail.com', '1 (455) 968-4877', 'Enquiry', 'Voluptas et commodo', '2024-09-09 03:56:34', '2024-09-09 03:56:34'),
(10, 'Mercedes Webster', 'pritammakwana97241@gmail.com', '1 (529) 758-9427', 'Join-Codehunger', 'Sed Nam aut quis fac', '2024-09-09 03:58:44', '2024-09-09 03:58:44'),
(11, 'Jaime Riggs', 'pritammakwana97241@gmail.com', '1 (852) 642-6653', 'Enquiry', 'Anim molestiae digni', '2024-09-09 04:04:29', '2024-09-09 04:04:29'),
(12, 'Althea Witt', 'pritammakwana97241@gmail.com', '1 (294) 386-4265', 'Join-Codehunger', 'Eaque ea esse nemo', '2024-09-11 00:46:45', '2024-09-11 00:46:45'),
(13, 'Lewis Fuller', 'ziteqe@mailinator.com', '1 (225) 372-3859', 'Enquiry', 'Tempore voluptate a', '2025-04-22 08:56:26', '2025-04-22 08:56:26');

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `requirements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`requirements`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `name`, `phone`, `email`, `requirements`, `created_at`, `updated_at`) VALUES
(1, '', '', 'pritamcodehanger22@gmail.com', '{\"email\":\"pritamcodehanger22@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-04 00:20:43', '2024-09-04 00:20:43'),
(2, '', '', 'pritamcodehanger221@gmail.com', '{\"email\":\"pritamcodehanger221@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-04 00:26:18', '2024-09-04 00:26:18'),
(3, '', '', 'pritam11-31-210@gmail.com', '{\"email\":\"pritam11-31-210@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-04 00:31:32', '2024-09-04 00:31:32'),
(4, '', '', 'pritam11-51-060@gmail.com', '{\"email\":\"pritam11-51-060@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-04 00:51:25', '2024-09-04 00:51:25'),
(5, '', '', 'pritam12-43-060@gmail.com', '{\"email\":\"pritam12-43-060@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:26:16', '2024-09-05 07:26:16'),
(6, '', '', 'pritam12-58-350@gmail.com', '{\"email\":\"pritam12-58-350@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:28:42', '2024-09-05 07:28:42'),
(7, '', '', 'pritam13-01-150@gmail.com', '{\"email\":\"pritam13-01-150@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:31:29', '2024-09-05 07:31:29'),
(8, '', '', 'pritam13-20-080@gmail.com', '{\"email\":\"pritam13-20-080@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:50:16', '2024-09-05 07:50:16'),
(9, '', '', 'pritam13-20-560@gmail.com', '{\"email\":\"pritam13-20-560@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:51:03', '2024-09-05 07:51:03'),
(10, '', '', 'pritam13-23-280@gmail.com', '{\"email\":\"pritam13-23-280@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:53:34', '2024-09-05 07:53:34'),
(11, '', '', 'pritam13-25-020@gmail.com', '{\"email\":\"pritam13-25-020@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 07:55:09', '2024-09-05 07:55:09'),
(12, '', '', 'pritam13-30-120@gmail.com', '{\"email\":\"pritam13-30-120@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:00:18', '2024-09-05 08:00:18'),
(13, '', '', 'pritam13-31-240@gmail.com', '{\"email\":\"pritam13-31-240@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:01:30', '2024-09-05 08:01:30'),
(14, '', '', 'pritam13-33-500@gmail.com', '{\"email\":\"pritam13-33-500@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:03:57', '2024-09-05 08:03:57'),
(15, '', '', 'pritam13-35-460@gmail.com', '{\"email\":\"pritam13-35-460@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:05:53', '2024-09-05 08:05:53'),
(16, '', '', NULL, '{\"email\":null,\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:06:13', '2024-09-05 08:06:13'),
(17, '', '', 'pritam13-36-570@gmail.com', '{\"email\":\"pritam13-36-570@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:07:07', '2024-09-05 08:07:07'),
(18, '', '', 'pritam13-39-260@gmail.com', '{\"email\":\"pritam13-39-260@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:09:32', '2024-09-05 08:09:32'),
(19, '', '', 'pritam13-40-530@gmail.com', '{\"email\":\"pritam13-40-530@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:11:00', '2024-09-05 08:11:00'),
(20, '', '', 'pritam13-41-440@gmail.com', '{\"email\":\"pritam13-41-440@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:11:52', '2024-09-05 08:11:52'),
(21, '', '', 'pritamcodehanger22@gmail.com', '{\"email\":\"pritamcodehanger22@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:17:22', '2024-09-05 08:17:22'),
(22, '', '', 'pritamcodehanger22@gmail.com', '{\"email\":\"pritamcodehanger22@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:19:51', '2024-09-05 08:19:51'),
(23, '', '', 'gopal@gmail.com', '{\"email\":\"gopal@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:23:05', '2024-09-05 08:23:05'),
(24, '', '', 'pritam13-56-460@gmail.com', '{\"email\":\"pritam13-56-460@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:26:52', '2024-09-05 08:26:52'),
(25, '', '', 'pritam14-20-330@gmail.com', '{\"email\":\"pritam14-20-330@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:50:40', '2024-09-05 08:50:40'),
(26, '', '', 'pritam14-22-490@gmail.com', '{\"email\":\"pritam14-22-490@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:52:56', '2024-09-05 08:52:56'),
(27, '', '', 'pritam14-24-030@gmail.com', '{\"email\":\"pritam14-24-030@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:54:09', '2024-09-05 08:54:09'),
(28, '', '', 'pritam14-26-210@gmail.com', '{\"email\":\"pritam14-26-210@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:56:28', '2024-09-05 08:56:28'),
(29, '', '', 'gopal@gmail.com', '{\"email\":\"gopal@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-05 08:59:03', '2024-09-05 08:59:03'),
(30, '', '', 'pritam05-39-410@gmail.com', '{\"email\":\"pritam05-39-410@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:10:16', '2024-09-06 00:10:16'),
(31, '', '', 'pritam05-41-450@gmail.com', '{\"email\":\"pritam05-41-450@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:11:53', '2024-09-06 00:11:53'),
(32, '', '', 'pritam05-42-500@gmail.com', '{\"email\":\"pritam05-42-500@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:12:58', '2024-09-06 00:12:58'),
(33, '', '', 'pritam05-43-510@gmail.com', '{\"email\":\"pritam05-43-510@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:14:00', '2024-09-06 00:14:00'),
(34, '', '', 'pritam05-44-580@gmail.com', '{\"email\":\"pritam05-44-580@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:15:06', '2024-09-06 00:15:06'),
(35, '', '', 'pritam05-47-140@gmail.com', '{\"email\":\"pritam05-47-140@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:17:33', '2024-09-06 00:17:33'),
(36, '', '', 'pritam05-50-120@gmail.com', '{\"email\":\"pritam05-50-120@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:20:21', '2024-09-06 00:20:21'),
(37, '', '', 'pritam05-51-520@gmail.com', '{\"email\":\"pritam05-51-520@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:21:59', '2024-09-06 00:21:59'),
(38, '', '', 'pritam05-53-410@gmail.com', '{\"email\":\"pritam05-53-410@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:24:02', '2024-09-06 00:24:02'),
(39, '', '', 'pritam05-55-540@gmail.com', '{\"email\":\"pritam05-55-540@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:26:01', '2024-09-06 00:26:01'),
(40, '', '', 'pritam05-58-060@gmail.com', '{\"email\":\"pritam05-58-060@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:28:19', '2024-09-06 00:28:19'),
(41, '', '', 'pritam05-59-190@gmail.com', '{\"email\":\"pritam05-59-190@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:29:26', '2024-09-06 00:29:26'),
(42, '', '', 'pritam06-01-330@gmail.com', '{\"email\":\"pritam06-01-330@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:31:39', '2024-09-06 00:31:39'),
(43, '', '', 'pritam06-04-020@gmail.com', '{\"email\":\"pritam06-04-020@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:34:08', '2024-09-06 00:34:08'),
(44, '', '', 'pritam06-04-450@gmail.com', '{\"email\":\"pritam06-04-450@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:34:58', '2024-09-06 00:34:58'),
(45, '', '', 'pritam06-15-560@gmail.com', '{\"email\":\"pritam06-15-560@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:46:08', '2024-09-06 00:46:08'),
(46, '', '', 'pritam06-29-110@gmail.com', '{\"email\":\"pritam06-29-110@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 00:59:20', '2024-09-06 00:59:20'),
(47, '', '', 'pritam', '{\"email\":\"pritam\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 01:01:20', '2024-09-06 01:01:20'),
(48, '', '', 'pritamcodehanger22@gmail.com', '{\"email\":\"pritamcodehanger22@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-06 01:01:56', '2024-09-06 01:01:56'),
(49, 'gopal makwana', '2424242424', 'gopal@gmail.com', '{\"Need developing:\":\"Android Application\",\"Need Android:\":\"Restaurant\",\"Technical knowledge:\":\"Yes, (I know about hosting,domain)\",\"Budget:\":\"Less than \\u20b950K\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":\"gopal@gmail.com\"}', '2024-09-09 00:24:33', '2024-09-09 00:24:33'),
(50, '', '', NULL, '{\"email\":null,\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 00:30:39', '2024-09-09 00:30:39'),
(51, 'gopal makwana', '2424242424', NULL, '{\"Need developing:\":\"Revamp your website\",\"Provide Details\":\"q\",\"Technical knowledge:\":\"Yes, (I know about hosting,domain)\",\"Budget:\":\"\\u20b950K - \\u20b999K\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":null}', '2024-09-09 00:41:08', '2024-09-09 00:41:08'),
(52, '', '', 'pritamcodehanger22@gmail.com', '{\"email\":\"pritamcodehanger22@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 00:48:28', '2024-09-09 00:48:28'),
(53, '', '', 'admin@restauranthub.eu', '{\"email\":\"admin@restauranthub.eu\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 00:55:32', '2024-09-09 00:55:32'),
(54, 'gopal makwana', '2424242424', 'admin@swan.com', '{\"Need developing:\":\"Revamp your website\",\"Provide Details\":\"wqdswa\",\"Technical knowledge:\":\"Yes, (I know about hosting,domain)\",\"Budget:\":\"\\u20b92.5 - \\u20b94.9 Lakhs\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":\"admin@swan.com\"}', '2024-09-09 00:58:17', '2024-09-09 00:58:17'),
(55, 'apple i 30', '2424242424', NULL, '{\"Need developing:\":\"A new website\",\"Need Website:\":\"Cab Booking\",\"Need Cab Booking:\":\"Create own from scratch\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b910 - \\u20b924.9 Lakhs\",\"name\":\"apple i 30\",\"phone\":\"2424242424\",\"email\":null}', '2024-09-09 00:59:44', '2024-09-09 00:59:44'),
(56, 'gopal makwana', '2424242424', NULL, '{\"Need developing:\":\"A new website\",\"Need Website:\":\"Restaurant\",\"Need Retaurant:\":\"Create own from scratch\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b910 - \\u20b924.9 Lakhs\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":null}', '2024-09-09 01:01:21', '2024-09-09 01:01:21'),
(57, 'gopal makwana', '2424242424', NULL, '{\"Need developing:\":\"Android Application\",\"Need Android:\":\"Dating\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b950K - \\u20b999K\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":null}', '2024-09-09 01:04:57', '2024-09-09 01:04:57'),
(58, 'gopal makwana', '2424242424', NULL, '{\"Need developing:\":\"Android Application\",\"Need Android:\":\"Cab Booking\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b95 - \\u20b99.9 Lakhs\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":null}', '2024-09-09 01:06:48', '2024-09-09 01:06:48'),
(59, 'gopal makwana', '2424242424', 'pritam@codehunger.in', '{\"Need developing:\":\"Android Application\",\"Need Android:\":\"Cab Booking\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b95 - \\u20b99.9 Lakhs\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":\"pritam@codehunger.in\"}', '2024-09-09 01:07:42', '2024-09-09 01:07:42'),
(60, 'gopal makwana', '2424242424', 'pritam@codehunger.in', '{\"Need developing:\":\"A new website\",\"Need Website:\":\"Restaurant\",\"Need Retaurant:\":\"Pre Made Software\",\"Technical knowledge:\":\"No\",\"Budget:\":\"\\u20b950K - \\u20b999K\",\"name\":\"gopal makwana\",\"phone\":\"2424242424\",\"email\":\"pritam@codehunger.in\"}', '2024-09-09 03:28:44', '2024-09-09 03:28:44'),
(61, '', '', 'pritam@codehunger.in', '{\"email\":\"pritam@codehunger.in\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 03:30:31', '2024-09-09 03:30:31'),
(62, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:06:54', '2024-09-09 04:06:54'),
(63, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:08:39', '2024-09-09 04:08:39'),
(64, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:09:48', '2024-09-09 04:09:48'),
(65, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:15:23', '2024-09-09 04:15:23'),
(66, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:19:41', '2024-09-09 04:19:41'),
(67, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-09 04:22:11', '2024-09-09 04:22:11'),
(68, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-11 00:18:29', '2024-09-11 00:18:29'),
(69, '', '', 'pritammakwana97241@gmail.com', '{\"email\":\"pritammakwana97241@gmail.com\",\"requirement\":\"Subscribe to get free quote\"}', '2024-09-11 00:42:09', '2024-09-11 00:42:09'),
(70, 'pratik Makwana', '2424242424', 'pritammakwana97241@gmail.com', '{\"Need developing:\":\"Android Application\",\"Need Android:\":\"Dating\",\"Technical knowledge:\":\"Yes, (I know about hosting,domain)\",\"Budget:\":\"Less than \\u20b950K\",\"name\":\"pratik Makwana\",\"phone\":\"2424242424\",\"email\":\"pritammakwana97241@gmail.com\"}', '2024-09-11 00:45:13', '2024-09-11 00:45:13');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(10, '2022_07_16_043456_create_contact_infos_table', 1),
(11, '2023_09_17_093503_create_leads_table', 1),
(16, '2024_07_17_090010_create_admins_table', 2),
(17, '2024_07_17_120827_create_products_table', 2),
(18, '2024_07_17_152948_create_screenshots_table', 2),
(19, '2024_08_30_095253_modify_products_table', 3),
(20, '2024_12_30_065432_create_roles_table', 4),
(21, '2024_12_30_065506_create_role_permissions_table', 4),
(22, '2024_12_31_060338_add_role_id_to_admins_table', 5),
(23, '2024_12_31_133919_create_plans_table', 6),
(24, '2024_12_31_135422_create_plan_features_table', 6),
(25, '2025_01_10_122636_create_users_table', 7),
(26, '2025_01_10_135845_create_blogs_table', 8),
(27, '2025_01_10_140227_create_blog_categories_table', 8),
(28, '2025_01_10_140453_create_blog_blog_category_table', 8),
(29, '2025_01_10_141016_create_blog_comments_table', 8),
(30, '2025_01_10_141405_create_blog_seos_table', 8),
(31, '2025_03_18_140148_create_blog_related_table', 9),
(32, '2025_03_19_115009_add_views_to_blogs_table', 10),
(34, '2025_03_20_133655_add_ip_to_blog_comments_table', 11),
(35, '2025_04_11_135702_add_json_ld_to_blog_seos_table', 12),
(37, '2025_05_12_132208_create_product_enquiries_table', 13),
(39, '2025_05_13_062017_create_plan_enquiries_table', 14),
(40, '2025_07_14_065132_add_columns_to_admins_table', 15),
(41, '2025_07_15_140955_create_blog_promotions_table', 16),
(42, '2025_07_16_064435_create_blog_wise_promotions_table', 17);

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `billing_cycle_status` enum('monthly','yearly') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `description`, `price`, `billing_cycle_status`, `created_at`, `updated_at`) VALUES
(5, 'IT Consultancy', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(115, 123, 154);\">Expert IT Consultancy Services | Strategic Technology Solutions for Businesses | Tailored IT Consulting, Digital Transformation, Cloud Services, Cybersecurity, and IT Infrastructure Management | Empowering Global Enterprises with Innovative IT Strategies</span></p>', 3000.00, 'monthly', '2025-01-08 07:48:01', '2025-01-08 07:48:09'),
(6, 'Digital Marketing', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(115, 123, 154);\">Results-Driven Digital Marketing Services | SEO, SEM, Social Media Marketing, Content Marketing, and PPC | Boost Online Visibility, Drive Traffic, and Increase Conversions with Targeted Strategies for Global Success</span></p>', 20000.00, 'yearly', '2025-01-08 07:49:07', '2025-01-08 07:49:07'),
(7, 'eCommerce Development', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(115, 123, 154);\">Expert eCommerce Development Services | Custom Online Store Solutions, Platform Integration, Payment Gateway Setup, and UX Design | Scalable, Secure, and High-Converting eCommerce Solutions for Global Businesses.</span></p>', 500.00, 'monthly', '2025-01-08 07:49:32', '2025-01-08 07:49:32'),
(8, 'Mobile App Development', '<p><span style=\"background-color: rgb(255, 255, 255); color: rgb(115, 123, 154);\">Top-Tier Mobile App Development Services | Custom iOS &amp; Android App Design, Development, and Optimization | Innovative, User-Friendly, and Scalable Mobile Solutions for Businesses Across the Globe</span></p>', 50000.00, 'yearly', '2025-01-08 07:50:19', '2025-01-08 07:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `plan_enquiries`
--

CREATE TABLE `plan_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `enquiry` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_enquiries`
--

INSERT INTO `plan_enquiries` (`id`, `name`, `email`, `phone`, `subject`, `enquiry`, `created_at`, `updated_at`) VALUES
(1, 'Natalie Houston', 'jepywuzes@mailinator.com', '+1 (736) 874-9902', 'Nesciunt anim qui i', 'Voluptatem consequat', '2025-05-13 01:50:50', '2025-05-13 01:50:50'),
(4, 'Aimee Olsen', 'cagy@mailinator.com', '+1 (974) 612-8056', 'Ex cupidatat enim es', 'Fugit ea mollitia a', '2025-05-13 01:56:42', '2025-05-13 01:56:42'),
(6, 'Chadwick Harvey', 'gyto@mailinator.com', '+1 (415) 722-5514', 'Libero amet enim ci', 'Optio et laboris hi', '2025-05-13 03:46:37', '2025-05-13 03:46:37'),
(7, 'Cody Woods', 'rypaby@mailinator.com', '+1 (361) 612-1767', 'Accusantium non laud', 'Quod est qui itaque', '2025-05-13 03:46:52', '2025-05-13 03:46:52'),
(8, 'Erin Haney', 'kytyritym@mailinator.com', '+1 (499) 143-7444', 'Suscipit magnam qui', 'Ipsum ut incidunt', '2025-05-13 03:52:45', '2025-05-13 03:52:45'),
(9, 'Trevor Allen', 'divec@mailinator.com', '+1 (921) 911-9027', 'Sit autem aliquam co', 'Excepteur corporis a', '2025-05-13 03:53:53', '2025-05-13 03:53:53'),
(11, 'Maite Alvarez', 'nyramevuvo@mailinator.com', '+1 (133) 857-5552', 'Nostrum architecto p', 'Ut eos voluptatem a', '2025-05-14 05:37:37', '2025-05-14 05:37:37'),
(13, 'Eaton Pearson', 'nafy@mailinator.com', '+1 (433) 942-4061', 'Perferendis voluptat', 'Dolorum eos aliqua', '2025-05-14 05:56:06', '2025-05-14 05:56:06'),
(14, 'Rhoda Sawyer', 'varyp@mailinator.com', '+1 (247) 175-5223', 'Quasi modi dolorum l', 'Quia quis atque fugi', '2025-05-14 05:56:26', '2025-05-14 05:56:26');

-- --------------------------------------------------------

--
-- Table structure for table `plan_features`
--

CREATE TABLE `plan_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `feature_name` varchar(255) DEFAULT NULL,
  `feature_value` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plan_features`
--

INSERT INTO `plan_features` (`id`, `plan_id`, `feature_name`, `feature_value`, `created_at`, `updated_at`) VALUES
(6, 5, 'dwad', 321.00, '2025-01-10 03:38:26', '2025-01-10 03:38:26');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `demo_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `thumbnail`, `price`, `demo_link`, `created_at`, `updated_at`) VALUES
(1, 'pritam makwana', 'pritam-makwana', '<p>mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10 mi 10</p>', 'thumbnails/1747031254-99d3cdb0e72f874bd382ccd9a2d12d2b.jpg', 2000.00, 'https://www.google.com/maps', '2024-07-18 11:13:22', '2025-05-12 00:57:34'),
(2, 'Apple', 'apple', '<p>apple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phoneapple phone</p>', 'thumbnails/1747031289-1755c982c371183c43599b38e0a024c7.jpg', 4000.00, 'https://www.google.com/maps', '2024-07-18 11:53:29', '2025-05-12 00:58:09'),
(3, 'u man', 'u-man', '<p>u manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu manu man</p>', 'thumbnails/1747031481-78484.jpg', 4000.00, 'https://getbootstrap.com/docs/5.3/components/carousel/', '2024-07-18 11:55:24', '2025-05-12 01:01:21'),
(4, 'pritam makwana', 'pritam-makwana', '<p><br></p>', 'thumbnails/1747031536-1626026745168.jpg', 300.00, 'https://developer.android.com/', '2024-07-23 00:40:55', '2025-05-12 01:02:16'),
(5, 'Apple', 'apple', '<h1>Apple is red fruit.</h1><p>i like apple</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span>i</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span>d</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span>one</li></ol><p><strong>no go</strong></p><p><em>website</em></p><p><u>live 🔗 </u></p><p><a href=\"https://mail.google.com/mail/u/0/\" rel=\"noopener noreferrer\" target=\"_blank\">dad</a></p><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span>wda</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span>awd</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span>ad</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span>wad</li></ol><p>dwadaw wadew wcdawd awdawd</p>', 'thumbnails/1747031729-Abstract2.jpg', 2000.00, 'https://getbootstrap.com/docs/5.3/components/carousel/', '2024-07-23 00:51:01', '2025-05-12 01:05:29'),
(6, 'apple i', 'apple-i', '<p>sdas doalskdn aowildsn  oawihds</p>', 'thumbnails/1747031831-b1bf4c39ff00d364ef2cba1d69b3209c.jpg', 3000.00, 'https://chatgpt.com/c/758d4668-8203-4b16-abf8-c0b81cec12ac', '2024-08-30 00:22:59', '2025-05-12 01:07:11'),
(10, 'Nolan Navarro', 'nolan-navarro', '<p>Sed magni a eu ex la.</p><p><img src=\"http://127.0.0.1:8000/storage/quill/images/1747130190-404809195e.jpg\"></p><iframe class=\"ql-video\" frameborder=\"0\" allowfullscreen=\"true\" src=\"http://127.0.0.1:8000/storage/quill/videos/1747130207-9409da2cd8.mp4\"></iframe><p><br></p>', 'thumbnails/1747130226-76681-software-developer-wallpaper.jpg', 55.00, 'https://www.youtube.com/', '2025-05-13 04:27:06', '2025-05-13 04:27:06');

-- --------------------------------------------------------

--
-- Table structure for table `product_enquiries`
--

CREATE TABLE `product_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_enquiries`
--

INSERT INTO `product_enquiries` (`id`, `product_id`, `name`, `email`, `phone`, `description`, `created_at`, `updated_at`) VALUES
(3, 1, 'Vincent Washington', 'cuci@mailinator.com', '+1 (771) 364-8888', 'Do occaecat officia', '2025-05-12 09:18:25', '2025-05-12 09:18:25'),
(5, 1, 'Holly Arnold', 'ximyto@mailinator.com', '+1 (586) 561-3591', 'Autem dignissimos id', '2025-05-13 01:58:00', '2025-05-13 01:58:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `priority` int(11) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `priority`, `slug`, `created_at`, `updated_at`) VALUES
(5, 'Editor', NULL, 'editor', '2024-12-30 06:09:20', '2024-12-30 06:09:20'),
(6, 'Author', NULL, 'author', '2024-12-30 06:09:28', '2024-12-30 06:09:28'),
(7, 'Publisher', NULL, 'publisher', '2024-12-30 06:12:51', '2024-12-30 06:12:51'),
(8, 'Senior Management Team', NULL, 'senior-management-team', '2024-12-30 06:13:15', '2024-12-30 06:13:15'),
(9, 'Admin', NULL, 'admin', '2024-12-31 00:59:51', '2024-12-31 00:59:51');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `route_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `route_name`, `created_at`, `updated_at`) VALUES
(24, 6, 'admin.dashboard', '2024-12-30 08:48:36', '2024-12-30 08:48:36'),
(1262, 5, 'admin.dashboard', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1263, 5, 'admin.product', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1264, 5, 'admin.product.add.page', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1265, 5, 'admin.product.add.data', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1266, 5, 'admin.product.edit.page', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1267, 5, 'admin.product.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1268, 5, 'admin.product.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1269, 5, 'admin.roles.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1270, 5, 'admin.roles.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1271, 5, 'admin.roles.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1272, 5, 'admin.roles.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1273, 5, 'admin.roles.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1274, 5, 'admin.roles.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1275, 5, 'admin.role.permissions.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1276, 5, 'admin.role.permissions.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1277, 5, 'admin.role.permissions.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1278, 5, 'admin.plans.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1279, 5, 'admin.plans.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1280, 5, 'admin.plans.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1281, 5, 'admin.plans.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1282, 5, 'admin.plans.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1283, 5, 'admin.plans.view', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1284, 5, 'admin.plans.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1285, 5, 'admin.plans.features.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1286, 5, 'admin.plans.features.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1287, 5, 'admin.plans.features.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1288, 5, 'admin.plans.features.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1289, 5, 'admin.plans.features.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1290, 5, 'admin.admins.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1291, 5, 'admin.admins.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1292, 5, 'admin.admins.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1293, 5, 'admin.admins.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1294, 5, 'admin.admins.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1295, 5, 'admin.admins.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1296, 5, 'admin.users.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1297, 5, 'admin.users.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1298, 5, 'admin.users.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1299, 5, 'admin.users.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1300, 5, 'admin.users.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1301, 5, 'admin.users.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1302, 5, 'admin.blogs.categories.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1303, 5, 'admin.blogs.categories.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1304, 5, 'admin.blogs.categories.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1305, 5, 'admin.blogs.categories.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1306, 5, 'admin.blogs.categories.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1307, 5, 'admin.blogs.categories.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1308, 5, 'admin.blogs.index', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1309, 5, 'admin.blogs.create', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1310, 5, 'admin.blogs.store', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1311, 5, 'admin.blogs.show', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1312, 5, 'admin.blogs.edit', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1313, 5, 'admin.blogs.update', '2025-01-13 07:48:17', '2025-01-13 07:48:17'),
(1314, 5, 'admin.blogs.delete', '2025-01-13 07:48:17', '2025-01-13 07:48:17');

-- --------------------------------------------------------

--
-- Table structure for table `screenshots`
--

CREATE TABLE `screenshots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `screenshot_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `screenshots`
--

INSERT INTO `screenshots` (`id`, `product_id`, `screenshot_path`, `created_at`, `updated_at`) VALUES
(75, 2, 'screenshots/1747031289-5522.jpg', '2025-05-12 00:58:09', '2025-05-12 00:58:09'),
(76, 2, 'screenshots/1747031289-5580.jpg', '2025-05-12 00:58:09', '2025-05-12 00:58:09'),
(77, 2, 'screenshots/1747031289-76681-software-developer-wallpaper.jpg', '2025-05-12 00:58:09', '2025-05-12 00:58:09'),
(78, 3, 'screenshots/1747031487-373945.jpg', '2025-05-12 01:01:27', '2025-05-12 01:01:27'),
(79, 3, 'screenshots/1747031487-957104_brock-lesnar-2016-suplex-city-hd-wallpaper-by-deevvk-on-deviantart_1191x670_h.jpg', '2025-05-12 01:01:27', '2025-05-12 01:01:27'),
(80, 4, 'screenshots/1747031536-1626027401107.jpg', '2025-05-12 01:02:16', '2025-05-12 01:02:16'),
(81, 4, 'screenshots/1747031536-Abstract1.jpg', '2025-05-12 01:02:16', '2025-05-12 01:02:16'),
(82, 5, 'screenshots/1747031729-ad74fe7a7a737f7.jpg', '2025-05-12 01:05:29', '2025-05-12 01:05:29'),
(83, 5, 'screenshots/1747031729-aj_styles_2015__by_rikugunink-da8gbqs(0).png', '2025-05-12 01:05:29', '2025-05-12 01:05:29'),
(84, 5, 'screenshots/1747031729-android-app-develop-min-1080x600.jpg', '2025-05-12 01:05:29', '2025-05-12 01:05:29'),
(85, 6, 'screenshots/1747031831-b2baa01cf41d16c389e06976e21e92b6.jpg', '2025-05-12 01:07:11', '2025-05-12 01:07:11'),
(86, 6, 'screenshots/1747031831-b294b39a66bdafebb533fb0f3b4094be.jpg', '2025-05-12 01:07:11', '2025-05-12 01:07:11'),
(87, 6, 'screenshots/1747031831-Brock_Lesnar_Tattoo_8aaab_450x450.png', '2025-05-12 01:07:11', '2025-05-12 01:07:11'),
(88, 6, 'screenshots/1747031831-Brock-Lesnar-Tattoo-S-Decal__98163.1506655681.jpg', '2025-05-12 01:07:11', '2025-05-12 01:07:11'),
(93, 1, 'screenshots/1747041016-5522.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(94, 1, 'screenshots/1747041016-5580.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(95, 1, 'screenshots/1747041016-76681-software-developer-wallpaper.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(96, 1, 'screenshots/1747041016-78484.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(97, 1, 'screenshots/1747041016-373945.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(98, 1, 'screenshots/1747041016-957104_brock-lesnar-2016-suplex-city-hd-wallpaper-by-deevvk-on-deviantart_1191x670_h.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(99, 1, 'screenshots/1747041016-1626026745168.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(100, 1, 'screenshots/1747041016-1626027401107.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(101, 1, 'screenshots/1747041016-Abstract1.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(102, 1, 'screenshots/1747041016-Abstract2.jpg', '2025-05-12 03:40:16', '2025-05-12 03:40:16'),
(104, 10, 'screenshots/1747130226-373945.jpg', '2025-05-13 04:27:06', '2025-05-13 04:27:06'),
(105, 10, 'screenshots/1747130226-957104_brock-lesnar-2016-suplex-city-hd-wallpaper-by-deevvk-on-deviantart_1191x670_h.jpg', '2025-05-13 04:27:06', '2025-05-13 04:27:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `otp`, `bio`, `image`, `role_id`, `plan_id`, `created_at`, `updated_at`) VALUES
(7, 'Aladdin Ballard', 'mebyhe@mailinator.com', NULL, 'Voluptatem numquam', 'user-image/1736515388-1755c982c371183c43599b38e0a024c7.jpg', 5, 5, '2025-01-10 07:53:08', '2025-01-10 07:55:06'),
(8, 'Brittany Meyers', 'vome@mailinator.com', NULL, 'Expedita qui cillum', 'user-image/1736515556-267f709e4c8b696957ebf9f187c0d344.jpg', 7, 6, '2025-01-10 07:55:56', '2025-01-10 07:55:56'),
(9, 'Neil Mcbride', 'caxifuri@mailinator.com', NULL, 'Facere dolorem recus', 'user-image/1736515571-957104_brock-lesnar-2016-suplex-city-hd-wallpaper-by-deevvk-on-deviantart_1191x670_h.jpg', 7, 6, '2025-01-10 07:56:11', '2025-01-10 07:56:11'),
(10, 'Dale Chen', 'gowypujydi@mailinator.com', NULL, 'Non eos sed dolor il', 'user-image/1736515588-533b87502bca2a4b3418d89c5598700e.jpg', 7, 8, '2025-01-10 07:56:28', '2025-01-10 07:56:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_blog_category_blog_id_foreign` (`blog_id`),
  ADD KEY `blog_blog_category_blog_category_id_foreign` (`blog_category_id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `blog_promotions`
--
ALTER TABLE `blog_promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_related`
--
ALTER TABLE `blog_related`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_related_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `blog_seos`
--
ALTER TABLE `blog_seos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_seos_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `blog_wise_promotions`
--
ALTER TABLE `blog_wise_promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_wise_promotions_blog_id_foreign` (`blog_id`);

--
-- Indexes for table `contact_infos`
--
ALTER TABLE `contact_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_enquiries`
--
ALTER TABLE `plan_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_features`
--
ALTER TABLE `plan_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plan_features_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_enquiries`
--
ALTER TABLE `product_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_enquiries_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `screenshots`
--
ALTER TABLE `screenshots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `screenshots_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_plan_id_foreign` (`plan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `blog_promotions`
--
ALTER TABLE `blog_promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog_related`
--
ALTER TABLE `blog_related`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `blog_seos`
--
ALTER TABLE `blog_seos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `blog_wise_promotions`
--
ALTER TABLE `blog_wise_promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_infos`
--
ALTER TABLE `contact_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `plan_enquiries`
--
ALTER TABLE `plan_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `plan_features`
--
ALTER TABLE `plan_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_enquiries`
--
ALTER TABLE `product_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1315;

--
-- AUTO_INCREMENT for table `screenshots`
--
ALTER TABLE `screenshots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_blog_category`
--
ALTER TABLE `blog_blog_category`
  ADD CONSTRAINT `blog_blog_category_blog_category_id_foreign` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_blog_category_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD CONSTRAINT `blog_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_related`
--
ALTER TABLE `blog_related`
  ADD CONSTRAINT `blog_related_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_seos`
--
ALTER TABLE `blog_seos`
  ADD CONSTRAINT `blog_seos_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_wise_promotions`
--
ALTER TABLE `blog_wise_promotions`
  ADD CONSTRAINT `blog_wise_promotions_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `plan_features`
--
ALTER TABLE `plan_features`
  ADD CONSTRAINT `plan_features_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_enquiries`
--
ALTER TABLE `product_enquiries`
  ADD CONSTRAINT `product_enquiries_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `screenshots`
--
ALTER TABLE `screenshots`
  ADD CONSTRAINT `screenshots_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
