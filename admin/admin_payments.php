<?php
require __DIR__ . '/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = post('do');
    if ($do === 'sell') { [$ok, $msg] = sell_plan(post('member'), post('plan')); done($ok, $msg, 'admin_payments.php'); }
    // Payments are never edited or deleted: only their status moves, so the records stay honest.
    $moves = ['paid' => ['pending', 'paid'], 'failed' => ['pending', 'failed'], 'void' => ['paid', 'failed']];
    if (!isset($moves[$do])) done(false, 'Unknown action.', 'admin_payments.php');
    [$from, $to] = $moves[$do];
    $s = $pdo->prepare('UPDATE payments SET status = ? WHERE id = ? AND status = ?');
    $s->execute([$to, post('id'), $from]);
    done($s->rowCount() > 0, $s->rowCount() ? 'Payment updated.' : 'That payment has already changed.', 'admin_payments.php');
}

$filter = in_array($_GET['status'] ?? '', ['paid', 'pending', 'failed'], true) ? $_GET['status'] : '';
$list = rows('SELECT p.*, u.name FROM payments p JOIN users u ON u.id = p.user_id' . ($filter ? ' WHERE p.status = ?' : '') . ' ORDER BY p.date DESC, p.id DESC LIMIT 100', $filter ? [$filter] : []);
$members = rows("SELECT id, name, email FROM users WHERE role = 'user' ORDER BY name");
$types = rows('SELECT * FROM membership_types ORDER BY price');
$total = val("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'");
$waiting = val("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'pending'");
page_start('payments', 'Payments', '<span class="sub">' . rupiah($total) . ' received, ' . rupiah($waiting) . ' pending</span>'); ?>
<link rel="stylesheet" href="../assets/calm.css">
<div class="c-wrap">
<details style="margin:0 0 18px"><summary>Take a payment at the desk</summary>
<form class="box" method="post" data-ask="Record this payment and start the plan? Only do this once you have received the money." data-yes="Record payment"><?= token() ?>
  <div class="fields">
    <label>Member<select name="member" required><option value="">Choose a member</option><?php foreach ($members as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['name']) ?> (<?= e($m['email']) ?>)</option><?php endforeach; ?></select></label>
    <label>Plan<select name="plan" required><?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?>, <?= rupiah($t['price']) ?></option><?php endforeach; ?></select></label>
  </div>
  <button class="btn" name="do" value="sell">Record payment</button>
</form></details>
<div class="head">
  <nav class="tabs"><?php foreach (['' => 'All', 'paid' => 'Paid', 'pending' => 'Pending', 'failed' => 'Failed'] as $k => $label): ?><a href="admin_payments.php<?= $k ? "?status=$k" : '' ?>" class="<?= $k === $filter ? 'on' : '' ?>"><?= $label ?></a><?php endforeach; ?></nav>
  <input class="search" type="search" placeholder="Search member or plan" aria-label="Search payments" data-search="#payments .c-item">
</div>
<div class="c-list" id="payments">
  <?php foreach ($list as $p): ?>
    <div class="c-item">
      <div class="c-main"><strong><a href="admin_users.php?view=<?= $p['user_id'] ?>"><?= e($p['name']) ?></a></strong><span><?= e($p['description'] ?: 'Membership') ?>, <?= day($p['date'], 'j M') ?></span></div>
      <?= $p['status'] !== 'paid' ? badge($p['status']) : '' ?>
      <span class="c-amount"><?= rupiah($p['amount']) ?></span>
      <?php if ($p['status'] !== 'failed'): ?><form method="post" class="actions" data-ask="Change this <?= rupiah($p['amount']) ?> payment from <?= e($p['name']) ?>? The member’s plan stays as it is." data-yes="Change payment"><?= token() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <?php if ($p['status'] === 'pending'): ?><button class="btn soft" name="do" value="paid">Mark paid</button><button class="btn soft" name="do" value="failed">Mark failed</button>
        <?php else: ?><button class="btn soft" name="do" value="void">Void</button><?php endif; ?></form><?php endif; ?>
    </div>
  <?php endforeach; if (!$list): ?><p class="c-item c-muted">No payments here.</p><?php endif; ?>
</div>
</div>
<?php page_end();
