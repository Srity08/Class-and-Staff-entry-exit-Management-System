
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Department Management System</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #243047;
        }

        header {
            background: #173b68;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        header h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        header p {
            margin: 0;
        }

        .container {
            max-width: 420px;
            margin: 45px auto;
            padding: 28px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px #00000012;
        }

        h2 {
            text-align: center;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 16px 0 7px;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px;
        }

        input, select {
            border: 1px solid #ccd3df;
            background: white;
        }

        button {
            margin-top: 22px;
            border: none;
            background: #1764aa;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #104b83;
        }

        footer {
            text-align: center;
            color: #667085;
            padding: 15px;
        }
    </style>
</head>
<body>

<header>
    <h1>Smart Department</h1>
    <p>Department Management System</p>
</header>

<div class="container">
    <h2>Login</h2>

    <form action="login.php" method="POST">
        <label for="role">Select Your Role</label>
        <select id="role" name="role" required>
            <option value="">-- Select Role --</option>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="staff">Staff</option>
        </select>

        <label for="user_id">User ID</label>
        <input
            type="text"
            id="user_id"
            name="user_id"
            placeholder="Enter your ID"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>
    </form>
</div>

<footer>
    CSE Department | Smart Department Management System
</footer>

</body>
</html>
