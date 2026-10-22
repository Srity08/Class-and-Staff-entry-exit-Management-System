<?php
require __DIR__ . '/../includes/auth.php';
require_role('teacher');
$page_title = 'My Class Routine';
include __DIR__ . '/../includes/header.php';
routine_table(fetch_routine($conn, 'teacher', $_SESSION['uid']), false);
include __DIR__ . '/../includes/footer.php';
