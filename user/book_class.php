<?php
require __DIR__ . '/layout.php';
$all = isset($_GET['all']);
$self = 'book_class.php' . ($all ? '?all=1' : '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$ok, $message] = isset($_POST['cancel']) ? cancel($pdo, $uid, $_POST['cancel']) : book($pdo, $uid, $_POST['book'] ?? 0);
    done($ok, $message, $self);
}
$classes = rows("SELECT c.*, t.name AS trainer, b.id AS booking,
    (SELECT COUNT(*) FROM class_bookings WHERE class_id = c.id) AS taken
    FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id
    LEFT JOIN class_bookings b ON b.class_id = c.id AND b.user_id = ?
    WHERE datetime(c.date || ' ' || c.time) > " . NOW_WIB . " ORDER BY c.date, c.time", [$uid]);
$mine = array_filter($classes, fn($c) => $c['booking']);
$until = date('Y-m-d', strtotime('+7 days'));
$days = [];
foreach ($classes as $c) if ($all || $c['date'] <= $until) $days[$c['date']][] = $c;
$ask = fn($c) => 'data-ask="Cancel your booking for ' . e($c['class_name']) . ' on ' . date('D, j M', strtotime($c['date'])) . '?" data-yes="Cancel booking" data-no="Keep it"';

page_start('Classes', 'book_class', 'Classes', '');
?>
<style>
.day{font-size:13px;font-weight:800;color:var(--mute);padding:18px 0 6px} .day:first-child{padding-top:0}
.slot{display:grid;grid-template-columns:56px 1fr auto 96px;gap:14px;align-items:center;padding:12px 0;border-top:1px solid var(--line)}
.slot .btn{width:100%;background:#fff;color:var(--ink);border:1px solid #d5d5db;padding:8px}
.slot .btn:hover{background:var(--red);border-color:var(--red);color:#fff}
.slot .booked{background:var(--ink);border-color:var(--ink);color:#fff}
.link{background:none;border:0;color:var(--red);font:600 13px 'Plus Jakarta Sans',sans-serif;cursor:pointer}
@media(max-width:560px){.slot{grid-template-columns:48px 1fr 88px} .slot .seats{display:none}}
</style>
<div class="grid" style="align-items:start">
  <section class="box wide">
  <?php foreach ($days as $date => $list): ?>
    <p class="day"><?= date('l, j F', strtotime($date)) ?></p>
    <?php foreach ($list as $c): $left = max(0, SEATS - $c['taken']); ?>
      <div class="slot">
        <strong><?= date('H:i', strtotime($c['time'])) ?></strong>
        <div><strong><?= e($c['class_name']) ?></strong><br><span class="sub small"><?= e($c['trainer'] ?? 'Staff') ?></span></div>
        <span class="sub small seats"><?= $left ? "$left left" : 'Full' ?></span>
        <form method="post" action="<?= $self ?>" <?= $c['booking'] ? $ask($c) : '' ?>><?= token() ?>
          <?php if ($c['booking']): ?><button class="btn booked" name="cancel" value="<?= $c['booking'] ?>" title="Cancel this booking">Booked</button>
          <?php elseif ($left): ?><button class="btn" name="book" value="<?= $c['id'] ?>">Book</button><?php endif; ?></form>
      </div>
    <?php endforeach; endforeach; ?>
  <?php if (!$days): ?><p class="sub">No classes in the next 7 days.</p><?php endif; ?>
  <p style="margin-top:16px"><a class="link" href="book_class.php<?= $all ? '' : '?all=1' ?>"><?= $all ? 'Show this week only' : 'Show later classes' ?></a></p>
  </section>

  <section class="box">
    <h2>Your bookings</h2>
    <?php foreach ($mine as $c): ?>
      <div class="row"><div><strong><?= e($c['class_name']) ?></strong><span class="sub small"><?= date('D, j M · H:i', strtotime($c['date'] . ' ' . $c['time'])) ?></span></div>
        <form method="post" action="<?= $self ?>" <?= $ask($c) ?>><?= token() ?><button class="link" name="cancel" value="<?= $c['booking'] ?>">Cancel</button></form></div>
    <?php endforeach; ?>
    <?php if (!$mine): ?><p class="sub">Nothing booked yet.</p><?php endif; ?>
  </section>
</div>
<?php page_end();
