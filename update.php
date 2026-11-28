
<?php

require_once "db.php";

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Get submitted values
$student_id = filter_var(
    $_POST["student_id"] ?? "",
    FILTER_VALIDATE_INT
);

$student_number = trim($_POST["student_number"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");

$year_level = filter_var(
    $_POST["year_level"] ?? "",
    FILTER_VALIDATE_INT
);

// Validate student ID
if ($student_id === false || $student_id === null || $student_id <= 0) {
    die("Invalid student ID.");
}

// Allowed courses
$allowed_courses = ["BSIT", "BSCS", "BSIS"];

// Validate submitted information
if (
    $student_number === "" ||
    $first_name === "" ||
    $last_name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($course, $allowed_courses, true) ||
    !in_array($year_level, [1, 2, 3, 4], true)
) {
    die("Invalid input. Please check the submitted information.");
}

try {

    // Update student record
    $sql = "UPDATE students
            SET student_number = ?,
                first_name = ?,
                last_name = ?,
                email = ?,
                course = ?,
                year_level = ?
            WHERE student_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $student_number,
        $first_name,
        $last_name,
        $email,
        $course,
        $year_level,
        $student_id
    ]);

    // Redirect after successful update
    header("Location: index.php?message=updated");
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        die("Student number or email already exists.");
    }

    die("Unable to update student record.");
}

?>
