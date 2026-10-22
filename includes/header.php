<?php
$role = $_SESSION['role'] ?? '';
$links = [
  'admin'   => ['admin/users.php'=>'Users','admin/courses.php'=>'Courses','admin/routines.php'=>'Routines','staff/reports.php'=>'Staff Reports'],
  'teacher' => ['teacher/routine.php'=>'My Routine','teacher/class_status.php'=>'Class Status','teacher/attendance.php'=>'Attendance'],
  'student' => ['student/routine.php'=>'Routine','student/attendance.php'=>'Attendance'],
  'staff'   => ['staff/entry_exit.php'=>'Entry / Exit','staff/reports.php'=>'Reports'],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title ?? 'Smart Department') ?> - Smart Department</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header>
  <h1>Smart Department</h1>
  <nav>
    <a href="<?= url('dashboard.php') ?>">Dashboard</a>
    <?php foreach ($links[$role] ?? [] as $path => $label): ?>
      <a href="<?= url($path) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <a href="<?= url('notices.php') ?>">Notices</a>
    <a href="<?= url('change_password.php') ?>">Password</a>
    <a href="<?= url('logout.php') ?>">Logout</a>
  </nav>
</header>
<main>
<h2><?= e($page_title ?? '') ?></h2>
