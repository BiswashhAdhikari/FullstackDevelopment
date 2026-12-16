<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Python Language",
        "description" => "Python is a high-level, general-purpose programming language that emphasizes code readability, simplicity, and ease of use.",
        "image" => "Python-logo.png",
        "alt" => "Python programming language logo",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "benefits" => [
            "Easy to read and learn",
            "High versatility",
            "Rich ecosystem"
        ]
    ],

    [
        "title" => "Java Language",
        "description" => "Java is a high-level, general-purpose, object-oriented programming language. It follows the principle of write once, run anywhere.",
        "image" => "images.png",
        "alt" => "Java programming language logo",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "benefits" => [
            "Career longevity",
            "Teaches strong fundamentals",
            "Massive community support"
        ]
    ],

    [
        "title" => "C++ Language",
        "description" => "C++ is a high-level, general-purpose programming language. It supports object-oriented and generic programming.",
        "image" => "34e3b0e3-c-introduction.jpg",
        "alt" => "C++ programming language illustration",
        "category" => [
            "Level" => "Advanced",
            "Length" => "5 weeks"
        ],
        "benefits" => [
            "Advanced technology",
            "Game development",
            "Language versatility"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header section top -->
    <header class="top-site">

        <nav>

            <a href="#home" class="logo">
                E-learning <span>Platform</span>
            </a>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#contact">Contact</a>
            </div>

        </nav>

    </header>

    <main>

        <!-- Welcome Section -->
        <section class="info" id="home">

            <div class="info-text">

                <p class="small-title">
                    WELCOME TO OUR LEARNING PLATFORM
                </p>

                <h1>Learn Anytime, Anywhere.</h1>

                <p>
                    Hi friends! Our goal is to make education accessible,
                    simple, and enjoyable for everyone. We provide a wide
                    range of online courses in programming and technology,
                    helping students develop new skills and expand their
                    knowledge.

                    Whether you are a beginner or an experienced learner,
                    our platform offers opportunities to learn at your own
                    pace and build skills for your future career.
                </p>

                <a href="#courses" class="main-btn">
                    Explore Courses
                </a>

            </div>

            <figure class="welcome-image">

                <img src="eLearning-visual.png"
                     alt="Students learning through an online platform">

                <figcaption>
                    Learn new skills and build your future.
                </figcaption>

            </figure>

        </section>

        <!-- About Section -->
        <section class="about" id="about">

            <h2>About Our Platform</h2>

            <p>
                Our E-learning platform provides useful educational
                materials and programming resources for students.
                We believe that learning technology can create
                better opportunities for the future.
            </p>

        </section>

        <!-- Courses Section -->
        <section class="course-section" id="courses">

            <div class="section-heading">

                <p>OUR PROGRAMMING COURSES</p>

                <h1>Select Your Programming Language</h1>

                <p>
                    Choose a course and start your learning journey.
                </p>

            </div>

            <div class="course-container">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <div class="course-image">

                            <img src="<?= $course["image"] ?>"
                                 alt="<?= $course["alt"] ?>">

                        </div>

                        <h2><?= $course["title"] ?></h2>

                        <p>
                            <?= $course["description"] ?>
                        </p>

                        <h3>Why should you learn <?= $course["title"] ?>?</h3>

                        <ul>

                            <?php foreach ($course["benefits"] as $benefit): ?>

                                <li><?= $benefit ?></li>

                            <?php endforeach; ?>

                        </ul>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Beginner Courses Section -->
        <section class="course-section">

            <div class="section-heading">

                <p>BEGINNER COURSES</p>

                <h1>Courses for Beginners</h1>

                <p>
                    Start learning with beginner-friendly programming courses.
                </p>

            </div>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <div class="course-image">

                            <img src="<?= $course["image"] ?>"
                                 alt="<?= $course["alt"] ?>">

                        </div>

                        <h2><?= $course["title"] ?></h2>

                        <p>
                            <?= $course["description"] ?>
                        </p>

                        <h3>Course Level: <?= $course["category"]["Level"] ?></h3>

                        <p>
                            Course Length:
                            <?= formatDuration((int) $course["category"]["Length"]) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Course at a Glance -->
        <section class="about">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= $summary ?></li>

                <?php endforeach; ?>

            </ul>

            <p>
                Total study time: <?= $totalWeeks ?> weeks
            </p>

        </section>

        <!-- Learning Resources -->
        <section class="resource-layout" id="resources">

            <div class="resource-content">

                <h2>Learning Resources</h2>

                <p>
                    Explore additional learning materials to improve
                    your programming knowledge.
                </p>

                <ul>

                    <li>
                        <a href="https://www.python.org/about/gettingstarted/"
                           target="_blank">
                            Python Learning Resources
                        </a>
                    </li>

                    <li>
                        <a href="https://dev.java/learn/"
                           target="_blank">
                            Java Learning Resources
                        </a>
                    </li>

                    <li>
                        <a href="https://www.learncpp.com/"
                           target="_blank">
                            C++ Learning Resources
                        </a>
                    </li>

                </ul>

                <!-- Video Section -->
                <h2>Video</h2>

                <p>
                    Watch educational content to understand
                    programming concepts.
                </p>

                <video controls width="100%">

                    <source src="32767-394004551.mp4">

                </video>

                <!-- Audio Section -->
                <h2>Audio</h2>

                <audio controls>

                    <source src="mfcc-educational-background-music-321976.mp3"
                            type="audio/mpeg">

                </audio>

            </div>

            <!-- Sidebar -->
            <aside class="sidebar">

                <h2>Study Information</h2>

                <h3>Learning Tips</h3>

                <ul>
                    <li>Practice every day</li>
                    <li>Make your own notes</li>
                    <li>Complete small projects</li>
                    <li>Learn step by step</li>
                </ul>

                <div class="announcement">

                    <h3>Announcement</h3>

                    <p>
                        Start your programming journey today
                        and develop new technical skills.
                    </p>

                </div>

            </aside>

        </section>

    </main>

    <!-- Footer -->
    <footer id="contact">

        <h2>E-learning Platform</h2>

        <p>
            Learn Anytime, Anywhere, and Build Your Future with Us!
        </p>

        <p>
            © 2026 E-learning Platform. All rights reserved.
        </p>

    </footer>

</body>
</html>