
<?php
require "db.php";

$user_id = "STU001";
$full_name = "Test Student";
$role = "student";
$semester = "3rd";
$password = "Student@123";

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (user_id, full_name, role, semester, password_hash)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssss",
    $user_id,
    $full_name,
    $role,
    $semester,
    $password_hash
);

if ($stmt->execute()) {
    echo "Test student created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
