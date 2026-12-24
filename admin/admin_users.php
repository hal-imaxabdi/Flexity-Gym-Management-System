<?php
require __DIR__ . '/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = post('do');
    $id = (int)post('id');
    $here = "admin_users.php?view=$id";

    if ($do === 'save') {
        $name = post('name'); $email = post('email'); $pass = (string)($_POST['password'] ?? '');
        $role = post('role') === 'admin' ? 'admin' : 'user';
        $back = $id ? "admin_users.php?edit=$id" : 'admin_users.php?new=1';
        if ($name === '' || mb_strlen($name) > 100) done(false, 'Enter a name (100 characters at most).', $back);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) done(false, 'Enter a valid email address.', $back);
        if (val('SELECT id FROM users WHERE lower(email) = lower(?) AND id <> ?', [$email, $id])) done(false, 'Another account already uses that email.', $back);
        if ((!$id || $pass !== '') && strlen($pass) < 8) done(false, 'Use at least 8 characters for the password.', $back);
        if ($id === $me && $role !== 'admin') done(false, 'You can’t remove your own admin access.', $back);
        if ($id) {
            rows('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?', [$name, $email, $role, $id]);
            if ($pass !== '') rows('UPDATE users SET password = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            rows('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)', [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
            $id = (int)$pdo->lastInsertId();
        }
        done(true, "Saved $name.", "admin_users.php?view=$id");
    }
    if ($do === 'sell') { [$ok, $msg] = sell_plan($id, post('plan')); done($ok, $msg, $here); }
    if ($do === 'end') {
        rows("UPDATE memberships SET status = 'expired' WHERE user_id = ? AND status = 'active'", [$id]);
        rows("DELETE FROM class_bookings WHERE user_id = ? AND class_id IN (SELECT id FROM classes WHERE datetime(date || ' ' || time) > " . NOW_WIB . ")", [$id]);
        notify($id, 'Your membership has ended and your upcoming bookings were cancelled. Please contact the front desk.');
        done(true, 'Membership ended and upcoming bookings released.', $here);
    }
    if ($do === 'unbook') {
        $b = row('SELECT c.class_name, c.date FROM class_bookings b JOIN classes c ON c.id = b.class_id WHERE b.id = ? AND b.user_id = ?', [post('booking'), $id]);
        if (!$b) done(false, 'That booking no longer exists.', $here);
        rows('DELETE FROM class_bookings WHERE id = ?', [post('booking')]);
        notify($id, "Your booking for {$b['class_name']} on " . day($b['date'], 'j F') . ' was cancelled by the gym.');
        done(true, 'Booking removed and the member was told.', $here);
    }
    if ($do === 'delete') {
        if ($id === $me) done(false, 'You can’t delete the account you’re using.', $here);
        if (val('SELECT COUNT(*) FROM payments WHERE user_id = ?', [$id])) done(false, 'This account has payment records, so it can’t be deleted. End the membership instead.', $here);
        rows('DELETE FROM users WHERE id = ?', [$id]);
        done(true, 'Account deleted.', 'admin_users.php');
    }
    done(false, 'Unknown action.', 'admin_users.php');
}

$today = date('Y-m-d');

