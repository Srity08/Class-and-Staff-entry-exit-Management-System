<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p) { return BASE_URL . '/' . ltrim($p, '/'); }
function redirect($p) { header('Location: ' . url($p)); exit; }

function require_login() {
    if (empty($_SESSION['uid'])) redirect('index.php');
}
function require_role(...$roles) {
    require_login();
    if (!in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_valid() {
    return hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '');
}
function csrf_check() {
    if (!csrf_valid()) { http_response_code(400); exit('Invalid request.'); }
}

// Routine fetch: $by = 'semester' (student) ba 'teacher'
function fetch_routine($conn, $by, $val, $day = null, $date = null) {
    $date = $date ?? date('Y-m-d');
    $sql = "SELECT r.id, r.day, r.start_time, r.end_time, r.room,
                   c.code, c.name AS course, u.full_name AS teacher,
                   cs.status, cs.note
            FROM routines r
            JOIN courses c ON c.id = r.course_id
            LEFT JOIN users u ON u.id = c.teacher_id
            LEFT JOIN class_status cs ON cs.routine_id = r.id AND cs.class_date = ?
            WHERE " . ($by === 'semester' ? 'c.semester = ?' : 'c.teacher_id = ?');
    $types = ($by === 'semester') ? 'ss' : 'si';
    $params = [$date, $val];
    if ($day) { $sql .= ' AND r.day = ?'; $types .= 's'; $params[] = $day; }
    $sql .= " ORDER BY FIELD(r.day,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time";
    $st = $conn->prepare($sql);
    $st->bind_param($types, ...$params);
    $st->execute();
    return $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

function routine_table($rows, $showTeacher = true) {
    if (!$rows) { echo '<p class="muted">No classes found.</p>'; return; }
    $today = date('D');
    echo '<table><tr><th>Day</th><th>Time</th><th>Course</th>';
    if ($showTeacher) echo '<th>Teacher</th>';
    echo '<th>Room</th><th>Status (today)</th></tr>';
    foreach ($rows as $r) {
        echo '<tr><td>' . e($r['day']) . '</td><td>' . e(substr($r['start_time'],0,5)) . '-' . e(substr($r['end_time'],0,5)) . '</td>';
        echo '<td>' . e($r['code']) . ' - ' . e($r['course']) . '</td>';
        if ($showTeacher) echo '<td>' . e($r['teacher'] ?? '-') . '</td>';
        echo '<td>' . e($r['room']) . '</td><td>';
        if ($r['day'] === $today && $r['status']) {
            echo '<span class="tag ' . e($r['status']) . '">' . e(ucfirst($r['status'])) . '</span> ' . e($r['note']);
        } else echo '-';
        echo '</td></tr>';
    }
    echo '</table>';
}
