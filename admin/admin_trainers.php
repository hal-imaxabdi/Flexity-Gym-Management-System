<?php
require __DIR__ . '/layout.php';
$upcomingSql = "datetime(date || ' ' || time) > " . NOW_WIB;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = post('do'); $id = (int)post('id');
    if ($do === 'delete') {
        if (val("SELECT COUNT(*) FROM classes WHERE trainer_id = ? AND $upcomingSql", [$id]))
            done(false, 'This trainer still has upcoming classes. Give those classes to someone else first.', 'admin_trainers.php');
        rows('DELETE FROM trainers WHERE id = ?', [$id]);
        done(true, 'Trainer removed.', 'admin_trainers.php');
    }
    $name = post('name'); $email = post('email');
    $back = $id ? "admin_trainers.php?edit=$id" : 'admin_trainers.php?new=1';
    if ($name === '' || mb_strlen($name) > 100) done(false, 'Enter a name (100 characters at most).', $back);
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) done(false, 'Enter a valid email address, or leave it empty.', $back);
    $data = [$name, post('specialization'), post('phone'), $email];
    if ($id) rows('UPDATE trainers SET name = ?, specialization = ?, phone = ?, email = ? WHERE id = ?', [...$data, $id]);
    else rows('INSERT INTO trainers (name, specialization, phone, email) VALUES (?, ?, ?, ?)', $data);
    done(true, "Saved $name.", 'admin_trainers.php');
}

if (isset($_GET['new']) || isset($_GET['edit'])) {
    $t = isset($_GET['edit']) ? row('SELECT * FROM trainers WHERE id = ?', [$_GET['edit']]) : null;
    page_start('trainers', $t ? 'Edit trainer' : 'Add a trainer'); ?>
    <form class="box" method="post" style="max-width:720px"><?= token() ?><input type="hidden" name="id" value="<?= $t['id'] ?? 0 ?>">
      <div class="fields">
        <label>Name<input name="name" maxlength="100" value="<?= e($t['name'] ?? '') ?>" required></label>
        <label>Specialization<input name="specialization" maxlength="150" value="<?= e($t['specialization'] ?? '') ?>"></label>
        <label>Phone<input name="phone" maxlength="30" value="<?= e($t['phone'] ?? '') ?>"></label>
        <label>Email<input type="email" name="email" value="<?= e($t['email'] ?? '') ?>"></label>
      </div>
      <div class="actions"><a class="btn line" href="admin_trainers.php">Cancel</a><button class="btn" name="do" value="save">Save trainer</button></div>
    </form>
    <?php page_end(); exit;
}

$list = rows("SELECT t.*, (SELECT COUNT(*) FROM classes WHERE trainer_id = t.id AND $upcomingSql) AS upcoming FROM trainers t ORDER BY t.name");
page_start('trainers', 'Trainers', '<a class="btn" href="admin_trainers.php?new=1">Add trainer</a>'); ?>
<section class="box">
  <?php foreach ($list as $t): ?>
    <div class="row">
      <span class="grow"><strong><?= e($t['name']) ?></strong><span class="sub small"><?= e($t['specialization']) ?></span></span>
      <span class="grow small"><?= e($t['phone']) ?><br><span class="sub"><?= e($t['email']) ?></span></span>
      <b><?= $t['upcoming'] ?> upcoming</b>
      <span class="actions"><a class="btn line sm" href="?edit=<?= $t['id'] ?>">Edit</a>
        <form method="post" data-ask="Remove <?= e($t['name']) ?>?" data-yes="Remove trainer"><?= token() ?><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn line sm" name="do" value="delete">Remove</button></form></span>
    </div>
  <?php endforeach; if (!$list): ?><p class="sub">No trainers yet. Add one before scheduling classes.</p><?php endif; ?>
</section>
<?php page_end();
