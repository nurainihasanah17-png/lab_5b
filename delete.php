
<?php
session_start();
require "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")
        || empty($_SESSION["csrf"])) {
        die("Invalid request.");
    }

    $matric = $_POST["matric"];

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();

    if ($_SESSION["matric"] === $matric) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

header("Location: users.php");
exit();
?>
