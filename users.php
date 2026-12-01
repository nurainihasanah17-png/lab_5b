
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

$result = $conn->query("SELECT matric, name, role FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>List of Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>List of Users</h2>

<p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?></p>

<table border="1" cellpadding="10">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Access Level</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row["matric"]); ?></td>
        <td><?php echo htmlspecialchars($row["name"]); ?></td>
        <td><?php echo htmlspecialchars($row["role"]); ?></td>
        <td>
            <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">
                Update
            </a>

            <form action="delete.php" method="POST" 
                  style="display:inline;"
                  onsubmit="return confirm('Are you sure you want to delete this user?');">

                <input type="hidden" name="matric" 
                       value="<?php echo htmlspecialchars($row["matric"]); ?>">

                <input type="hidden" name="csrf" 
                       value="<?php echo $_SESSION["csrf"]; ?>">

                <button type="submit">Delete</button>

            </form>
        </td>
    </tr>

    <?php } ?>

</table>

<br>
<a href="register.php">Register New User</a>

<br><br>

<a href="logout.php">Logout</a>

</body>
</html>
