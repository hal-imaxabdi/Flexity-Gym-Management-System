<?php
require __DIR__ . '/layout.php';
$upcomingSql = "datetime(c.date || ' ' || c.time) > " . NOW_WIB;

function tell_booked($classId, $message) {
    foreach (rows('SELECT user_id FROM class_bookings WHERE class_id = ?', [$classId]) as $b) notify($b['user_id'], $message);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = post('do'); $id = (int)post('id');
    $old = $id ? row('SELECT * FROM classes WHERE id = ?', [$id]) : null;
    if ($id && !$old) done(false, 'That class no longer exists.', 'admin_classes.php');

    if ($do === 'delete' && $old) {
        $isUpcoming = val("SELECT 1 FROM classes c WHERE c.id = ? AND $upcomingSql", [$id]);
        if ($isUpcoming) tell_booked($id, "{$old['class_name']} on " . day($old['date'], 'j F') . ' has been cancelled.');
        rows('DELETE FROM classes WHERE id = ?', [$id]);
        done(true, 'Class cancelled.' . ($isUpcoming ? ' Booked members were told.' : ''), 'admin_classes.php');
    }
    if ($do === 'unbook' && $old) {
        $b = row('SELECT * FROM class_bookings WHERE id = ? AND class_id = ?', [post('booking'), $id]);
        if ($b) {
            rows('DELETE FROM class_bookings WHERE id = ?', [$b['id']]);
            notify($b['user_id'], "Your booking for {$old['class_name']} on " . day($old['date'], 'j F') . ' was cancelled by the gym.');
        }
        done(true, 'Booking removed.', "admin_classes.php?roster=$id");
    }
    if ($do === 'save') {
        $name = post('class_name'); $desc = post('description'); $date = post('date'); $time = post('time');
        $trainer = (int)post('trainer_id');
        $weeks = $id ? 1 : max(1, min(12, (int)post('weeks')));
        $back = $id ? "admin_classes.php?edit=$id" : 'admin_classes.php?new=1';
        $at = DateTime::createFromFormat('Y-m-d H:i', "$date " . substr($time, 0, 5));
        if ($name === '' || mb_strlen($name) > 150) done(false, 'Enter a class name (150 characters at most).', $back);
        if (!$at) done(false, 'Choose a valid date and time.', $back);
        if ($at <= new DateTime()) done(false, 'Choose a date and time in the future.', $back);
        if (!val('SELECT 1 FROM trainers WHERE id = ?', [$trainer])) done(false, 'Choose a trainer.', $back);
        $dates = [];
        for ($w = 0; $w < $weeks; $w++) {
            $d = date('Y-m-d', strtotime("$date +$w weeks"));
            if (val('SELECT 1 FROM classes WHERE trainer_id = ? AND date = ? AND substr(time, 1, 5) = ? AND id <> ?', [$trainer, $d, $at->format('H:i'), $id]))
                done(false, 'That trainer already has a class at ' . $at->format('H:i') . ' on ' . day($d, 'j F') . '.', $back);
            $dates[] = $d;
        }
        $t = $at->format('H:i:s');
        if ($id) {
            rows('UPDATE classes SET class_name = ?, description = ?, date = ?, time = ?, trainer_id = ? WHERE id = ?', [$name, $desc, $date, $t, $trainer, $id]);
            if ($old['date'] !== $date || substr($old['time'], 0, 5) !== $at->format('H:i'))
                tell_booked($id, "$name has moved to " . day($date, 'l j F') . ' at ' . $at->format('H:i') . '.');
            done(true, 'Class updated.', 'admin_classes.php');
        }
        foreach ($dates as $d) rows('INSERT INTO classes (class_name, description, date, time, trainer_id) VALUES (?, ?, ?, ?, ?)', [$name, $desc, $d, $t, $trainer]);
        done(true, $weeks > 1 ? "Added $weeks weekly classes." : 'Class added.', 'admin_classes.php');
    }
    done(false, 'Unknown action.', 'admin_classes.php');
}

if (isset($_GET['new']) || isset($_GET['edit'])) {
    $c = isset($_GET['edit']) ? row('SELECT * FROM classes WHERE id = ?', [$_GET['edit']]) : null;
    $trainers = rows('SELECT * FROM trainers ORDER BY name');
    page_start('classes', $c ? 'Edit class' : 'Add a class'); ?>
    <form class="box" method="post" style="max-width:720px"><?= token() ?><input type="hidden" name="id" value="<?= $c['id'] ?? 0 ?>">
      <div class="fields">
        <label>Class name<input name="class_name" maxlength="150" value="<?= e($c['class_name'] ?? '') ?>" required></label>
        <label>Trainer<select name="trainer_id" required><option value="">Choose a trainer</option><?php foreach ($trainers as $t): ?><option value="<?= $t['id'] ?>" <?= ($c['trainer_id'] ?? 0) == $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option><?php endforeach; ?></select></label>
        <label>Date<input type="date" name="date" min="<?= date('Y-m-d') ?>" value="<?= e($c['date'] ?? '') ?>" required></label>
        <label>Time<input type="time" name="time" value="<?= e(substr($c['time'] ?? '', 0, 5)) ?>" required></label>
        <?php if (!$c): ?><label>Repeat weekly<select name="weeks"><option value="1">Just once</option><option value="4">For 4 weeks</option><option value="8">For 8 weeks</option><option value="12">For 12 weeks</option></select></label><?php endif; ?>
        <label class="wide">Description<textarea name="description" rows="3" maxlength="500"><?= e($c['description'] ?? '') ?></textarea></label>
      </div>
      <div class="actions"><a class="btn line" href="admin_classes.php">Cancel</a><button class="btn" name="do" value="save">Save class</button></div>
    </form>
    <?php page_end(); exit;
}

