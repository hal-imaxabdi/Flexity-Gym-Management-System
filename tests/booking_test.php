<?php
// Run: php tests/booking_test.php  (uses a throwaway database)
$path = tempnam(sys_get_temp_dir(), 'flex');
putenv("DB_PATH=$path");
$_SESSION = [];
$_SERVER['REQUEST_METHOD'] = 'GET';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/booking.php';

$failed = 0;
function check($label, $ok) { global $failed; echo ($ok ? 'PASS ' : 'FAIL ') . "$label\n"; $failed += !$ok; }
function add($sql, $args) { global $pdo; $pdo->prepare($sql)->execute($args); return (int)$pdo->lastInsertId(); }
function member($plan) {
    $id = add("INSERT INTO users (name, email, password) VALUES ('T', ?, 'x')", [uniqid() . '@test.local']);
    if ($plan) add("INSERT INTO memberships (user_id, membership_type_id, start_date, end_date)
        SELECT ?, id, date('now'), date('now','+30 days') FROM membership_types WHERE name = ?", [$id, $plan]);
    return $id;
}
function gymClass($when) {
    return add("INSERT INTO classes (class_name, date, time) VALUES ('Test', date('now', ?), '10:00:00')", [$when]);
}

$class = gymClass('+3 days');
check('no membership is refused', !book($pdo, member(null), $class)[0]);
check('Basic plan is refused', !book($pdo, member('Basic'), $class)[0]);
$m = member('Standard');
check('Standard plan can book', book($pdo, $m, $class)[0]);
check('same time slot twice is refused', !book($pdo, $m, $class)[0]);
check('past class is refused', !book($pdo, $m, gymClass('-3 days'))[0]);
check('class after membership ends is refused', !book($pdo, $m, gymClass('+60 days'))[0]);
for ($i = 1; $i < SEATS; $i++) book($pdo, member('Standard'), $class);
check('full class is refused', !book($pdo, member('Standard'), $class)[0]);

unlink($path);
exit($failed ? 1 : 0);
