
<?php
require_once "db.php";

// Get and validate student ID
$id = filter_var(
    $_GET["id"] ?? "",
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null || $id <= 0) {
    die("Invalid student ID.");
}

// Retrieve student record
$sql = "SELECT * FROM students WHERE student_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student record not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4>Edit Student Information</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden"
                       name="student_id"
                       value="<?= e($student['student_id']) ?>">

                <div class="mb-3">
                    <label class="form-label">Student Number</label>
                    <input type="text"
                           name="student_number"
                           class="form-control"
                           value="<?= e($student['student_number']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text"
                           name="first_name"
                           class="form-control"
                           value="<?= e($student['first_name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text"
                           name="last_name"
                           class="form-control"
                           value="<?= e($student['last_name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= e($student['email']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Course</label>
                    <select name="course" class="form-select" required>
                        <option value="">Select Course</option>

                        <option value="BSIT"
                            <?= $student['course'] === 'BSIT' ? 'selected' : '' ?>>
                            BSIT
                        </option>

                        <option value="BSCS"
                            <?= $student['course'] === 'BSCS' ? 'selected' : '' ?>>
                            BSCS
                        </option>

                        <option value="BSIS"
                            <?= $student['course'] === 'BSIS' ? 'selected' : '' ?>>
                            BSIS
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Year Level</label>
                    <select name="year_level" class="form-select" required>
                        <option value="">Select Year</option>

                        <option value="1"
                            <?= (int)$student['year_level'] === 1 ? 'selected' : '' ?>>
                            First Year
                        </option>

                        <option value="2"
                            <?= (int)$student['year_level'] === 2 ? 'selected' : '' ?>>
                            Second Year
                        </option>

                        <option value="3"
                            <?= (int)$student['year_level'] === 3 ? 'selected' : '' ?>>
                            Third Year
                        </option>

                        <option value="4"
                            <?= (int)$student['year_level'] === 4 ? 'selected' : '' ?>>
                            Fourth Year
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update Student
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