// Add or edit form
if (isset($_GET['new']) || isset($_GET['edit'])) {
    $u = isset($_GET['edit']) ? row('SELECT * FROM users WHERE id = ?', [$_GET['edit']]) : null;
    if (isset($_GET['edit']) && !$u) done(false, 'That account no longer exists.', 'admin_users.php');
    page_start('users', $u ? 'Edit ' . $u['name'] : 'Add a member'); ?>
    <form class="box" method="post" style="max-width:720px"><?= token() ?><input type="hidden" name="id" value="<?= $u['id'] ?? 0 ?>">
      <div class="fields">
        <label>Full name<input name="name" maxlength="100" value="<?= e($u['name'] ?? '') ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= e($u['email'] ?? '') ?>" required></label>
        <label><?= $u ? 'New password (leave blank to keep)' : 'Password (8 characters or more)' ?><input type="password" name="password" minlength="8" autocomplete="new-password" <?= $u ? '' : 'required' ?>></label>
        <label>Role<select name="role"><option value="user">Member</option><option value="admin" <?= ($u['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option></select></label>
      </div>
      <div class="actions"><a class="btn line" href="<?= $u ? "admin_users.php?view={$u['id']}" : 'admin_users.php' ?>">Cancel</a><button class="btn" name="do" value="save">Save</button></div>
    </form>
    <?php page_end(); exit;
}

// One member
if (isset($_GET['view'])) {
    $u = row('SELECT * FROM users WHERE id = ?', [$_GET['view']]);
    if (!$u) done(false, 'That account no longer exists.', 'admin_users.php');
    $plan = current_membership($pdo, $u['id']);
    $types = rows('SELECT * FROM membership_types ORDER BY price');
    $booked = rows("SELECT b.id, c.class_name, c.date, c.time FROM class_bookings b JOIN classes c ON c.id = b.class_id
        WHERE b.user_id = ? AND datetime(c.date || ' ' || c.time) > " . NOW_WIB . " ORDER BY c.date, c.time", [$u['id']]);
    $paid = rows('SELECT * FROM payments WHERE user_id = ? ORDER BY date DESC, id DESC', [$u['id']]);
    $hidden = token() . '<input type="hidden" name="id" value="' . $u['id'] . '">';
    page_start('users', $u['name'], '<span class="actions"><a class="btn line" href="admin_users.php">All members</a><a class="btn" href="admin_users.php?edit=' . $u['id'] . '">Edit details</a></span>'); ?>
    <p class="sub" style="margin:0 0 18px"><?= e($u['email']) ?> · <?= $u['role'] === 'admin' ? 'Admin' : 'Member' ?> since <?= day($u['created_at']) ?></p>
    <div class="cols">
      <div>
        <section class="box"><div class="head"><h2>Upcoming bookings</h2></div>
          <?php foreach ($booked as $b): ?><div class="row"><span class="grow"><strong><?= e($b['class_name']) ?></strong><span class="sub small"><?= day($b['date'], 'D, j M') ?> at <?= day($b['time'], 'H:i') ?></span></span>
            <form method="post" data-ask="Remove this booking? The member will be told." data-yes="Remove booking"><?= $hidden ?><input type="hidden" name="booking" value="<?= $b['id'] ?>"><button class="btn line sm" name="do" value="unbook">Remove</button></form></div>
          <?php endforeach; if (!$booked): ?><p class="empty">Nothing booked.</p><?php endif; ?>
        </section>
        <section class="box scroll"><div class="head"><h2>Payments</h2></div>
          <?php if ($paid): ?><table><tr><th>Date</th><th>For</th><th>Status</th><th class="num">Amount</th></tr>
            <?php foreach ($paid as $p): ?><tr><td><?= day($p['date']) ?></td><td><?= e($p['description'] ?: 'Membership') ?></td><td><?= badge($p['status']) ?></td><td class="num"><?= rupiah($p['amount']) ?></td></tr><?php endforeach; ?>
          </table><?php else: ?><p class="empty">No payments yet.</p><?php endif; ?>
        </section>
      </div>
      <div>
        <?php if ($u['role'] === 'user'): ?>
        <section class="box"><div class="head"><h2><?= $plan ? e($plan['plan']) . ' plan' : 'No active plan' ?></h2><?= $plan ? badge('active') : '' ?></div>
          <?php if ($plan): ?><p class="sub">Ends <?= day($plan['end_date'], 'j F Y') ?></p><?php endif; ?>
          <form method="post" style="margin-top:16px" data-ask="Record this payment and start the plan? Only do this once you have received the money." data-yes="Record payment"><?= $hidden ?>
            <label>Take a payment<select name="plan" required><?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>" <?= $plan && $plan['membership_type_id'] == $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?>, <?= rupiah($t['price']) ?></option><?php endforeach; ?></select></label>
            <p style="margin-top:12px"><button class="btn" name="do" value="sell">Record payment</button></p>
          </form>
          <?php if ($plan): ?><form method="post" style="margin-top:10px" data-ask="End this membership now? Upcoming bookings will be cancelled." data-yes="End membership"><?= $hidden ?><button class="btn line sm" name="do" value="end">End membership</button></form><?php endif; ?>
        </section>
        <?php endif; ?>
        <?php if ($u['id'] != $me && !$paid): ?>
        <form method="post" data-ask="Delete <?= e($u['name']) ?>? This can’t be undone." data-yes="Delete account"><?= $hidden ?><button class="btn line sm" name="do" value="delete">Delete account</button></form>
        <?php endif; ?>
      </div>
    </div>
    <?php page_end(); exit;
}

// List
$filter = $_GET['show'] ?? 'all';
$list = rows("SELECT u.*, m.end_date, t.name AS plan FROM users u
    LEFT JOIN memberships m ON m.id = (SELECT id FROM memberships WHERE user_id = u.id AND status = 'active' AND end_date >= ? ORDER BY end_date DESC LIMIT 1)
    LEFT JOIN membership_types t ON t.id = m.membership_type_id ORDER BY u.name", [$today]);
$tabs = ['all' => ['Everyone', fn($u) => true], 'active' => ['Active plan', fn($u) => $u['plan']],
    'none' => ['No plan', fn($u) => !$u['plan'] && $u['role'] === 'user'], 'admin' => ['Admins', fn($u) => $u['role'] === 'admin']];
if (!isset($tabs[$filter])) $filter = 'all';
page_start('users', 'Members', '<a class="btn" href="admin_users.php?new=1">Add member</a>'); ?>
<section class="box">
  <div class="head">
    <nav class="tabs"><?php foreach ($tabs as $key => [$label, $test]): ?><a href="?show=<?= $key ?>" class="<?= $key === $filter ? 'on' : '' ?>"><?= $label ?> <?= count(array_filter($list, $test)) ?></a><?php endforeach; ?></nav>
    <input class="search" type="search" placeholder="Search name or email" aria-label="Search members" data-search="#members tbody tr">
  </div>
  <div class="scroll"><table id="members"><thead><tr><th>Name</th><th>Email</th><th>Plan</th><th>Ends</th><th></th></tr></thead><tbody>
    <?php foreach (array_filter($list, $tabs[$filter][1]) as $u): ?>
      <tr><td><b><?= e($u['name']) ?></b></td><td class="sub"><?= e($u['email']) ?></td>
        <td><?= $u['role'] === 'admin' ? '<span class="tag wait">Admin</span>' : ($u['plan'] ? e($u['plan']) : '<span class="tag bad">None</span>') ?></td>
        <td><?= $u['end_date'] ? day($u['end_date']) : '' ?></td>
        <td class="num"><a class="btn line sm" href="?view=<?= $u['id'] ?>">Open</a></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</section>
<?php page_end();
