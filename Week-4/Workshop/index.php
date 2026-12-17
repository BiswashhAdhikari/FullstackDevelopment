
<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

// Search
$search = trim($_GET['search'] ?? '');

// Filter
$filter = trim($_GET['filter'] ?? '');

// Pagination
$limit = 10;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(COALESCE(NULLIF(CourseTitle, ""), CourseName) LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'COALESCE(NULLIF(CourseLevel, ""), level) = :filter';
    $params['filter'] = $filter;
}

$whereSQL = '';

if ($where) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}

// Count matching courses
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Courses' . $whereSQL
);

$countStmt->execute($params);

$totalCourses = (int) $countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(1, (int) ceil($totalCourses / $limit));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

// Get courses for current page
$sql = '
    SELECT
        CourseID,
        COALESCE(NULLIF(CourseTitle, ""), CourseName) AS title,
        CourseDescription,
        CourseImage,
        COALESCE(NULLIF(CourseLevel, ""), level) AS course_level,
        COALESCE(NULLIF(CourseWeeks, ""), Length) AS course_length,
        CourseBenefits
    FROM Courses
' . $whereSQL . '
    ORDER BY CourseID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$featuredCourses = $stmt->fetchAll();

// Assign fallback images to the three main courses
foreach ($featuredCourses as &$course) {

    $title = strtolower(trim($course['title'] ?? ''));

    if (!empty($course['CourseImage'])) {

        // Uploaded images are stored in uploads/
        $imageName = basename($course['CourseImage']);

        if (is_file(__DIR__ . '/uploads/' . $imageName)) {
            $course['CourseImage'] = 'uploads/' . $imageName;
        }

    } else {

        if ($title === 'python') {
            $course['CourseImage'] = 'Python-logo.png';
        } elseif ($title === 'java') {
            $course['CourseImage'] = 'images.png';
        } elseif ($title === 'c++') {
            $course['CourseImage'] = '34e3b0e3-c-introduction.jpg';
        }
    }
}

unset($course);

// Get beginner courses from current page
$beginnerCourses = [];

foreach ($featuredCourses as $course) {
    if (strtolower($course['course_level'] ?? '') === 'beginner') {
        $beginnerCourses[] = $course;
    }
}

// Calculate total course weeks
$totalWeeks = 0;

foreach ($featuredCourses as $course) {
    $totalWeeks += (int) $course['course_length'];
}

// Get available course levels
$levelStmt = $pdo->query(
    'SELECT DISTINCT COALESCE(NULLIF(CourseLevel, ""), level) AS course_level
     FROM Courses
     WHERE COALESCE(NULLIF(CourseLevel, ""), level) IS NOT NULL
     ORDER BY course_level'
);

$courseLevels = $levelStmt->fetchAll(PDO::FETCH_COLUMN);

// Preserve search and filter when changing pages
$queryString = http_build_query([
    'search' => $search,
    'filter' => $filter
]);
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
                <a href="add.php">Add Course</a>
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

            <!-- Search and Filter Form -->
            <form method="GET" action="index.php">

                <label for="search">Search Courses:</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Enter course title"
                    value="<?= htmlspecialchars($search) ?>"
                >

                <label for="filter">Filter by Level:</label>

                <select name="filter" id="filter">

                    <option value="">All Levels</option>

                    <?php foreach ($courseLevels as $level): ?>

                        <option
                            value="<?= htmlspecialchars($level) ?>"
                            <?= $filter === $level ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($level) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Clear</a>

            </form>

            <p>
                Total matching courses: <?= $totalCourses ?>
            </p>

            <div class="course-container">

                <?php if (!$featuredCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <div class="course-image">

                            <?php if (!empty($course['CourseImage'])): ?>
                                <img
                                    src="<?= htmlspecialchars($course['CourseImage']) ?>"
                                    alt="<?= htmlspecialchars($course['title']) ?>"
                                >
                            <?php endif; ?>

                        </div>

                        <h2>
                            <?= htmlspecialchars($course['title'] ?? '') ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($course['CourseDescription'] ?? '') ?>
                        </p>

                        <h3>
                            Course Level:
                            <?= htmlspecialchars($course['course_level'] ?? '') ?>
                        </h3>

                        <p>
                            Course Length:
                            <?= htmlspecialchars($course['course_length'] ?? '') ?>
                        </p>

                        <h3>Benefits</h3>

                        <p>
                            <?= htmlspecialchars($course['CourseBenefits'] ?? '') ?>
                        </p>

                        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>

                        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>

                    </article>

                <?php endforeach; ?>

            </div>

            <!-- Pagination -->
            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="?<?= htmlspecialchars($queryString) ?>&page=<?= $page - 1 ?>">
                        Previous
                    </a>

                <?php endif; ?>

                <span>
                    Page <?= $page ?> of <?= $totalPages ?>
                </span>

                <?php if ($page < $totalPages): ?>

                    <a href="?<?= htmlspecialchars($queryString) ?>&page=<?= $page + 1 ?>">
                        Next
                    </a>

                <?php endif; ?>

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

                <?php if (!$beginnerCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <div class="course-image">

                            <?php if (!empty($course['CourseImage'])): ?>
                                <img
                                    src="<?= htmlspecialchars($course['CourseImage']) ?>"
                                    alt="<?= htmlspecialchars($course['title']) ?>"
                                >
                            <?php endif; ?>

                        </div>

                        <h2>
                            <?= htmlspecialchars($course['title'] ?? '') ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($course['CourseDescription'] ?? '') ?>
                        </p>

                        <h3>
                            Course Level:
                            <?= htmlspecialchars($course['course_level'] ?? '') ?>
                        </h3>

                        <p>
                            Course Length:
                            <?= htmlspecialchars($course['course_length'] ?? '') ?>
                        </p>

                        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>

                        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Course at a Glance -->
        <section class="about">

            <h2>Course at a Glance</h2>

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
