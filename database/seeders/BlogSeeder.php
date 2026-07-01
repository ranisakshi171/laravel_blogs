<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $tags = Tag::all();
        $users = User::all();
        $admin = User::where('email', 'admin@example.com')->first();

        $blogData = [
            [
                'title' => 'Getting Started with Laravel 12: A Complete Guide',
                'content' => '<h2>Introduction</h2><p>Laravel 12 is the latest version of the most popular PHP framework. In this comprehensive guide, we will walk you through everything you need to know to get started.</p><h2>Installation</h2><p>The first step is to install Laravel using Composer. Run the following command: <code>composer create-project laravel/laravel example-app</code></p><h2>Configuration</h2><p>After installation, you need to configure your environment variables. Laravel uses a .env file for configuration management.</p><h2>Routing</h2><p>Laravel provides a clean and simple routing system. You can define routes in the routes/web.php file.</p><h2>Conclusion</h2><p>Laravel 12 brings many exciting features and improvements. Start building your next project today!</p>',
                'short_description' => 'Learn everything you need to know about getting started with Laravel 12, from installation to deployment.',
                'meta_title' => 'Getting Started with Laravel 12 - Complete Guide',
                'meta_description' => 'A comprehensive guide to getting started with Laravel 12, covering installation, configuration, routing, and more.',
                'keywords' => 'laravel, php, framework, guide, tutorial',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => '10 Essential PHP Tips Every Developer Should Know',
                'content' => '<h2>Introduction</h2><p>PHP remains one of the most widely used programming languages for web development. Here are 10 essential tips that every PHP developer should know.</p><h2>1. Use Type Declarations</h2><p>PHP 8+ supports type declarations for function parameters and return values, making your code more robust and self-documenting.</p><h2>2. Master the Art of Error Handling</h2><p>Proper error handling is crucial. Use try-catch blocks and custom exception classes.</p><h2>3. Understand Namespaces</h2><p>Namespaces help organize your code and prevent naming conflicts.</p><h2>4. Leverage Composer</h2><p>Composer is the dependency manager for PHP. Use it to manage your project dependencies efficiently.</p><h2>Conclusion</h2><p>These tips will help you write better PHP code. Keep learning and practicing!</p>',
                'short_description' => 'Discover 10 essential PHP tips that will make you a better developer and help you write cleaner, more efficient code.',
                'meta_title' => '10 Essential PHP Tips for Developers',
                'meta_description' => 'Master PHP development with these 10 essential tips covering type declarations, error handling, namespaces, and more.',
                'keywords' => 'php, tips, development, programming, best practices',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'The Ultimate Guide to MySQL Database Optimization',
                'content' => '<h2>Introduction</h2><p>Database optimization is crucial for application performance. This guide covers the best practices for optimizing MySQL databases.</p><h2>Indexing Strategies</h2><p>Proper indexing can dramatically improve query performance. Learn when and how to use indexes effectively.</p><h2>Query Optimization</h2><p>Write efficient SQL queries by understanding EXPLAIN plans and using proper JOIN strategies.</p><h2>Configuration Tuning</h2><p>Optimize your MySQL configuration for better performance. Key parameters include innodb_buffer_pool_size, query_cache_size, and max_connections.</p><h2>Backup and Maintenance</h2><p>Regular backups and maintenance are essential for database health. Set up automated backup schedules.</p><h2>Conclusion</h2><p>With these optimization techniques, your MySQL database will perform at its best.</p>',
                'short_description' => 'Learn the best practices for optimizing MySQL databases, including indexing, query optimization, and configuration tuning.',
                'meta_title' => 'MySQL Database Optimization - Complete Guide',
                'meta_description' => 'Master MySQL database optimization with this comprehensive guide covering indexing, query optimization, configuration tuning, and more.',
                'keywords' => 'mysql, database, optimization, performance, indexing',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'Building RESTful APIs with Laravel',
                'content' => '<h2>Introduction</h2><p>RESTful APIs are the backbone of modern web applications. Laravel makes it easy to build robust APIs.</p><h2>Setting Up Routes</h2><p>Use Route::apiResource() to quickly set up RESTful routes for your resources.</p><h2>Request Validation</h2><p>Laravel provides powerful validation features to ensure your API receives the right data.</p><h2>Authentication</h2><p>Implement API authentication using Laravel Sanctum or Passport for secure access.</p><h2>Response Formatting</h2><p>Return consistent JSON responses using API resources and custom response helpers.</p><h2>Conclusion</h2><p>Building APIs with Laravel is efficient and enjoyable. Start building your API today!</p>',
                'short_description' => 'A step-by-step guide to building RESTful APIs with Laravel, covering routes, validation, authentication, and response formatting.',
                'meta_title' => 'Building RESTful APIs with Laravel - Step by Step',
                'meta_description' => 'Learn how to build robust RESTful APIs using Laravel, with coverage of routes, validation, authentication, and response formatting.',
                'keywords' => 'laravel, api, rest, restful, development',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Modern CSS Techniques for Beautiful Websites',
                'content' => '<h2>Introduction</h2><p>CSS has evolved significantly. Modern CSS techniques allow you to create stunning websites with less code.</p><h2>CSS Grid Layout</h2><p>CSS Grid is a powerful layout system that makes complex layouts simple and intuitive.</p><h2>Flexbox</h2><p>Flexbox provides efficient layout control for one-dimensional layouts.</p><h2>CSS Variables</h2><p>Custom properties (CSS variables) make your stylesheets more maintainable and flexible.</p><h2>Animations</h2><p>Create smooth, performant animations using CSS transitions and keyframes.</p><h2>Conclusion</h2><p>Master these modern CSS techniques to build beautiful, responsive websites.</p>',
                'short_description' => 'Explore modern CSS techniques including Grid, Flexbox, CSS Variables, and animations to build beautiful websites.',
                'meta_title' => 'Modern CSS Techniques for Beautiful Websites',
                'meta_description' => 'Discover modern CSS techniques like Grid, Flexbox, CSS Variables, and animations to create stunning websites.',
                'keywords' => 'css, web design, frontend, grid, flexbox',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'JavaScript Fundamentals: A Beginner\'s Guide',
                'content' => '<h2>Introduction</h2><p>JavaScript is the language of the web. This beginner\'s guide will help you understand the fundamentals.</p><h2>Variables and Data Types</h2><p>Learn about let, const, var, and the different data types in JavaScript.</p><h2>Functions</h2><p>Functions are the building blocks of JavaScript. Learn how to create and use them effectively.</p><h2>Objects and Arrays</h2><p>Understand how to work with objects and arrays, the fundamental data structures in JavaScript.</p><h2>DOM Manipulation</h2><p>Learn how to interact with the Document Object Model to create dynamic web pages.</p><h2>Conclusion</h2><p>With these fundamentals, you are ready to start building interactive web applications.</p>',
                'short_description' => 'A complete beginner\'s guide to JavaScript fundamentals covering variables, functions, objects, and DOM manipulation.',
                'meta_title' => 'JavaScript Fundamentals - Beginner\'s Guide',
                'meta_description' => 'Learn JavaScript fundamentals with this beginner-friendly guide covering variables, functions, objects, arrays, and DOM manipulation.',
                'keywords' => 'javascript, js, programming, web development, beginner',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Understanding MVC Architecture in Web Development',
                'content' => '<h2>Introduction</h2><p>Model-View-Controller (MVC) is a software architectural pattern that separates an application into three main components.</p><h2>The Model</h2><p>The Model represents the data layer and business logic of your application.</p><h2>The View</h2><p>The View is responsible for presenting data to the user. It handles the UI layer.</p><h2>The Controller</h2><p>The Controller acts as an intermediary between Model and View, handling user input.</p><h2>Benefits of MVC</h2><p>MVC promotes code organization, reusability, and separation of concerns.</p><h2>Conclusion</h2><p>Understanding MVC is essential for modern web development, especially with frameworks like Laravel.</p>',
                'short_description' => 'Learn about MVC architecture and how it helps organize web applications for better maintainability and scalability.',
                'meta_title' => 'Understanding MVC Architecture',
                'meta_description' => 'A comprehensive explanation of Model-View-Controller (MVC) architecture and its benefits in web development.',
                'keywords' => 'mvc, architecture, design pattern, laravel, web development',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Security Best Practices for Laravel Applications',
                'content' => '<h2>Introduction</h2><p>Security is paramount in web development. Laravel comes with many built-in security features.</p><h2>CSRF Protection</h2><p>Laravel automatically protects your application from cross-site request forgery attacks.</p><h2>SQL Injection Prevention</h2><p>Laravel\'s Eloquent ORM uses prepared statements to prevent SQL injection attacks.</p><h2>XSS Protection</h2><p>Blade templating engine automatically escapes output to prevent XSS attacks.</p><h2>Authentication and Authorization</h2><p>Use Laravel\'s built-in authentication and authorization features to protect your routes.</p><h2>Conclusion</h2><p>Following these security practices will help keep your Laravel application safe.</p>',
                'short_description' => 'Learn essential security best practices for Laravel applications, including CSRF, SQL injection, and XSS protection.',
                'meta_title' => 'Security Best Practices for Laravel',
                'meta_description' => 'Protect your Laravel applications with these essential security best practices covering CSRF, SQL injection, XSS, and more.',
                'keywords' => 'security, laravel, csrf, xss, sql injection',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'The Art of Writing Clean and Maintainable Code',
                'content' => '<h2>Introduction</h2><p>Writing clean code is a skill that every developer should master. It makes your code easier to read, maintain, and debug.</p><h2>Meaningful Names</h2><p>Use descriptive names for variables, functions, and classes that reveal intent.</p><h2>Keep Functions Small</h2><p>Functions should do one thing and do it well. Keep them small and focused.</p><h2>Comments</h2><p>Write comments that explain why, not what. Good code should be self-documenting.</p><h2>Code Formatting</h2><p>Consistent formatting improves readability. Use tools like Laravel Pint for PHP.</p><h2>Conclusion</h2><p>Clean code is not just about making the computer happy; it\'s about making your teammates happy too.</p>',
                'short_description' => 'Master the art of writing clean, maintainable code with best practices for naming, functions, comments, and formatting.',
                'meta_title' => 'Writing Clean and Maintainable Code',
                'meta_description' => 'Learn the art of writing clean, maintainable code with best practices for naming conventions, functions, comments, and formatting.',
                'keywords' => 'clean code, best practices, programming, maintainability',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Introduction to Bootstrap 5 for Responsive Design',
                'content' => '<h2>Introduction</h2><p>Bootstrap 5 is the world\'s most popular CSS framework for building responsive, mobile-first websites.</p><h2>Grid System</h2><p>Bootstrap\'s grid system uses flexbox to create responsive layouts with ease.</p><h2>Components</h2><p>Bootstrap provides a rich set of pre-built components including navbars, cards, modals, and more.</p><h2>Utilities</h2><p>Utility classes help you quickly style elements without writing custom CSS.</p><h2>Customization</h2><p>Customize Bootstrap using CSS variables and SASS to match your brand.</p><h2>Conclusion</h2><p>Bootstrap 5 makes responsive web design accessible to everyone.</p>',
                'short_description' => 'Get started with Bootstrap 5 and learn how to build responsive, mobile-first websites with this popular CSS framework.',
                'meta_title' => 'Introduction to Bootstrap 5 for Responsive Design',
                'meta_description' => 'Learn Bootstrap 5 fundamentals including the grid system, components, utilities, and customization for responsive web design.',
                'keywords' => 'bootstrap, css, responsive, design, frontend',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Version Control with Git: A Practical Guide',
                'content' => '<h2>Introduction</h2><p>Git is the most widely used version control system. This practical guide will help you master Git fundamentals.</p><h2>Basic Commands</h2><p>Learn essential Git commands: init, add, commit, push, pull, and clone.</p><h2>Branching Strategy</h2><p>Understand different branching strategies and when to use them.</p><h2>Resolving Conflicts</h2><p>Learn how to handle merge conflicts effectively.</p><h2>Best Practices</h2><p>Follow Git best practices for commit messages, branching, and collaboration.</p><h2>Conclusion</h2><p>Git is an essential tool for modern software development. Master it to improve your workflow.</p>',
                'short_description' => 'A practical guide to Git version control covering basic commands, branching strategies, and best practices.',
                'meta_title' => 'Version Control with Git - Practical Guide',
                'meta_description' => 'Master Git version control with this practical guide covering basic commands, branching strategies, conflict resolution, and best practices.',
                'keywords' => 'git, version control, github, branching, collaboration',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Exploring the World of Artificial Intelligence',
                'content' => '<h2>Introduction</h2><p>Artificial Intelligence is transforming every industry. Learn about the exciting world of AI and its applications.</p><h2>Machine Learning</h2><p>Machine Learning is a subset of AI that enables systems to learn from data.</p><h2>Deep Learning</h2><p>Deep Learning uses neural networks with multiple layers to solve complex problems.</p><h2>Natural Language Processing</h2><p>NLP enables computers to understand and generate human language.</p><h2>Computer Vision</h2><p>Computer Vision allows machines to interpret and understand visual information.</p><h2>Conclusion</h2><p>AI is reshaping our world. Understanding its fundamentals is becoming increasingly important.</p>',
                'short_description' => 'Explore the fascinating world of Artificial Intelligence, from machine learning to deep learning and their real-world applications.',
                'meta_title' => 'Exploring Artificial Intelligence - A Beginner\'s Guide',
                'meta_description' => 'Discover the world of Artificial Intelligence, covering machine learning, deep learning, NLP, and computer vision for beginners.',
                'keywords' => 'ai, artificial intelligence, machine learning, deep learning, technology',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Docker for PHP Developers: Getting Started',
                'content' => '<h2>Introduction</h2><p>Docker simplifies application deployment by using containers. This guide helps PHP developers get started with Docker.</p><h2>What is Docker?</h2><p>Docker is a platform for developing, shipping, and running applications in containers.</p><h2>Dockerfile</h2><p>Create a Dockerfile to define your application environment.</p><h2>Docker Compose</h2><p>Use Docker Compose to manage multi-container applications.</p><h2>PHP with Docker</h2><p>Learn how to containerize your PHP applications for consistent development and deployment.</p><h2>Conclusion</h2><p>Docker is an essential tool for modern PHP development. Start containerizing your apps today.</p>',
                'short_description' => 'A beginner\'s guide to Docker for PHP developers, covering containers, Dockerfiles, and Docker Compose.',
                'meta_title' => 'Docker for PHP Developers - Getting Started Guide',
                'meta_description' => 'Learn Docker fundamentals for PHP development, including containers, Dockerfiles, Docker Compose, and best practices.',
                'keywords' => 'docker, php, containers, devops, deployment',
                'status' => 'draft',
                'is_featured' => false,
            ],
            [
                'title' => 'The Complete Guide to Web Accessibility',
                'content' => '<h2>Introduction</h2><p>Web accessibility ensures that websites are usable by everyone, including people with disabilities.</p><h2>Why Accessibility Matters</h2><p>Accessibility is not just about compliance; it\'s about inclusivity and reaching a wider audience.</p><h2>WCAG Guidelines</h2><p>The Web Content Accessibility Guidelines provide a framework for creating accessible content.</p><h2>Accessible HTML</h2><p>Use semantic HTML elements and proper ARIA attributes to improve accessibility.</p><h2>Testing for Accessibility</h2><p>Use tools like WAVE, axe, and Lighthouse to test your website\'s accessibility.</p><h2>Conclusion</h2><p>Making your website accessible benefits everyone and is the right thing to do.</p>',
                'short_description' => 'Learn about web accessibility best practices, WCAG guidelines, and how to make your websites inclusive for all users.',
                'meta_title' => 'Complete Guide to Web Accessibility',
                'meta_description' => 'A comprehensive guide to web accessibility covering WCAG guidelines, accessible HTML, ARIA, and testing tools.',
                'keywords' => 'accessibility, a11y, wcag, inclusive design, web',
                'status' => 'draft',
                'is_featured' => false,
            ],
            [
                'title' => 'Mastering Laravel Eloquent: Advanced Techniques',
                'content' => '<h2>Introduction</h2><p>Eloquent is Laravel\'s powerful ORM. Take your skills to the next level with these advanced techniques.</p><h2>Eager Loading</h2><p>Use eager loading to solve the N+1 query problem and optimize your database queries.</p><h2>Accessors and Mutators</h2><p>Transform attribute values when retrieving or setting them on Eloquent models.</p><h2>Query Scopes</h2><p>Create reusable query constraints with local and global scopes.</p><h2>Relationships</h2><p>Master Eloquent relationships including has-many-through and polymorphic relations.</p><h2>Conclusion</h2><p>These advanced Eloquent techniques will make you a more effective Laravel developer.</p>',
                'short_description' => 'Master advanced Laravel Eloquent techniques including eager loading, accessors, mutators, query scopes, and complex relationships.',
                'meta_title' => 'Mastering Laravel Eloquent - Advanced Techniques',
                'meta_description' => 'Take your Laravel Eloquent skills to the next level with advanced techniques covering eager loading, accessors, mutators, and relationships.',
                'keywords' => 'laravel, eloquent, orm, database, advanced',
                'status' => 'draft',
                'is_featured' => false,
            ],
        ];

        $imageUrls = [
            'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=500&fit=crop',
            'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&h=500&fit=crop',
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=500&fit=crop',
            'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=800&h=500&fit=crop',
            'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=800&h=500&fit=crop',
        ];

        $tagIds = $tags->pluck('id')->toArray();

        foreach ($blogData as $index => $data) {
            $category = $categories->random();
            $user = $index === 0 ? $admin : $users->random();

            $blog = Blog::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . uniqid(),
                'category_id' => $category->id,
                'user_id' => $user->id,
                'featured_image' => $imageUrls[$index % count($imageUrls)],
                'content' => $data['content'],
                'short_description' => $data['short_description'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
                'keywords' => $data['keywords'],
                'status' => $data['status'],
                'is_featured' => $data['is_featured'],
                'views' => rand(50, 2000),
                'published_at' => $data['status'] === 'published' ? now()->subDays(rand(1, 60)) : null,
            ]);

            $randomTagIds = array_intersect_key($tagIds, array_flip(array_rand($tagIds, rand(2, 5))));
            $blog->tags()->attach($randomTagIds);
        }
    }
}
