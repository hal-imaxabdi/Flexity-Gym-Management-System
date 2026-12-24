<?php
require __DIR__ . '/layout.php';
$user = rows('SELECT * FROM users WHERE id = ?', [$uid])[0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['details'])) {
        $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
        if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) done(false, 'Enter your name and a valid email.', 'profile.php');
        if (rows('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $uid])) done(false, 'Another account already uses that email.', 'profile.php');
        rows('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name, $email, $uid]);
        done(true, 'Details saved.', 'profile.php');
    }
    $new = (string)($_POST['new'] ?? '');
    if (!password_verify((string)($_POST['current'] ?? ''), $user['password'])) done(false, 'Your current password is wrong.', 'profile.php');
    if (strlen($new) < 8 || $new !== ($_POST['again'] ?? '')) done(false, 'New passwords must match and have at least 8 characters.', 'profile.php');
    rows('UPDATE users SET password = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $uid]);
    session_regenerate_id(true);
    done(true, 'Password changed.', 'profile.php');
}
$plan = current_membership($pdo, $uid);
$count = rows("SELECT SUM(datetime(c.date || ' ' || c.time) > " . NOW_WIB . ") AS next, SUM(datetime(c.date || ' ' || c.time) <= " . NOW_WIB . ") AS past
    FROM class_bookings b JOIN classes c ON c.id = b.class_id WHERE b.user_id = ?", [$uid])[0];
$entries = rows('SELECT COUNT(*) AS n FROM health_stats WHERE user_id = ?', [$uid])[0]['n'];
page_start('Profile', 'profile', 'Profile', '');
?>
<div class="grid">
  <section class="box">
    <span class="av" style="width:72px;height:72px;font-size:28px;background:var(--red)"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
    <h2 style="margin:14px 0 0;font-size:22px"><?= e($user['name']) ?></h2><p class="sub"><?= e($user['email']) ?></p>
    <?php foreach (['Member since' => date('F Y', strtotime($user['created_at'])), 'Plan' => $plan['plan'] ?? 'None', 'Upcoming classes' => (int)$count['next'], 'Past bookings' => (int)$count['past'], 'Health entries' => $entries] as $k => $v): ?>
      <div class="row"><span class="sub"><?= $k ?></span><strong><?= e($v) ?></strong></div>
    <?php endforeach; ?>
  </section>
  <div class="stack main">
    <section class="box"><h2>Your details</h2>
      <form method="post"><?= token() ?><div class="fields">
        <label>Full name<input name="name" value="<?= e($user['name']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?= e($user['email']) ?>" required></label></div>
        <button class="btn" name="details">Save details</button></form>
    </section>
    <section class="box"><h2>Change password</h2>
      <form method="post"><?= token() ?><div class="fields">
        <label>Current password<input type="password" name="current" autocomplete="current-password" required></label>
        <label>New password (8+ characters)<input type="password" name="new" minlength="8" autocomplete="new-password" required></label>
        <label>Repeat new password<input type="password" name="again" minlength="8" autocomplete="new-password" required></label></div>
        <button class="btn" name="password">Change password</button></form>
    </section>
  </div>
</div>
<?php page_end();
