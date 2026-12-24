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
$paid = array_sum(array_column(array_filter($history, fn($p) => $p['status'] === 'paid'), 'amount'));
$days = $plan ? (int)(new DateTime('today'))->diff(new DateTime($plan['end_date']))->days : 0;
$used = $plan ? min(100, max(0, (time() - strtotime($plan['start_date'])) / max(1, strtotime($plan['end_date']) - strtotime($plan['start_date'])) * 100)) : 0;
page_start('Payments', 'payments', 'Membership and payments', '');
?>
<section class="strip dark">
  <div><p class="sub small">Current plan</p><h2 style="margin:0;font-size:24px"><?= $plan ? e($plan['plan']) : 'None' ?></h2></div>
  <div class="grow"><?php if ($plan): ?><div class="bar"><i style="width:<?= round($used) ?>%"></i></div><p class="sub small" style="margin-top:8px"><?= $days ?> days left · ends <?= date('j F Y', strtotime($plan['end_date'])) ?></p><?php else: ?><p class="sub">Choose a plan below to start booking classes.</p><?php endif; ?></div>
  <div><p class="sub small">Total paid</p><h2 style="margin:0;font-size:24px"><?= rupiah($paid) ?></h2></div>
</section>
<div class="cards" style="margin-bottom:14px">
<?php foreach ($types as $t): $mine = $plan && $plan['membership_type_id'] == $t['id'];
  $ask = $mine ? "Renew {$t['name']} for " . rupiah($t['price']) . '?' : "Buy {$t['name']} for " . rupiah($t['price']) . '?' . ($plan ? " It starts today and replaces your {$plan['plan']} plan." : ''); ?>
  <article class="card" <?= $mine ? 'style="outline:2px solid var(--red)"' : '' ?>>
    <div class="between"><h2 style="margin:0"><?= e($t['name']) ?></h2><?php if ($mine): ?><span class="small" style="color:var(--red);font-weight:800">Your plan</span><?php endif; ?></div>
    <p><span class="time"><?= rupiah($t['price']) ?></span> <span class="sub small">/ <?= $t['duration_months'] == 12 ? 'year' : 'month' ?></span></p>
    <ul class="checks"><?php foreach (explode(',', $t['benefits']) as $b): ?><li><i data-lucide="check"></i><?= e(ucfirst(trim($b))) ?></li><?php endforeach; ?></ul>
    <form method="post" style="margin-top:auto" data-ask="<?= e($ask) ?> This is a demo, so no money is charged." data-yes="Pay now"><?= token() ?><button class="btn" name="plan" value="<?= $t['id'] ?>"><?= $mine ? 'Renew' : 'Choose ' . e($t['name']) ?></button></form>
  </article>
<?php endforeach; ?>
</div>
<section class="box scroll"><h2>Payment history</h2>
<?php if ($history): ?><table><tr><th>Date</th><th>For</th><th>Status</th><th style="text-align:right">Amount</th></tr>
  <?php foreach ($history as $p): ?><tr><td><?= date('j M Y', strtotime($p['date'])) ?></td><td><?= e($p['description'] ?: 'Membership') ?></td><td><?= e(ucfirst($p['status'])) ?></td><td style="text-align:right;font-weight:600"><?= rupiah($p['amount']) ?></td></tr><?php endforeach; ?>
</table><?php else: ?><p class="sub">No payments yet. Your receipts will appear here.</p><?php endif; ?>
</section>
<?php page_end();
