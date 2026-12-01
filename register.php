
<?php
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    if (!in_array($role, ["student", "lecturer"], true)) {
        die("Invalid role.");
    }

    $stmt = $conn->prepare(
        "INSERT INTO users (matric, name, password, role)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    try {
        $stmt->execute();
        $message = "Registration successful!";
    } catch (mysqli_sql_exception $e) {
        $message = "Registration failed. Please check your details.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>User Registration</h2>

    <form method="POST">

        Matric:
        <input type="text" name="matric" maxlength="10" required>
        <br><br>

        Name:
        <input type="text" name="name" maxlength="100" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>
        <br><br>

        <button type="submit">Submit</button>

    </form>

    <p><?php echo $message; ?></p>

</body>
</html>
