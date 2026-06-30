<?php
require_once "db.php";

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$students = [];

if ($q != "") {
    $search = "%" . $q . "%";

    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE name LIKE :search
        OR email LIKE :search
        OR major LIKE :search
        ORDER BY id DESC
    ");

    $stmt->execute([":search" => $search]);
    $students = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Students</title>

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

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #e0e0e0;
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
    <h1>Search <span>Students</span></h1>
    <p>Search by name, email, or major</p>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
        <a href="search.php">Search</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Search Students</h2>

        <form method="GET">
            <label>Search by name, email, or major</label>
            <input type="text" name="q" value="<?php echo clean($q); ?>" placeholder="Enter search word">

            <button class="btn" type="submit">Search</button>
            <a class="btn gray" href="index.php">Back</a>
        </form>
    </div>

    <?php if ($q != ""): ?>

        <div class="card">
            <h2>Results: <?php echo count($students); ?></h2>
            <p>Search word: <?php echo clean($q); ?></p>
        </div>

        <?php if (count($students) > 0): ?>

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

        <?php else: ?>

            <div class="card">
                No results found.
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>