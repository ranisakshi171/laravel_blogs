-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 02:44 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel_blog_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `short_description` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `views` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `category_id`, `user_id`, `featured_image`, `content`, `short_description`, `meta_title`, `meta_description`, `keywords`, `status`, `is_featured`, `views`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Getting Started with Laravel 12: A Complete Guide', 'getting-started-with-laravel-12-a-complete-guide-6a44ff457dbbb', 5, 1, 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Laravel 12 is the latest version of the most popular PHP framework. In this comprehensive guide, we will walk you through everything you need to know to get started.</p><h2>Installation</h2><p>The first step is to install Laravel using Composer. Run the following command: <code>composer create-project laravel/laravel example-app</code></p><h2>Configuration</h2><p>After installation, you need to configure your environment variables. Laravel uses a .env file for configuration management.</p><h2>Routing</h2><p>Laravel provides a clean and simple routing system. You can define routes in the routes/web.php file.</p><h2>Conclusion</h2><p>Laravel 12 brings many exciting features and improvements. Start building your next project today!</p>', 'Learn everything you need to know about getting started with Laravel 12, from installation to deployment.', 'Getting Started with Laravel 12 - Complete Guide', 'A comprehensive guide to getting started with Laravel 12, covering installation, configuration, routing, and more.', 'laravel, php, framework, guide, tutorial', 'published', 1, 734, '2026-06-22 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:38:46'),
(2, '10 Essential PHP Tips Every Developer Should Know', '10-essential-php-tips-every-developer-should-know-6a44ff4587b63', 6, 1, 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>PHP remains one of the most widely used programming languages for web development. Here are 10 essential tips that every PHP developer should know.</p><h2>1. Use Type Declarations</h2><p>PHP 8+ supports type declarations for function parameters and return values, making your code more robust and self-documenting.</p><h2>2. Master the Art of Error Handling</h2><p>Proper error handling is crucial. Use try-catch blocks and custom exception classes.</p><h2>3. Understand Namespaces</h2><p>Namespaces help organize your code and prevent naming conflicts.</p><h2>4. Leverage Composer</h2><p>Composer is the dependency manager for PHP. Use it to manage your project dependencies efficiently.</p><h2>Conclusion</h2><p>These tips will help you write better PHP code. Keep learning and practicing!</p>', 'Discover 10 essential PHP tips that will make you a better developer and help you write cleaner, more efficient code.', '10 Essential PHP Tips for Developers', 'Master PHP development with these 10 essential tips covering type declarations, error handling, namespaces, and more.', 'php, tips, development, programming, best practices', 'published', 1, 1462, '2026-05-13 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:30:18'),
(3, 'The Ultimate Guide to MySQL Database Optimization', 'the-ultimate-guide-to-mysql-database-optimization-6a44ff458b3c2', 10, 8, 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Database optimization is crucial for application performance. This guide covers the best practices for optimizing MySQL databases.</p><h2>Indexing Strategies</h2><p>Proper indexing can dramatically improve query performance. Learn when and how to use indexes effectively.</p><h2>Query Optimization</h2><p>Write efficient SQL queries by understanding EXPLAIN plans and using proper JOIN strategies.</p><h2>Configuration Tuning</h2><p>Optimize your MySQL configuration for better performance. Key parameters include innodb_buffer_pool_size, query_cache_size, and max_connections.</p><h2>Backup and Maintenance</h2><p>Regular backups and maintenance are essential for database health. Set up automated backup schedules.</p><h2>Conclusion</h2><p>With these optimization techniques, your MySQL database will perform at its best.</p>', 'Learn the best practices for optimizing MySQL databases, including indexing, query optimization, and configuration tuning.', 'MySQL Database Optimization - Complete Guide', 'Master MySQL database optimization with this comprehensive guide covering indexing, query optimization, configuration tuning, and more.', 'mysql, database, optimization, performance, indexing', 'published', 1, 1888, '2026-05-02 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(4, 'Building RESTful APIs with Laravel', 'building-restful-apis-with-laravel-6a44ff458ead5', 1, 1, 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>RESTful APIs are the backbone of modern web applications. Laravel makes it easy to build robust APIs.</p><h2>Setting Up Routes</h2><p>Use Route::apiResource() to quickly set up RESTful routes for your resources.</p><h2>Request Validation</h2><p>Laravel provides powerful validation features to ensure your API receives the right data.</p><h2>Authentication</h2><p>Implement API authentication using Laravel Sanctum or Passport for secure access.</p><h2>Response Formatting</h2><p>Return consistent JSON responses using API resources and custom response helpers.</p><h2>Conclusion</h2><p>Building APIs with Laravel is efficient and enjoyable. Start building your API today!</p>', 'A step-by-step guide to building RESTful APIs with Laravel, covering routes, validation, authentication, and response formatting.', 'Building RESTful APIs with Laravel - Step by Step', 'Learn how to build robust RESTful APIs using Laravel, with coverage of routes, validation, authentication, and response formatting.', 'laravel, api, rest, restful, development', 'published', 0, 892, '2026-05-25 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(5, 'Modern CSS Techniques for Beautiful Websites', 'modern-css-techniques-for-beautiful-websites-6a44ff4591792', 3, 9, 'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>CSS has evolved significantly. Modern CSS techniques allow you to create stunning websites with less code.</p><h2>CSS Grid Layout</h2><p>CSS Grid is a powerful layout system that makes complex layouts simple and intuitive.</p><h2>Flexbox</h2><p>Flexbox provides efficient layout control for one-dimensional layouts.</p><h2>CSS Variables</h2><p>Custom properties (CSS variables) make your stylesheets more maintainable and flexible.</p><h2>Animations</h2><p>Create smooth, performant animations using CSS transitions and keyframes.</p><h2>Conclusion</h2><p>Master these modern CSS techniques to build beautiful, responsive websites.</p>', 'Explore modern CSS techniques including Grid, Flexbox, CSS Variables, and animations to build beautiful websites.', 'Modern CSS Techniques for Beautiful Websites', 'Discover modern CSS techniques like Grid, Flexbox, CSS Variables, and animations to create stunning websites.', 'css, web design, frontend, grid, flexbox', 'published', 0, 1542, '2026-05-09 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(6, 'JavaScript Fundamentals: A Beginner\'s Guide', 'javascript-fundamentals-a-beginners-guide-6a44ff45948bd', 2, 6, 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>JavaScript is the language of the web. This beginner\'s guide will help you understand the fundamentals.</p><h2>Variables and Data Types</h2><p>Learn about let, const, var, and the different data types in JavaScript.</p><h2>Functions</h2><p>Functions are the building blocks of JavaScript. Learn how to create and use them effectively.</p><h2>Objects and Arrays</h2><p>Understand how to work with objects and arrays, the fundamental data structures in JavaScript.</p><h2>DOM Manipulation</h2><p>Learn how to interact with the Document Object Model to create dynamic web pages.</p><h2>Conclusion</h2><p>With these fundamentals, you are ready to start building interactive web applications.</p>', 'A complete beginner\'s guide to JavaScript fundamentals covering variables, functions, objects, and DOM manipulation.', 'JavaScript Fundamentals - Beginner\'s Guide', 'Learn JavaScript fundamentals with this beginner-friendly guide covering variables, functions, objects, arrays, and DOM manipulation.', 'javascript, js, programming, web development, beginner', 'published', 0, 689, '2026-05-23 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(7, 'Understanding MVC Architecture in Web Development', 'understanding-mvc-architecture-in-web-development-6a44ff4597ee4', 10, 11, 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Model-View-Controller (MVC) is a software architectural pattern that separates an application into three main components.</p><h2>The Model</h2><p>The Model represents the data layer and business logic of your application.</p><h2>The View</h2><p>The View is responsible for presenting data to the user. It handles the UI layer.</p><h2>The Controller</h2><p>The Controller acts as an intermediary between Model and View, handling user input.</p><h2>Benefits of MVC</h2><p>MVC promotes code organization, reusability, and separation of concerns.</p><h2>Conclusion</h2><p>Understanding MVC is essential for modern web development, especially with frameworks like Laravel.</p>', 'Learn about MVC architecture and how it helps organize web applications for better maintainability and scalability.', 'Understanding MVC Architecture', 'A comprehensive explanation of Model-View-Controller (MVC) architecture and its benefits in web development.', 'mvc, architecture, design pattern, laravel, web development', 'published', 0, 541, '2026-05-25 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(8, 'Security Best Practices for Laravel Applications', 'security-best-practices-for-laravel-applications-6a44ff459ad93', 10, 3, 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Security is paramount in web development. Laravel comes with many built-in security features.</p><h2>CSRF Protection</h2><p>Laravel automatically protects your application from cross-site request forgery attacks.</p><h2>SQL Injection Prevention</h2><p>Laravel\'s Eloquent ORM uses prepared statements to prevent SQL injection attacks.</p><h2>XSS Protection</h2><p>Blade templating engine automatically escapes output to prevent XSS attacks.</p><h2>Authentication and Authorization</h2><p>Use Laravel\'s built-in authentication and authorization features to protect your routes.</p><h2>Conclusion</h2><p>Following these security practices will help keep your Laravel application safe.</p>', 'Learn essential security best practices for Laravel applications, including CSRF, SQL injection, and XSS protection.', 'Security Best Practices for Laravel', 'Protect your Laravel applications with these essential security best practices covering CSRF, SQL injection, XSS, and more.', 'security, laravel, csrf, xss, sql injection', 'published', 0, 924, '2026-05-08 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(9, 'The Art of Writing Clean and Maintainable Code', 'the-art-of-writing-clean-and-maintainable-code-6a44ff459dd10', 5, 2, 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Writing clean code is a skill that every developer should master. It makes your code easier to read, maintain, and debug.</p><h2>Meaningful Names</h2><p>Use descriptive names for variables, functions, and classes that reveal intent.</p><h2>Keep Functions Small</h2><p>Functions should do one thing and do it well. Keep them small and focused.</p><h2>Comments</h2><p>Write comments that explain why, not what. Good code should be self-documenting.</p><h2>Code Formatting</h2><p>Consistent formatting improves readability. Use tools like Laravel Pint for PHP.</p><h2>Conclusion</h2><p>Clean code is not just about making the computer happy; it\'s about making your teammates happy too.</p>', 'Master the art of writing clean, maintainable code with best practices for naming, functions, comments, and formatting.', 'Writing Clean and Maintainable Code', 'Learn the art of writing clean, maintainable code with best practices for naming conventions, functions, comments, and formatting.', 'clean code, best practices, programming, maintainability', 'published', 0, 1165, '2026-05-07 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(10, 'Introduction to Bootstrap 5 for Responsive Design', 'introduction-to-bootstrap-5-for-responsive-design-6a44ff45a0a27', 4, 10, 'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Bootstrap 5 is the world\'s most popular CSS framework for building responsive, mobile-first websites.</p><h2>Grid System</h2><p>Bootstrap\'s grid system uses flexbox to create responsive layouts with ease.</p><h2>Components</h2><p>Bootstrap provides a rich set of pre-built components including navbars, cards, modals, and more.</p><h2>Utilities</h2><p>Utility classes help you quickly style elements without writing custom CSS.</p><h2>Customization</h2><p>Customize Bootstrap using CSS variables and SASS to match your brand.</p><h2>Conclusion</h2><p>Bootstrap 5 makes responsive web design accessible to everyone.</p>', 'Get started with Bootstrap 5 and learn how to build responsive, mobile-first websites with this popular CSS framework.', 'Introduction to Bootstrap 5 for Responsive Design', 'Learn Bootstrap 5 fundamentals including the grid system, components, utilities, and customization for responsive web design.', 'bootstrap, css, responsive, design, frontend', 'published', 0, 346, '2026-06-13 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(11, 'Version Control with Git: A Practical Guide', 'version-control-with-git-a-practical-guide-6a44ff45a38e2', 5, 4, 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Git is the most widely used version control system. This practical guide will help you master Git fundamentals.</p><h2>Basic Commands</h2><p>Learn essential Git commands: init, add, commit, push, pull, and clone.</p><h2>Branching Strategy</h2><p>Understand different branching strategies and when to use them.</p><h2>Resolving Conflicts</h2><p>Learn how to handle merge conflicts effectively.</p><h2>Best Practices</h2><p>Follow Git best practices for commit messages, branching, and collaboration.</p><h2>Conclusion</h2><p>Git is an essential tool for modern software development. Master it to improve your workflow.</p>', 'A practical guide to Git version control covering basic commands, branching strategies, and best practices.', 'Version Control with Git - Practical Guide', 'Master Git version control with this practical guide covering basic commands, branching strategies, conflict resolution, and best practices.', 'git, version control, github, branching, collaboration', 'published', 0, 1176, '2026-06-10 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(12, 'Exploring the World of Artificial Intelligence', 'exploring-the-world-of-artificial-intelligence-6a44ff45a66d3', 4, 6, 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Artificial Intelligence is transforming every industry. Learn about the exciting world of AI and its applications.</p><h2>Machine Learning</h2><p>Machine Learning is a subset of AI that enables systems to learn from data.</p><h2>Deep Learning</h2><p>Deep Learning uses neural networks with multiple layers to solve complex problems.</p><h2>Natural Language Processing</h2><p>NLP enables computers to understand and generate human language.</p><h2>Computer Vision</h2><p>Computer Vision allows machines to interpret and understand visual information.</p><h2>Conclusion</h2><p>AI is reshaping our world. Understanding its fundamentals is becoming increasingly important.</p>', 'Explore the fascinating world of Artificial Intelligence, from machine learning to deep learning and their real-world applications.', 'Exploring Artificial Intelligence - A Beginner\'s Guide', 'Discover the world of Artificial Intelligence, covering machine learning, deep learning, NLP, and computer vision for beginners.', 'ai, artificial intelligence, machine learning, deep learning, technology', 'published', 0, 534, '2026-05-19 06:21:33', '2026-07-01 06:21:33', '2026-07-01 06:48:56'),
(13, 'Docker for PHP Developers: Getting Started', 'docker-for-php-developers-getting-started-6a44ff45aa8f6', 2, 1, 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Docker simplifies application deployment by using containers. This guide helps PHP developers get started with Docker.</p><h2>What is Docker?</h2><p>Docker is a platform for developing, shipping, and running applications in containers.</p><h2>Dockerfile</h2><p>Create a Dockerfile to define your application environment.</p><h2>Docker Compose</h2><p>Use Docker Compose to manage multi-container applications.</p><h2>PHP with Docker</h2><p>Learn how to containerize your PHP applications for consistent development and deployment.</p><h2>Conclusion</h2><p>Docker is an essential tool for modern PHP development. Start containerizing your apps today.</p>', 'A beginner\'s guide to Docker for PHP developers, covering containers, Dockerfiles, and Docker Compose.', 'Docker for PHP Developers - Getting Started Guide', 'Learn Docker fundamentals for PHP development, including containers, Dockerfiles, Docker Compose, and best practices.', 'docker, php, containers, devops, deployment', 'draft', 0, 1404, NULL, '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(14, 'The Complete Guide to Web Accessibility', 'the-complete-guide-to-web-accessibility-6a44ff45ad285', 8, 7, 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Web accessibility ensures that websites are usable by everyone, including people with disabilities.</p><h2>Why Accessibility Matters</h2><p>Accessibility is not just about compliance; it\'s about inclusivity and reaching a wider audience.</p><h2>WCAG Guidelines</h2><p>The Web Content Accessibility Guidelines provide a framework for creating accessible content.</p><h2>Accessible HTML</h2><p>Use semantic HTML elements and proper ARIA attributes to improve accessibility.</p><h2>Testing for Accessibility</h2><p>Use tools like WAVE, axe, and Lighthouse to test your website\'s accessibility.</p><h2>Conclusion</h2><p>Making your website accessible benefits everyone and is the right thing to do.</p>', 'Learn about web accessibility best practices, WCAG guidelines, and how to make your websites inclusive for all users.', 'Complete Guide to Web Accessibility', 'A comprehensive guide to web accessibility covering WCAG guidelines, accessible HTML, ARIA, and testing tools.', 'accessibility, a11y, wcag, inclusive design, web', 'draft', 0, 1240, NULL, '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(15, 'Mastering Laravel Eloquent: Advanced Techniques', 'mastering-laravel-eloquent-advanced-techniques-6a44ff45b038d', 9, 8, 'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800&h=500&fit=crop', '<h2>Introduction</h2><p>Eloquent is Laravel\'s powerful ORM. Take your skills to the next level with these advanced techniques.</p><h2>Eager Loading</h2><p>Use eager loading to solve the N+1 query problem and optimize your database queries.</p><h2>Accessors and Mutators</h2><p>Transform attribute values when retrieving or setting them on Eloquent models.</p><h2>Query Scopes</h2><p>Create reusable query constraints with local and global scopes.</p><h2>Relationships</h2><p>Master Eloquent relationships including has-many-through and polymorphic relations.</p><h2>Conclusion</h2><p>These advanced Eloquent techniques will make you a more effective Laravel developer.</p>', 'Master advanced Laravel Eloquent techniques including eager loading, accessors, mutators, query scopes, and complex relationships.', 'Mastering Laravel Eloquent - Advanced Techniques', 'Take your Laravel Eloquent skills to the next level with advanced techniques covering eager loading, accessors, mutators, and relationships.', 'laravel, eloquent, orm, database, advanced', 'draft', 0, 1073, NULL, '2026-07-01 06:21:33', '2026-07-01 06:21:33');

-- --------------------------------------------------------

--
-- Table structure for table `blog_tag`
--

CREATE TABLE `blog_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_tag`
--

INSERT INTO `blog_tag` (`id`, `blog_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 5, NULL, NULL),
(3, 1, 9, NULL, NULL),
(4, 1, 14, NULL, NULL),
(5, 1, 15, NULL, NULL),
(6, 2, 4, NULL, NULL),
(7, 2, 9, NULL, NULL),
(8, 2, 11, NULL, NULL),
(9, 3, 4, NULL, NULL),
(10, 3, 9, NULL, NULL),
(11, 3, 11, NULL, NULL),
(12, 3, 14, NULL, NULL),
(13, 4, 1, NULL, NULL),
(14, 4, 3, NULL, NULL),
(15, 5, 13, NULL, NULL),
(16, 5, 18, NULL, NULL),
(17, 6, 6, NULL, NULL),
(18, 6, 7, NULL, NULL),
(19, 6, 17, NULL, NULL),
(20, 6, 18, NULL, NULL),
(21, 7, 5, NULL, NULL),
(22, 7, 10, NULL, NULL),
(23, 7, 13, NULL, NULL),
(24, 8, 2, NULL, NULL),
(25, 8, 6, NULL, NULL),
(26, 9, 16, NULL, NULL),
(27, 9, 18, NULL, NULL),
(28, 9, 20, NULL, NULL),
(29, 10, 2, NULL, NULL),
(30, 10, 4, NULL, NULL),
(31, 10, 15, NULL, NULL),
(32, 11, 2, NULL, NULL),
(33, 11, 12, NULL, NULL),
(34, 11, 14, NULL, NULL),
(35, 11, 16, NULL, NULL),
(36, 12, 4, NULL, NULL),
(37, 12, 6, NULL, NULL),
(38, 12, 11, NULL, NULL),
(39, 12, 16, NULL, NULL),
(40, 13, 2, NULL, NULL),
(41, 13, 4, NULL, NULL),
(42, 13, 6, NULL, NULL),
(43, 13, 17, NULL, NULL),
(44, 13, 18, NULL, NULL),
(45, 14, 4, NULL, NULL),
(46, 14, 6, NULL, NULL),
(47, 14, 12, NULL, NULL),
(48, 14, 14, NULL, NULL),
(49, 14, 20, NULL, NULL),
(50, 15, 1, NULL, NULL),
(51, 15, 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Technology', 'technology', 'Articles about Technology. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(2, 'Lifestyle', 'lifestyle', 'Articles about Lifestyle. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(3, 'Travel', 'travel', 'Articles about Travel. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(4, 'Food', 'food', 'Articles about Food. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(5, 'Health', 'health', 'Articles about Health. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(6, 'Business', 'business', 'Articles about Business. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(7, 'Fashion', 'fashion', 'Articles about Fashion. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(8, 'Sports', 'sports', 'Articles about Sports. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(9, 'Education', 'education', 'Articles about Education. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(10, 'Entertainment', 'entertainment', 'Articles about Entertainment. Discover the latest trends and insights.', '2026-07-01 06:21:29', '2026-07-01 06:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_01_000001_create_categories_table', 1),
(5, '2026_07_01_000002_create_tags_table', 1),
(6, '2026_07_01_000003_create_blogs_table', 1),
(7, '2026_07_01_000004_create_blog_tag_table', 1),
(8, '2026_07_01_000005_create_contact_messages_table', 1),
(9, '2026_07_01_000006_create_likes_table', 1),
(10, '2026_07_01_000007_create_comments_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(2, 'User', 'user', '2026-07-01 06:21:29', '2026-07-01 06:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0vYDYpr1eTPfiN5zhSYA7kYpQpWsJSt4pX1CD2uu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmFnaVBNOU4zQkhtRWdIZXFXSW5nVGtoYTFLMUpUY0NJeUgxQUh5SSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1782909729);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Laravel', 'laravel', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(2, 'PHP', 'php', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(3, 'JavaScript', 'javascript', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(4, 'CSS', 'css', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(5, 'HTML', 'html', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(6, 'Bootstrap', 'bootstrap', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(7, 'Vue.js', 'vuejs', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(8, 'React', 'react', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(9, 'Node.js', 'nodejs', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(10, 'Python', 'python', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(11, 'Database', 'database', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(12, 'API', 'api', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(13, 'SEO', 'seo', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(14, 'Security', 'security', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(15, 'Performance', 'performance', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(16, 'Design', 'design', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(17, 'Tutorial', 'tutorial', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(18, 'Guide', 'guide', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(19, 'Tips', 'tips', '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(20, 'News', 'news', '2026-07-01 06:21:29', '2026-07-01 06:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role_id`, `photo`, `phone`, `bio`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', '2026-07-01 06:21:29', '$2y$12$lU0eGELPREJ/Sey6ZdKrjuKQh1wmoKnG5nrBg3qL2RzdboVwbCWn.', 1, NULL, NULL, NULL, NULL, '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(2, 'John Doe', 'john@example.com', '2026-07-01 06:21:29', '$2y$12$yP0.czAJKAsUDG4fLjYSYuDglol.w1efXLrhcPYv/5VL2ZBPTCy1e', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:29', '2026-07-01 06:21:29'),
(3, 'Jane Smith', 'jane@example.com', '2026-07-01 06:21:29', '$2y$12$2l8RMCeINsx2.WFi/DFVyORFoftW1ay18H5Q6ckfoSNvgCLyPEGwa', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:30', '2026-07-01 06:21:30'),
(4, 'Mike Johnson', 'mike@example.com', '2026-07-01 06:21:30', '$2y$12$xzzRHmELV17zSVySBDloOOu2mUVEXQx.FQ8a5fVwdgGOXfKJl771G', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:30', '2026-07-01 06:21:30'),
(5, 'Sarah Wilson', 'sarah@example.com', '2026-07-01 06:21:30', '$2y$12$QHIbVx6Cda0y41ebTfVl9ua8xmk2kYQJeE31qZVYoihlVyZujzv3e', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:30', '2026-07-01 06:21:30'),
(6, 'David Brown', 'david@example.com', '2026-07-01 06:21:30', '$2y$12$sq/lsiOAypMJSeqZHEP.7eqnel4nCG.Y5ElegGHeKalTEE4qoexe6', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:31', '2026-07-01 06:21:31'),
(7, 'Emma Davis', 'emma@example.com', '2026-07-01 06:21:31', '$2y$12$qqdzyBb9JxDcHXB4dRCONOpMIaj0OyzTMsq3Si3ioDrxfzWtInque', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:31', '2026-07-01 06:21:31'),
(8, 'Chris Miller', 'chris@example.com', '2026-07-01 06:21:31', '$2y$12$HW3s.OjywY4cgb9FKz2MA.GX78wDYX.cGb2z8Z0fuxM0SU2GEa3zq', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:32', '2026-07-01 06:21:32'),
(9, 'Lisa Taylor', 'lisa@example.com', '2026-07-01 06:21:32', '$2y$12$IeXwByuxU5eihkMhPxlKN.twdFFO1QUvkTeG5lj3rp9WEzjU5nYIe', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:32', '2026-07-01 06:21:32'),
(10, 'Tom Anderson', 'tom@example.com', '2026-07-01 06:21:32', '$2y$12$C68UBOeN.LGOh26jmEBR2eInlQypLlwS8EoynIn22v7O9s6UFH56i', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(11, 'Amy White', 'amy@example.com', '2026-07-01 06:21:33', '$2y$12$XiAIWL0XAGuml2VJhiOPquzrltkswPBMiZ50TZbukNSAF2I.GnTIe', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:21:33', '2026-07-01 06:21:33'),
(12, 'user', 'user@gmail.com', NULL, '$2y$12$3ntQ1Wq.cR6J3NeEW25g6uc27w0GiYSZ.ili0zDyzSXB4hafSh3jO', 2, NULL, NULL, NULL, NULL, '2026-07-01 06:25:30', '2026-07-01 06:25:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_category_id_foreign` (`category_id`),
  ADD KEY `blogs_user_id_foreign` (`user_id`);

--
-- Indexes for table `blog_tag`
--
ALTER TABLE `blog_tag`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_tag_blog_id_tag_id_unique` (`blog_id`,`tag_id`),
  ADD KEY `blog_tag_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_blog_id_foreign` (`blog_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `likes_blog_id_user_id_unique` (`blog_id`,`user_id`),
  ADD KEY `likes_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `blog_tag`
--
ALTER TABLE `blog_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_tag`
--
ALTER TABLE `blog_tag`
  ADD CONSTRAINT `blog_tag_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
