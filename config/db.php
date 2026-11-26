<?php
date_default_timezone_set('Asia/Dhaka');

// সাইট সরাসরি htdocs এ থাকলে ফাঁকা রাখো
define('BASE_URL', '');

$conn = new mysqli(
    "sql123.infinityfree.com",     // ১. InfinityFree এর MySQL Hostname
    "if0_12345678",                // ২. MySQL Username
    "তোমার_পাসওয়ার্ড",              // ৩. অ্যাকাউন্টের (vPanel) পাসওয়ার্ড
    "if0_12345678_smartdept",      // ৪. পুরো database নাম (prefix সহ)
    3306
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
$conn->set_charset("utf8mb4");