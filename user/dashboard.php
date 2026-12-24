<?php
require __DIR__ . '/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $message] = isset($_POST['cancel']) ? cancel($pdo, $uid, $_POST['cancel']) : book($pdo, $uid, $_POST['book'] ?? 0);
    done($ok, $message, 'dashboard.php');
}

$name = rows('SELECT name FROM users WHERE id = ?', [$uid])[0]['name'] ?? 'Member';
$plan = current_membership($pdo, $uid);
$daysLeft = $plan ? (int)(new DateTime('today'))->diff(new DateTime($plan['end_date']))->days : 0;
$used = $plan ? min(100, max(0, (time() - strtotime($plan['start_date'])) / max(1, strtotime($plan['end_date']) - strtotime($plan['start_date'])) * 100)) : 0;

$future = "datetime(c.date || ' ' || c.time) > " . NOW_WIB;
$mine = rows("SELECT b.id AS booking, c.*, t.name AS trainer FROM class_bookings b JOIN classes c ON c.id = b.class_id
    LEFT JOIN trainers t ON t.id = c.trainer_id WHERE b.user_id = ? AND $future ORDER BY c.date, c.time", [$uid]);
$open = rows("SELECT c.*, t.name AS trainer, (SELECT COUNT(*) FROM class_bookings WHERE class_id = c.id) AS taken
    FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id
    WHERE $future AND c.id NOT IN (SELECT class_id FROM class_bookings WHERE user_id = ?) ORDER BY c.date, c.time LIMIT 5", [$uid]);
$attended = rows("SELECT COUNT(*) AS n FROM class_bookings b JOIN classes c ON c.id = b.class_id WHERE b.user_id = ? AND NOT ($future)", [$uid])[0]['n'];
$health = array_reverse(rows('SELECT * FROM health_stats WHERE user_id = ? ORDER BY recorded_at DESC, id DESC LIMIT 8', [$uid]));
$payments = rows('SELECT * FROM payments WHERE user_id = ? ORDER BY date DESC, id DESC LIMIT 4', [$uid]);

$latest = $health ? end($health) : null;
$change = $latest ? $latest['weight'] - $health[0]['weight'] : 0;
$points = '';
if (count($health) > 1) {
    $w = array_column($health, 'weight');
    $low = min($w); $range = max(1, max($w) - $low);
    foreach ($w as $i => $v) $points .= round(5 + $i * 290 / (count($w) - 1), 1) . ',' . round(85 - ($v - $low) / $range * 70, 1) . ' ';
}
$next = $mine[0] ?? null;
$when = fn($c) => date('D, j M · H:i', strtotime($c['date'] . ' ' . $c['time']));
$token = token();
page_start('Overview', 'dashboard', 'Hi, ' . explode(' ', $name)[0], date('l, j F Y'));
?>
  <div class="grid">
    <section class="box hero">
    <?php if ($next): ?>
      <p class="sub">Your next class · <span id="count" data-at="<?= $next['date'] . 'T' . $next['time'] ?>+07:00"></span></p>
      <h2><?= e($next['class_name']) ?></h2>
      <p><?= $when($next) ?> with <?= e($next['trainer'] ?? 'our team') ?></p>
      <form method="post" data-ask="Cancel your booking for <?= e($next['class_name']) ?>?" data-yes="Cancel booking" data-no="Keep it"><?= $token ?><button class="btn ghost" name="cancel" value="<?= $next['booking'] ?>">Cancel booking</button></form>
    <?php else: ?>
      <h2>Your week is wide open</h2><p>Pick a class and it will show up here.</p><a class="btn" href="book_class.php">Browse classes</a>
    <?php endif; ?>
    </section>

    <section class="box plan">
    <?php if ($plan): ?>
      <div><h2><?= e($plan['plan']) ?> membership</h2><p class="big"><span data-num="<?= $daysLeft ?>"><?= $daysLeft ?></span><small>days left</small></p></div>
      <div><div class="bar"><i style="width:<?= round($used) ?>%"></i></div><p class="sub">Ends <?= date('j F Y', strtotime($plan['end_date'])) ?></p></div>
      <a class="btn" href="payments.php">Renew or change plan</a>
    <?php else: ?>
      <div><h2>No active membership</h2><p class="sub">Choose a plan to start booking classes.</p></div><a class="btn" href="payments.php">See plans</a>
    <?php endif; ?>
    </section>

    <section class="box wide">
      <h2>Book a class</h2>
      <?php foreach ($open as $c): $left = max(0, SEATS - $c['taken']); ?>
        <div class="row"><div><strong><?= e($c['class_name']) ?></strong><span class="sub"><?= $when($c) ?> · <?= e($c['trainer'] ?? 'Staff') ?> · <?= $left ?> seats left</span></div>
          <?php if ($left): ?><form method="post"><?= $token ?><button class="btn" name="book" value="<?= $c['id'] ?>">Book</button></form><?php else: ?><span class="sub">Full</span><?php endif; ?>
        </div>
      <?php endforeach; if (!$open): ?><p class="sub">No new classes are scheduled yet.</p><?php endif; ?>
    </section>

    <section class="box">
      <h2>Weight</h2>
      <?php if ($latest): ?>
        <p class="big"><?= number_format($latest['weight'], 1) ?><small>kg</small></p>
        <p class="sub"><?= count($health) > 1 ? ($change > 0 ? '+' : '') . number_format($change, 1) . ' kg over your last ' . count($health) . ' entries' : 'Add one more entry to see a trend' ?></p>
        <?php if ($points): ?><svg viewBox="0 0 300 100" width="100%" height="100" preserveAspectRatio="none" role="img" aria-label="Weight trend"><polyline points="<?= trim($points) ?>"/></svg><?php endif; ?>
        <div class="stats"><div><strong><?= number_format($latest['bmi'], 1) ?></strong><span class="sub">BMI</span></div><div><strong><?= (int)$latest['heart_rate'] ?></strong><span class="sub">Heart rate</span></div><div><strong><?= $attended ?></strong><span class="sub">Past bookings</span></div></div>
      <?php else: ?><p class="sub">No measurements yet.</p><?php endif; ?>
      <p style="margin-top:16px"><a class="btn" href="health_stats.php">Log today’s numbers</a></p>
    </section>

    <section class="box wide">
      <h2>Upcoming bookings</h2>
      <?php foreach ($mine as $c): ?>
        <div class="row"><div><strong><?= e($c['class_name']) ?></strong><span class="sub"><?= $when($c) ?></span></div>
          <form method="post" data-ask="Cancel your booking for <?= e($c['class_name']) ?>?" data-yes="Cancel booking" data-no="Keep it"><?= $token ?><button class="btn" name="cancel" value="<?= $c['booking'] ?>">Cancel</button></form></div>
      <?php endforeach; if (!$mine): ?><p class="sub">Nothing booked yet.</p><?php endif; ?>
    </section>

    <section class="box">
      <h2>Recent payments</h2>
      <?php foreach ($payments as $p): ?>
        <div class="row"><div><strong><?= rupiah($p['amount']) ?></strong><span class="sub"><?= date('j M Y', strtotime($p['date'])) ?></span></div><span class="sub"><?= e(ucfirst($p['status'])) ?></span></div>
      <?php endforeach; if (!$payments): ?><p class="sub">No payments yet.</p><?php endif; ?>
    </section>
  </div>
<?php page_end();
