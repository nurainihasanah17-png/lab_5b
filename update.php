
<?php
session_start();
require "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$matric = $_GET["matric"] ?? "";

$stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $role = $_POST["role"];

    if (!in_array($role, ["student", "lecturer"], true)) {
        die("Invalid role.");
    }

    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, role = ? WHERE matric = ?"
    );

    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();

    if ($_SESSION["matric"] === $matric) {
        $_SESSION["name"] = $name;
        $_SESSION["role"] = $role;
    }

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    <input type="hidden" name="csrf" 
           value="<?php echo $_SESSION["csrf"]; ?>">

    Matric:
    <input type="text" 
           value="<?php echo htmlspecialchars($user["matric"]); ?>" 
           readonly>
    <br><br>

    Name:
    <input type="text" name="name" 
           value="<?php echo htmlspecialchars($user["name"]); ?>" 
           maxlength="100" required>
    <br><br>

    Access Level:
    <select name="role">

        <option value="student"
            <?php if ($user["role"] == "student") echo "selected"; ?>>
            Student
        </option>

        <option value="lecturer"
            <?php if ($user["role"] == "lecturer") echo "selected"; ?>>
            Lecturer
        </option>

    </select>

    <br><br>

    <button type="submit">Update</button>

    <a href="users.php">Cancel</a>

</form>

</body>
</html>
