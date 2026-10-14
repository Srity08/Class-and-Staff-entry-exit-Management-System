
<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$user_id = trim($_POST["user_id"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

$stmt = $conn->prepare(
    "SELECT id, user_id, full_name, role, semester, password_hash
     FROM users
     WHERE user_id = ? AND role = ?"
);

$stmt->bind_param("ss", $user_id, $role);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user["password_hash"])) {
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["login_id"] = $user["user_id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["role"] = $user["role"];
    $_SESSION["semester"] = $user["semester"];

    header("Location: dashboard.php");
    exit;
}

echo "Invalid User ID, password, or role.";
echo '<p><a href="index.php">Try Again</a></p>';

$stmt->close();
$conn->close();
?>
