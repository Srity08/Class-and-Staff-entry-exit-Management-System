
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$name = htmlspecialchars($_SESSION["full_name"]);
$role = htmlspecialchars($_SESSION["role"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Department</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #243047;
        }

        header {
            background: #173b68;
            color: white;
            padding: 25px;
            text-align: center;
        }

        main {
            max-width: 650px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px #00000012;
        }

        .card {
            background: #f3f6fb;
            padding: 18px;
            margin-top: 15px;
            border-radius: 8px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #1764aa;
        }
    </style>
</head>
<body>

<header>
    <h1>Smart Department</h1>
    <p>Dashboard</p>
</header>

<main>
    <h2>Welcome, <?php echo $name; ?>!</h2>

    <div class="card">
        <strong>Your Role:</strong>
        <?php echo ucfirst($role); ?>
    </div>

    <?php if ($role === "student"): ?>
        <div class="card">
            <h3>Student Dashboard</h3>
            <p>Your class routine and class status will appear here.</p>
        </div>

    <?php elseif ($role === "teacher"): ?>
        <div class="card">
            <h3>Teacher Dashboard</h3>
            <p>Your class routine and class status controls will appear here.</p>
        </div>

    <?php elseif ($role === "staff"): ?>
        <div class="card">
            <h3>Staff Dashboard</h3>
            <p>Entry, exit and report features will appear here.</p>
        </div>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</main>

</body>
</html>
