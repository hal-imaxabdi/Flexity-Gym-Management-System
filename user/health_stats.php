<?php
require __DIR__ . '/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $w = (float)($_POST['weight'] ?? 0); $h = (float)($_POST['height'] ?? 0); $hr = (int)($_POST['heart_rate'] ?? 0);
    if ($w < 25 || $w > 350 || $h < 100 || $h > 250 || $hr < 30 || $hr > 220)
        done(false, 'Check your numbers: weight 25–350 kg, height 100–250 cm, heart rate 30–220.', 'health_stats.php');
    rows('INSERT INTO health_stats (user_id, weight, bmi, heart_rate, recorded_at) VALUES (?, ?, ?, ?, NOW())', [$uid, $w, round($w / ($h / 100) ** 2, 1), $hr]);
    done(true, 'Saved.', 'health_stats.php');
}
$history = rows('SELECT * FROM health_stats WHERE user_id = ? ORDER BY recorded_at DESC, id DESC', [$uid]);
$last = $history[0] ?? null;
// Height isn't stored, so work it back from the last weight and BMI
$height = $last && $last['bmi'] > 0 ? round(sqrt($last['weight'] / $last['bmi']) * 100) : '';
$w = array_column(array_reverse($history), 'weight');
$points = '';
if (count($w) > 1) foreach ($w as $i => $v) $points .= round(5 + $i * 590 / (count($w) - 1), 1) . ',' . round(130 - ($v - min($w)) / max(1, max($w) - min($w)) * 110, 1) . ' ';
page_start('Health', 'health_stats', 'Health', '');
?>
<div class="grid">
  <section class="box wide"><h2>Weight trend</h2>
  <?php if ($last): $b = (float)$last['bmi']; $band = $b < 18.5 ? 'Underweight range' : ($b < 25 ? 'Healthy range' : ($b < 30 ? 'Overweight range' : 'Obese range')); ?>
    <div class="stats" style="flex-wrap:wrap;margin:0 0 18px">
      <div><strong class="time"><?= number_format($last['weight'], 1) ?> kg</strong><span class="sub small">Latest weight</span></div>
      <div><strong class="time"><?= number_format($b, 1) ?></strong><span class="sub small">BMI · <?= $band ?></span></div>
      <div><strong class="time"><?= (int)$last['heart_rate'] ?> bpm</strong><span class="sub small">Resting heart rate</span></div>
    </div>
  <?php endif; if ($points): ?>
    <svg viewBox="0 0 600 150" width="100%" height="190" preserveAspectRatio="none" role="img" aria-label="Weight from <?= min($w) ?> to <?= max($w) ?> kg"><path d="M0 20H600M0 75H600M0 130H600" stroke="#e8e8ec" vector-effect="non-scaling-stroke"/><polyline points="<?= trim($points) ?>"/></svg>
    <div class="between sub small"><span><?= date('j M Y', strtotime(end($history)['recorded_at'])) ?></span><span><?= min($w) ?>–<?= max($w) ?> kg</span><span><?= date('j M Y', strtotime($last['recorded_at'])) ?></span></div>
  <?php else: ?><p class="sub">Add two entries to see your trend.</p><?php endif; ?>
  </section>
  <section class="box"><h2>New entry</h2>
    <form method="post"><?= token() ?>
      <label>Weight (kg)<input type="number" name="weight" step="0.1" min="25" max="350" required></label>
      <label>Height (cm)<input type="number" name="height" min="100" max="250" value="<?= $height ?>" required></label>
      <label>Resting heart rate (bpm)<input type="number" name="heart_rate" min="30" max="220" required></label>
      <button class="btn">Save entry</button>
    </form>
  </section>
  <section class="box full scroll"><h2>History</h2>
  <?php if ($history): ?><table><tr><th>Date</th><th>Weight</th><th>BMI</th><th>Heart rate</th></tr>
    <?php foreach ($history as $s): ?><tr><td><?= date('j M Y', strtotime($s['recorded_at'])) ?></td><td><?= number_format($s['weight'], 1) ?> kg</td><td><?= number_format($s['bmi'], 1) ?></td><td><?= (int)$s['heart_rate'] ?> bpm</td></tr><?php endforeach; ?>
  </table><?php else: ?><p class="sub">No entries yet.</p><?php endif; ?>
  </section>
</div>
<?php page_end();
