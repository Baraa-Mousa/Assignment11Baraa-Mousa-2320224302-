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

$error = "";

$name = $student["name"];
$email = $student["email"];
$major = $student["major"];
$phone = $student["phone"];
$gpa = $student["gpa"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $major = trim($_POST["major"]);
    $phone = trim($_POST["phone"]);
    $gpa = trim($_POST["gpa"]);

    if ($name == "" || $email == "" || $major == "" || $gpa == "") {
        $error = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (!is_numeric($gpa) || $gpa < 0 || $gpa > 4) {
        $error = "GPA must be a number between 0 and 4.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE students
                SET name = :name, email = :email, major = :major, phone = :phone, gpa = :gpa
                WHERE id = :id
            ");

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":major" => $major,
                ":phone" => $phone,
                ":gpa" => $gpa,
                ":id" => $id
            ]);

            setFlash("Student updated successfully.");
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "Email already exists or database error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>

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

        .gray {
            background: #555;
            color: white;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: white;
        }

        .error {
            background: #f44336;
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
    <h1>Edit <span>Student</span></h1>
    <p>Update student information</p>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
        <a href="search.php">Search</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Edit Student</h2>

        <?php if ($error != ""): ?>
            <div class="alert error">
                <?php echo clean($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Name *</label>
            <input type="text" name="name" value="<?php echo clean($name); ?>">

            <label>Email *</label>
            <input type="email" name="email" value="<?php echo clean($email); ?>">

            <label>Major *</label>
            <input type="text" name="major" value="<?php echo clean($major); ?>">

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo clean($phone); ?>">

            <label>GPA *</label>
            <input type="number" step="0.01" name="gpa" value="<?php echo clean($gpa); ?>">

            <button class="btn" type="submit">Update</button>
            <a class="btn gray" href="index.php">Cancel</a>
        </form>
    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>