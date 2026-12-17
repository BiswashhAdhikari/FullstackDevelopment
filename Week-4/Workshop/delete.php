
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

// Get course details before deleting
$stmt = $pdo->prepare(
    'SELECT CourseImage FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

try {

    // Delete course from database
    $stmt = $pdo->prepare(
        'DELETE FROM Courses WHERE CourseID = :id'
    );

    $stmt->execute(['id' => $id]);

    // Delete uploaded image after successful database deletion
    if (!empty($course['CourseImage'])) {

        $imagePath = __DIR__ . '/uploads/'
            . basename($course['CourseImage']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    // Redirect to homepage
    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        exit('Cannot delete this course because it has connected resources.');
    }

    exit('Something went wrong while deleting the course.');
}
