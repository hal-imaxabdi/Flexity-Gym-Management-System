<?php
// Booking rules and CSRF, shared by the member pages
date_default_timezone_set('Asia/Jakarta');
const SEATS = 30;
const NOW_WIB = "datetime('now','+7 hours')";

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('This form has expired. Go back, refresh the page and try again.');
}

function current_membership(PDO $pdo, $uid) {
    $s = $pdo->prepare("SELECT m.*, t.name AS plan FROM memberships m
        JOIN membership_types t ON t.id = m.membership_type_id
        WHERE m.user_id = ? AND m.status = 'active' AND m.end_date >= date('now','+7 hours')
        ORDER BY m.end_date DESC LIMIT 1");
    $s->execute([$uid]);
    return $s->fetch();
}

// Returns [ok, message]
function book(PDO $pdo, $uid, $classId) {
    $plan = current_membership($pdo, $uid);
    if (!$plan) return [false, 'You need an active membership to book. Choose a plan on the Payments page.'];
    if ($plan['plan'] === 'Basic') return [false, 'Basic does not include group classes. Upgrade to Standard or higher.'];

    $pdo->exec('BEGIN IMMEDIATE'); // one booking at a time, so the last seat can't be sold twice
    $one = function ($sql, $args) use ($pdo) { $s = $pdo->prepare($sql); $s->execute($args); return $s->fetch(); };
    $class = $one('SELECT * FROM classes WHERE id = ? AND datetime(date || \' \' || time) > ' . NOW_WIB, [$classId]);
    $error = null;
    if (!$class) $error = 'That class has already started or no longer exists.';
    elseif ($class['date'] > $plan['end_date']) $error = 'Your membership ends before that class.';
    elseif ($one('SELECT 1 FROM class_bookings b JOIN classes c ON c.id = b.class_id WHERE b.user_id = ? AND c.date = ? AND c.time = ?', [$uid, $class['date'], $class['time']]))
        $error = 'You already have a booking at that time.';
    elseif ($one('SELECT COUNT(*) AS n FROM class_bookings WHERE class_id = ?', [$classId])['n'] >= SEATS) $error = 'That class is full.';

    if (!$error) $pdo->prepare('INSERT INTO class_bookings (user_id, class_id) VALUES (?, ?)')->execute([$uid, $classId]);
    $pdo->exec('COMMIT');
    return $error ? [false, $error] : [true, 'Booked. See you on the floor.'];
}

function cancel(PDO $pdo, $uid, $bookingId) {
    $s = $pdo->prepare('DELETE FROM class_bookings WHERE id = ? AND user_id = ? AND class_id IN
        (SELECT id FROM classes WHERE datetime(date || \' \' || time) > ' . NOW_WIB . ')');
    $s->execute([$bookingId, $uid]);
    return $s->rowCount() ? [true, 'Booking cancelled.'] : [false, 'Only upcoming bookings can be cancelled.'];
}
