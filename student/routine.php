<?php
require __DIR__ . '/../includes/auth.php';
require_role('student');
$page_title = 'My Class Routine (Semester ' . $_SESSION['semester'] . ')';
include __DIR__ . '/../includes/header.php';
routine_table(fetch_routine($conn, 'semester', $_SESSION['semester']), true);
include __DIR__ . '/../includes/footer.php';
