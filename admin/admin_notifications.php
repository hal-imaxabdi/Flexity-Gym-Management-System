<?php
require __DIR__ . '/layout.php';
$today = date('Y-m-d');
$activeSql = "SELECT user_id FROM memberships WHERE status = 'active' AND end_date >= date('now','+7 hours')";
$groups = [
    'all' => ['All members', "SELECT id FROM users WHERE role = 'user'"],
    'active' => ['Members with an active plan', "SELECT id FROM users WHERE role = 'user' AND id IN ($activeSql)"],
    'none' => ['Members without a plan', "SELECT id FROM users WHERE role = 'user' AND id NOT IN ($activeSql)"],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('do') === 'remove') {
        rows('DELETE FROM notifications WHERE message = ? AND created_at = ?', [(string)($_POST['message'] ?? ''), post('sent')]);
        done(true, 'Message removed from members’ inboxes.', 'admin_notifications.php');
    }
    $message = post('message'); $to = post('to');
    if ($message === '' || mb_strlen($message) > 500) done(false, 'Write a message of 500 characters or fewer.', 'admin_notifications.php');
    $ids = isset($groups[$to]) ? rows($groups[$to][1]) : rows("SELECT id FROM users WHERE id = ? AND role = 'user'", [$to]);
    if (!$ids) done(false, 'There is no one in that group.', 'admin_notifications.php');
    $pdo->beginTransaction();
    foreach ($ids as $u) notify($u['id'], $message);
    $pdo->commit();
    done(true, count($ids) === 1 ? 'Message sent.' : 'Message sent to ' . count($ids) . ' members.', 'admin_notifications.php');
}

$members = rows("SELECT id, name FROM users WHERE role = 'user' ORDER BY name");
// One line per message, however many people got it
$sent = rows('SELECT n.message, n.created_at, COUNT(*) AS total, SUM(n.is_read) AS seen, MIN(u.name) AS name
    FROM notifications n JOIN users u ON u.id = n.user_id GROUP BY n.message, n.created_at ORDER BY n.created_at DESC LIMIT 40');
page_start('notifications', 'Messages'); ?>
<div class="cols">
  <section class="box"><div class="head"><h2>Sent</h2></div>
    <?php foreach ($sent as $n): ?>
      <div class="row"><span class="grow"><?= e($n['message']) ?><br><span class="sub small">To <?= $n['total'] > 1 ? $n['total'] . ' members' : e($n['name']) ?>, <?= day($n['created_at'], 'j M, H:i') ?>. Read by <?= (int)$n['seen'] ?> of <?= $n['total'] ?>.</span></span>
        <form method="post" data-ask="Remove this message from everyone who got it?" data-yes="Remove message"><?= token() ?><input type="hidden" name="message" value="<?= e($n['message']) ?>"><input type="hidden" name="sent" value="<?= e($n['created_at']) ?>"><button class="btn line sm" name="do" value="remove">Remove</button></form></div>
    <?php endforeach; if (!$sent): ?><p class="empty">Nothing sent yet. Messages show up in each member’s Alerts page.</p><?php endif; ?>
  </section>
  <form class="box" method="post"><?= token() ?>
    <div class="head"><h2>New message</h2></div>
    <label>Send to<select name="to"><?php foreach ($groups as $k => [$label]): ?><option value="<?= $k ?>"><?= $label ?></option><?php endforeach; ?><optgroup label="One member"><?php foreach ($members as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['name']) ?></option><?php endforeach; ?></optgroup></select></label>
    <p style="margin:14px 0"><label>Message<textarea name="message" rows="5" maxlength="500" required></textarea></label></p>
    <button class="btn" name="do" value="send">Send message</button>
  </form>
</div>
<?php page_end();
