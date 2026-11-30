<?php
require_once "db.php";

function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$stmt = $pdo->query(
    "SELECT student_id, student_number, first_name, last_name, email, course, year_level
     FROM students
     ORDER BY student_id ASC"
);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f4f4f4; }
        .btn-danger {
            background: #b91c1c;
            color: #fff;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-danger:hover { background: #991b1b; }
        .notice {
            background: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Students</h1>

    <?php if (($_GET["message"] ?? "") === "deleted"): ?>
        <div class="notice">Student record deleted.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= e($student["student_id"]) ?></td>
                        <td><?= e($student["student_number"]) ?></td>
                        <td><?= e($student["first_name"] . " " . $student["last_name"]) ?></td>
                        <td><?= e($student["email"]) ?></td>
                        <td><?= e($student["course"]) ?></td>
                        <td><?= e($student["year_level"]) ?></td>
                        <td>
                            <form action="delete.php"
                                  method="POST"
                                  onsubmit="return confirm('Delete this student?');">
                                <input type="hidden"
                                       name="student_id"
                                       value="<?= e($student["student_id"]) ?>">
                                <button type="submit" class="btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No student records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>