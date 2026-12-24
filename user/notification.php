<?php
require __DIR__ . '/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $one = $_POST['read'] ?? '';
    if ($one === 'all') rows('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$uid]);
    else rows('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?', [$one, $uid]);
    header('Location: notification.php');
    exit;
}
$list = rows('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT 50', [$uid]);
$unread = count(array_filter($list, fn($n) => !$n['is_read']));
$mine = rows("SELECT c.* FROM class_bookings b JOIN classes c ON c.id = b.class_id
    WHERE b.user_id = ? AND datetime(c.date || ' ' || c.time) > " . NOW_WIB . " ORDER BY c.date, c.time LIMIT 4", [$uid]);
$plan = current_membership($pdo, $uid);
$logged = rows('SELECT MAX(recorded_at) AS d FROM health_stats WHERE user_id = ?', [$uid])[0]['d'];

// Reminders are worked out from the member's own data: [icon, text, link, button]
$todo = [];
if (!$plan) $todo[] = ['credit-card', 'You have no active membership.', 'payments.php', 'See plans'];
elseif (strtotime($plan['end_date']) - time() < 30 * 86400) $todo[] = ['credit-card', 'Your membership ends on ' . date('j F', strtotime($plan['end_date'])) . '.', 'payments.php', 'Renew'];
if (!$mine) $todo[] = ['calendar-plus', 'You have no classes booked.', 'book_class.php', 'Browse classes'];
if (!$logged || time() - strtotime($logged) > 14 * 86400) $todo[] = ['activity', $logged ? 'You haven’t logged your health in over two weeks.' : 'Log your first health entry.', 'health_stats.php', 'Log now'];
page_start('Alerts', 'notification', 'Alerts', $unread ? "$unread unread" : '');
?>
<div class="grid">
  <div class="stack main">
    <section class="box"><h2>Needs your attention</h2>
      <?php foreach ($todo as [$icon, $text, $url, $label]): ?>
        <div class="feed"><span class="ico"><i data-lucide="<?= $icon ?>"></i></span><strong class="grow"><?= e($text) ?></strong><a class="btn" href="<?= $url ?>"><?= $label ?></a></div>
      <?php endforeach; if (!$todo): ?><div class="feed read"><span class="ico"><i data-lucide="check"></i></span><span class="grow">Nothing to do. Your membership, bookings and health log are up to date.</span></div><?php endif; ?>
    </section>
    <section class="box">
      <div class="between" style="margin-bottom:12px"><h2 style="margin:0">Messages</h2><?php if ($unread): ?><form method="post"><?= token() ?><button class="btn" name="read" value="all">Mark all as read</button></form><?php endif; ?></div>
      <?php foreach ($list as $n): ?>
        <div class="feed <?= $n['is_read'] ? 'read' : '' ?>"><span class="ico"><i data-lucide="bell"></i></span><div class="grow"><?= e($n['message']) ?><br><span class="sub small"><?= date('j M Y, H:i', strtotime($n['created_at'])) ?></span></div>
          <?php if (!$n['is_read']): ?><form method="post"><?= token() ?><button class="btn" name="read" value="<?= $n['id'] ?>">Mark read</button></form><?php endif; ?></div>
      <?php endforeach; if (!$list): ?><p class="sub">No messages yet. Announcements from the gym and membership updates appear here.</p><?php endif; ?>
    </section>
  </div>
  <section class="box dark"><h2>Coming up</h2>
    <?php foreach ($mine as $c): ?><div class="row" style="border-color:#ffffff1f"><div><strong><?= e($c['class_name']) ?></strong><span class="sub small"><?= date('D, j M · H:i', strtotime($c['date'] . ' ' . $c['time'])) ?></span></div></div><?php endforeach; ?>
    <?php if (!$mine): ?><p class="sub">Your booked classes will show here.</p><?php endif; ?>
    <p style="margin-top:16px"><a class="btn" href="book_class.php">Book a class</a></p>
  </section>
</div>
<?php page_end();
