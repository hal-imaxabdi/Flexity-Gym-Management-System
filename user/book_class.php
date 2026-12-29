<?php
require __DIR__ . '/layout.php';
$day = preg_match('/^\d{4}-\d\d-\d\d$/', $_GET['day'] ?? '') ? $_GET['day'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $message] = isset($_POST['cancel']) ? cancel($pdo, $uid, $_POST['cancel']) : book($pdo, $uid, $_POST['book'] ?? 0);
    done($ok, $message, 'book_class.php' . ($day ? "?day=$day" : ''));
}
$classes = rows("SELECT c.*, t.name AS trainer, b.id AS booking,
    (SELECT COUNT(*) FROM class_bookings WHERE class_id = c.id) AS taken
    FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id
    LEFT JOIN class_bookings b ON b.class_id = c.id AND b.user_id = ?
    WHERE datetime(c.date || ' ' || c.time) > " . NOW_WIB . " ORDER BY c.date, c.time", [$uid]);
$days = [];
foreach ($classes as $c) $days[$c['date']][] = $c;
if (!isset($days[$day])) $day = array_key_first($days) ?? '';
$mine = array_filter($classes, fn($c) => $c['booking']);

function slot($c, $day, $withDate = false) {
    $left = max(0, SEATS - $c['taken']); ?>
    <div class="c-item">
      <span class="c-time"><?= date('H:i', strtotime($c['time'])) ?></span>
      <div class="c-main"><strong><?= e($c['class_name']) ?></strong><span><?= $withDate ? date('D j M', strtotime($c['date'])) . ', ' : '' ?>with <?= e($c['trainer'] ?? 'our team') ?><?= !$c['booking'] && $left < 6 ? ($left ? ", only $left seats left" : ', full') : '' ?></span></div>
      <form method="post" action="book_class.php?day=<?= e($day) ?>" <?= $c['booking'] ? 'data-ask="Cancel your booking for ' . e($c['class_name']) . '?" data-yes="Cancel booking" data-no="Keep it"' : '' ?>><?= token() ?>
        <?php if ($c['booking']): ?><button class="btn soft" name="cancel" value="<?= $c['booking'] ?>">Cancel</button>
        <?php elseif ($left): ?><button class="btn" name="book" value="<?= $c['id'] ?>">Book</button><?php endif; ?>
      </form>
    </div>
<?php }

page_start('Classes', 'book_class', 'Classes', 'Pick a day, then book your spot.');
?>
<link rel="stylesheet" href="../assets/calm.css">
<div class="c-wrap">
  <nav class="c-days" aria-label="Choose a day">
    <?php foreach (array_slice(array_keys($days), 0, 14) as $d): ?><a href="?day=<?= $d ?>" class="<?= $d === $day ? 'on' : '' ?>"><?= date('D', strtotime($d)) ?><b><?= date('j', strtotime($d)) ?></b><?= date('M', strtotime($d)) ?></a><?php endforeach; ?>
  </nav>
  <div class="c-list"><?php foreach ($days[$day] ?? [] as $c) slot($c, $day); if (!$days): ?><p class="c-item c-muted">No upcoming classes yet.</p><?php endif; ?></div>
  <?php if ($mine): ?><h2>Your bookings</h2><div class="c-list"><?php foreach ($mine as $c) slot($c, $day, true); ?></div><?php endif; ?>
</div>
<?php page_end();
