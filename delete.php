<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("Student not found.", "error");
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    setFlash("Student deleted successfully.");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Student</title>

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
            border: none;
            cursor: pointer;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 30px 20px;
        }

        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        h2 {
            color: #ce93d8;
            margin-top: 0;
        }

        .danger {
            background: #f44336;
            color: white;
        }

        .gray {
            background: #555;
            color: white;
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
    <h1>Delete <span>Student</span></h1>
    <p>Delete confirmation page</p>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
        <a href="search.php">Search</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Are you sure?</h2>

        <p>You are going to delete this student:</p>

        <br>

        <p><strong>Name:</strong> <?php echo clean($student["name"]); ?></p>
        <p><strong>Email:</strong> <?php echo clean($student["email"]); ?></p>
        <p><strong>Major:</strong> <?php echo clean($student["major"]); ?></p>

        <br>

        <form method="POST">
            <button class="btn danger" type="submit">Yes, Delete</button>
            <a class="btn gray" href="index.php">Cancel</a>
        </form>
    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>