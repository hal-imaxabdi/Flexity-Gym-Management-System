<?php
require __DIR__ . '/layout.php';
$plan = current_membership($pdo, $uid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only the plan id comes from the browser. Price and length come from the database.
    $type = rows('SELECT * FROM membership_types WHERE id = ?', [$_POST['plan'] ?? 0])[0] ?? null;
    if (!$type) done(false, 'Choose a plan from the list.', 'payments.php');
    $renew = $plan && $plan['membership_type_id'] == $type['id'];
    $start = $renew ? $plan['start_date'] : date('Y-m-d');
    $end = date('Y-m-d', strtotime(($renew ? $plan['end_date'] : $start) . " +{$type['duration_months']} months"));
    $pdo->beginTransaction();
    rows("UPDATE memberships SET status = 'expired' WHERE user_id = ? AND status = 'active'", [$uid]);
    rows("INSERT INTO memberships (user_id, membership_type_id, start_date, end_date, status) VALUES (?, ?, ?, ?, 'active')", [$uid, $type['id'], $start, $end]);
    rows("INSERT INTO payments (user_id, amount, status, description, date) VALUES (?, ?, 'paid', ?, NOW())", [$uid, $type['price'], "{$type['name']} membership (demo)"]);
    rows('INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())', [$uid, "{$type['name']} membership active until " . date('j F Y', strtotime($end)) . '.']);
    $pdo->commit();
    done(true, "{$type['name']} is active until " . date('j F Y', strtotime($end)) . '.', 'payments.php');
}

$types = rows('SELECT * FROM membership_types ORDER BY price');
$history = rows('SELECT * FROM payments WHERE user_id = ? ORDER BY date DESC, id DESC', [$uid]);
page_start('Payments', 'payments', 'Membership', $plan ? "You are on {$plan['plan']} until " . date('j F Y', strtotime($plan['end_date'])) . '.' : 'Choose a plan to start booking classes.');
?>
<link rel="stylesheet" href="../assets/calm.css">
<div class="c-wrap">
  <div class="c-list">
  <?php foreach ($types as $t): $mine = $plan && $plan['membership_type_id'] == $t['id'];
    $ask = ($mine ? 'Renew ' : 'Buy ') . "{$t['name']} for " . rupiah($t['price']) . '?' . (!$mine && $plan ? " It starts today and replaces your {$plan['plan']} plan." : ''); ?>
    <div class="c-item">
      <div class="c-main"><strong><?= e($t['name']) ?><?= $mine ? ' (your plan)' : '' ?></strong><span><?= e($t['benefits']) ?></span></div>
      <span class="c-amount"><?= rupiah($t['price']) ?><br><span class="c-muted"><?= $t['duration_months'] == 12 ? 'per year' : 'per month' ?></span></span>
      <form method="post" data-ask="<?= e($ask) ?> This is a demo, so no money is charged." data-yes="Pay now"><?= token() ?><button class="btn <?= $mine ? '' : 'soft' ?>" name="plan" value="<?= $t['id'] ?>"><?= $mine ? 'Renew' : 'Choose' ?></button></form>
    </div>
  <?php endforeach; ?>
  </div>
  <details><summary>Payment history (<?= count($history) ?>)</summary>
    <div class="c-list">
    <?php foreach ($history as $p): ?><div class="c-item"><div class="c-main"><strong><?= e($p['description'] ?: 'Membership') ?></strong><span><?= date('j M Y', strtotime($p['date'])) ?>, <?= e($p['status']) ?></span></div><span class="c-amount"><?= rupiah($p['amount']) ?></span></div>
    <?php endforeach; if (!$history): ?><p class="c-item c-muted">No payments yet.</p><?php endif; ?>
    </div>
  </details>
</div>
<?php page_end();
