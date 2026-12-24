<?php
require __DIR__ . '/layout.php';
$today = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $m = row("SELECT u.id, MAX(m.end_date) AS end_date FROM users u JOIN memberships m ON m.user_id = u.id
        WHERE u.id = ? AND m.status = 'active' GROUP BY u.id", [post('remind')]);
    if (!$m) done(false, 'That member has no active plan.', 'admin_dashboard.php');
    notify($m['id'], 'Your membership ends on ' . day($m['end_date'], 'j F Y') . '. Renew on the Payments page to keep booking classes.');
    done(true, 'Reminder sent.', 'admin_dashboard.php');
}

$active = val("SELECT COUNT(DISTINCT user_id) FROM memberships WHERE status = 'active' AND end_date >= ?", [$today]);
$revenue = val("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid' AND strftime('%Y-%m', date) = ?", [date('Y-m')]);
$week = val("SELECT COUNT(*) FROM classes WHERE date BETWEEN ? AND date(?, '+6 days')", [$today, $today]);
$next = rows("SELECT c.*, t.name AS trainer, (SELECT COUNT(*) FROM class_bookings b WHERE b.class_id = c.id) AS booked
    FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id
    WHERE datetime(c.date || ' ' || c.time) > " . NOW_WIB . " ORDER BY c.date, c.time LIMIT 6");
$due = rows("SELECT u.id, u.name, MAX(m.end_date) AS end_date FROM users u JOIN memberships m ON m.user_id = u.id
    WHERE m.status = 'active' AND u.role = 'user' GROUP BY u.id
    HAVING MAX(m.end_date) BETWEEN date(?, '-30 days') AND date(?, '+14 days') ORDER BY end_date LIMIT 8", [$today, $today]);
$months = [];
for ($i = 5; $i >= 0; $i--) {
    $t = strtotime(date('Y-m-01') . " -$i months");
    $months[date('M', $t)] = (float)val("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid' AND strftime('%Y-%m', date) = ?", [date('Y-m', $t)]);
}
$top = max(1, max($months));
$plans = rows("SELECT t.name, COUNT(DISTINCT m.user_id) AS n FROM membership_types t
    LEFT JOIN memberships m ON m.membership_type_id = t.id AND m.status = 'active' AND m.end_date >= ? GROUP BY t.id ORDER BY t.price", [$today]);

page_start('dashboard', 'Overview', '<span class="sub">' . date('l, j F Y') . '</span>');
?>
<section class="box figures">
  <div><strong data-num="<?= $active ?>"><?= $active ?></strong><span>members with an active plan</span></div>
  <div><strong data-num="<?= (int)$revenue ?>" data-money="1"><?= rupiah($revenue) ?></strong><span>paid in <?= date('F') ?></span></div>
  <div><strong data-num="<?= $week ?>"><?= $week ?></strong><span>classes in the next 7 days</span></div>
</section>
<div class="cols">
  <div>
    <section class="box">
      <div class="head"><h2>Next classes</h2><a class="btn line sm" href="admin_classes.php">All classes</a></div>
      <?php foreach ($next as $c): ?>
        <a class="row" href="admin_classes.php?roster=<?= $c['id'] ?>">
          <span class="when"><?= day($c['time'], 'H:i') ?><small><?= day($c['date'], 'D j M') ?></small></span>
          <span class="grow"><strong><?= e($c['class_name']) ?></strong><span class="sub small"><?= e($c['trainer'] ?: 'No trainer yet') ?></span></span>
          <?= seats($c['booked']) ?>
        </a>
      <?php endforeach; if (!$next): ?><p class="empty">No upcoming classes. <a href="admin_classes.php?new=1"><b>Add one</b></a></p><?php endif; ?>
    </section>
    <section class="box"><div class="head"><h2>Revenue, last 6 months</h2></div>
      <?php if (!max($months)): ?><p class="empty">No payments in the last 6 months. Payments you record will show here.</p><?php else: ?>
      <div class="chart"><?php foreach ($months as $label => $sum): ?><div title="<?= rupiah($sum) ?>"><span><?= $sum ? round($sum / 1e6, 1) . ' jt' : '0' ?></span><i style="height:<?= round($sum / $top * 75) ?>%"></i><?= $label ?></div><?php endforeach; ?></div>
      <?php endif; ?>
    </section>
  </div>
  <div>
    <section class="box"><div class="head"><h2>Renewals to chase</h2></div>
      <?php foreach ($due as $m): ?>
        <div class="row"><a class="grow" style="min-width:0" href="admin_users.php?view=<?= $m['id'] ?>"><strong><?= e($m['name']) ?></strong><span class="sub small"><?= $m['end_date'] < $today ? 'Ended' : 'Ends' ?> <?= day($m['end_date'], 'j M') ?></span></a>
          <form method="post"><?= token() ?><button class="btn line sm" name="remind" value="<?= $m['id'] ?>">Remind</button></form></div>
      <?php endforeach; if (!$due): ?><p class="empty">No plans ending soon.</p><?php endif; ?>
    </section>
    <section class="box"><div class="head"><h2>Active plans</h2></div>
      <?php foreach ($plans as $p): ?><div class="row"><span><?= e($p['name']) ?></span><b><?= $p['n'] ?></b></div><?php endforeach; ?>
    </section>
  </div>
</div>
<?php page_end();
