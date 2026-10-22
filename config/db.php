<?php
date_default_timezone_set('Asia/Dhaka');

// Project folder er nam jodi smart_department na hoy, ekhane change koro.
// Jodi htdocs er root e rakho, tahole '' (empty) dao.
define('BASE_URL', '/smart_department');

// Production e root use koro na; alada MySQL user banao.
$conn = new mysqli("localhost", "root", "", "smart_department", 3306);

if ($conn->connect_error) {
    die("Database connection failed.");
}
$conn->set_charset("utf8mb4");
