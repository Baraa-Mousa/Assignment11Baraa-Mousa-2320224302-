<?php
require_once "db.php";

$perPage = 10;

$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$countStmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = $countStmt->fetchColumn();

$totalPages = ceil($totalStudents / $perPage);

if ($totalPages == 0) {
    $totalPages = 1;
}

$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #0f0f1a;
            color: #e0e0e0;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #ce93d8;
        }

        .header h1 {
            color: white;
            margin: 0;
        }

        .header span {
            color: #ce93d8;
        }

        .header p {
            color: #aaa;
        }

        .nav {
            margin-top: 15px;
        }

        .nav a,
        .btn {
            background: #ce93d8;
            color: #1a1a2e;
            padding: 9px 13px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            display: inline-block;
            margin: 3px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px;
        }

        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        h2 {
            color: #ce93d8;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-align: left;
        }

        th {
            color: #ce93d8;
        }

        .danger {
            background: #f44336;
            color: white;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: white;
        }

        .success {
            background: #4caf50;
        }

        .error {
            background: #f44336;
        }

        .pagination {
            text-align: center;
            margin-top: 20px;
        }

        .pagination a {
            color: #e0e0e0;
            border: 1px solid rgba(255,255,255,0.08);
            padding: 8px 12px;
            text-decoration: none;
            margin: 3px;
            border-radius: 6px;
        }

        .pagination .active {
            background: #ce93d8;
            color: #1a1a2e;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: #777;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 25px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Student <span>Management System</span></h1>
    <p>Week 13 - Task 01: CRUD with PHP + MySQL PDO</p>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
        <a href="search.php">Search</a>
    </div>
</div>

<div class="container">

    <?php showFlash(); ?>

    <div class="card">
        <h2>Students List</h2>
        <p>Total Students: <?php echo clean($totalStudents); ?></p>
        <a class="btn" href="add.php">Add New Student</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Major</th>
            <th>Phone</th>
            <th>GPA</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo clean($student["id"]); ?></td>
                <td><?php echo clean($student["name"]); ?></td>
                <td><?php echo clean($student["email"]); ?></td>
                <td><?php echo clean($student["major"]); ?></td>
                <td><?php echo clean($student["phone"]); ?></td>
                <td><?php echo clean($student["gpa"]); ?></td>
                <td>
                    <a class="btn" href="edit.php?id=<?php echo $student["id"]; ?>">Edit</a>
                    <a class="btn danger" href="delete.php?id=<?php echo $student["id"]; ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="index.php?page=<?php echo $page - 1; ?>">Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="<?php echo ($i == $page) ? 'active' : ''; ?>" href="index.php?page=<?php echo $i; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="index.php?page=<?php echo $page + 1; ?>">Next</a>
        <?php endif; ?>
    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>