$base = "SELECT c.*, t.name AS trainer, (SELECT COUNT(*) FROM class_bookings b WHERE b.class_id = c.id) AS booked
    FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id WHERE ";

if (isset($_GET['roster'])) {
    $c = row($base . 'c.id = ?', [$_GET['roster']]);
    if (!$c) done(false, 'That class no longer exists.', 'admin_classes.php');
    $who = rows('SELECT b.id, u.id AS uid, u.name, u.email FROM class_bookings b JOIN users u ON u.id = b.user_id WHERE b.class_id = ? ORDER BY u.name', [$c['id']]);
    $hidden = token() . '<input type="hidden" name="id" value="' . $c['id'] . '">';
    page_start('classes', $c['class_name'], '<a class="btn line" href="admin_classes.php">All classes</a>'); ?>
    <section class="box" style="max-width:720px">
      <div class="head"><p><b><?= day($c['date'], 'l j F') ?> at <?= day($c['time'], 'H:i') ?></b><br><span class="sub">With <?= e($c['trainer'] ?: 'no trainer yet') ?></span></p><?= seats($c['booked']) ?></div>
      <?php foreach ($who as $w): ?><div class="row"><a class="grow" href="admin_users.php?view=<?= $w['uid'] ?>"><strong><?= e($w['name']) ?></strong><span class="sub small"><?= e($w['email']) ?></span></a>
        <form method="post" data-ask="Remove <?= e($w['name']) ?> from this class?" data-yes="Remove"><?= $hidden ?><input type="hidden" name="booking" value="<?= $w['id'] ?>"><button class="btn line sm" name="do" value="unbook">Remove</button></form></div>
      <?php endforeach; if (!$who): ?><p class="empty">No one has booked yet.</p><?php endif; ?>
    </section>
    <?php page_end(); exit;
}

$past = ($_GET['when'] ?? '') === 'past';
$list = rows($base . ($past ? "NOT ($upcomingSql) ORDER BY c.date DESC, c.time DESC LIMIT 60" : "$upcomingSql ORDER BY c.date, c.time"));
$days = [];
foreach ($list as $c) $days[$c['date']][] = $c;
$day = is_string($_GET['day'] ?? null) && isset($days[$_GET['day']]) ? $_GET['day'] : (array_key_first($days) ?? '');
$q = $past ? 'when=past&' : '';
page_start('classes', 'Classes', '<a class="btn" href="admin_classes.php?new=1">Add class</a>'); ?>
<link rel="stylesheet" href="../assets/calm.css">
<div class="c-wrap">
<nav class="tabs" style="margin-bottom:14px"><a href="admin_classes.php" class="<?= $past ? '' : 'on' ?>">Upcoming</a><a href="?when=past" class="<?= $past ? 'on' : '' ?>">Past</a></nav>
<nav class="c-days" aria-label="Choose a day">
  <?php foreach (array_slice(array_keys($days), 0, 14) as $d): ?><a href="?<?= $q ?>day=<?= $d ?>" class="<?= $d === $day ? 'on' : '' ?>"><?= day($d, 'D') ?><b><?= day($d, 'j') ?></b><?= day($d, 'M') ?></a><?php endforeach; ?>
</nav>
<div class="c-list">
  <?php foreach ($days[$day] ?? [] as $c): ?>
    <div class="c-item">
      <span class="c-time"><?= day($c['time'], 'H:i') ?></span>
      <div class="c-main"><strong><?= e($c['class_name']) ?></strong><span><?= e($c['trainer'] ?: 'No trainer yet') ?>, <?= (int)$c['booked'] ?> of <?= SEATS ?> booked</span></div>
      <a class="btn soft" href="?roster=<?= $c['id'] ?>">Who’s coming</a>
      <?php if (!$past): ?><a class="btn soft" href="?edit=<?= $c['id'] ?>">Edit</a>
      <form method="post" data-ask="Cancel <?= e($c['class_name']) ?>? <?= (int)$c['booked'] ?> booked members will be told." data-yes="Cancel class"><?= token() ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn soft" name="do" value="delete">Cancel class</button></form><?php endif; ?>
    </div>
  <?php endforeach; if (!$days): ?><p class="c-item c-muted"><?= $past ? 'No past classes.' : 'No upcoming classes. Use Add class to schedule one.' ?></p><?php endif; ?>
</div>
</div>
<?php page_end();
