
<?php
require __DIR__ . '/connect.php';

$errors = [];
$success = false;

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid course ID.');
}

// Get existing course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseImage
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$title = $course['CourseTitle'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course title is required and must be under 150 characters.';
    }

    // Image upload settings
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save new image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {

        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseTitle = :title,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'image' => $imageFile,
                'id' => $id,
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($course['CourseImage'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($course['CourseImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            $success = true;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <?php if ($success): ?>

        <p>Course updated successfully!</p>
        <p><a href="index.php">Back to courses</a></p>

    <?php else: ?>

        <?php if ($errors): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="title">Course Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <br><br>

            <label for="file">
                Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <br><br>

            <button type="submit">Update Course</button>

        </form>

        <p><a href="index.php">Cancel</a></p>

    <?php endif; ?>

</body>
</html>
