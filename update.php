<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $db->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $old_matric);

    if ($stmt->execute()) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

$matric_param = $_GET['matric'];
$stmt = $db->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric_param);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$db->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($user['matric']); ?>">

        <label for="matric">Matric</label>
        <input type="text" name="matric" id="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" required><br><br>

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>

        <label for="role">Access Level</label>
        <input type="text" name="role" id="role" value="<?php echo htmlspecialchars($user['role']); ?>" required><br><br>

        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>