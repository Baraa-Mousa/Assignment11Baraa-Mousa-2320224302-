<?php
session_start();

$host = "localhost";
$dbname = "student_management";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function setFlash($message, $type = "success") {
    $_SESSION["flash_message"] = $message;
    $_SESSION["flash_type"] = $type;
}

function showFlash() {
    if (isset($_SESSION["flash_message"])) {
        $message = clean($_SESSION["flash_message"]);
        $type = clean($_SESSION["flash_type"]);

        echo "<div class='alert $type'>$message</div>";

        unset($_SESSION["flash_message"]);
        unset($_SESSION["flash_type"]);
    }
}
?>