<?php
include 'config/db.php';
$plans = $pdo->query('SELECT * FROM membership_types ORDER BY price')->fetchAll();
$next = $pdo->query("SELECT c.class_name, c.date, c.time, t.name AS trainer FROM classes c LEFT JOIN trainers t ON t.id = c.trainer_id
    WHERE datetime(c.date || ' ' || c.time) > datetime('now', '+7 hours') ORDER BY c.date, c.time LIMIT 4")->fetchAll();
$e = fn($v) => htmlspecialchars((string)$v);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Flexity Gym</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:#0b0b0b;color:#fff;font:16px/1.65 'Plus Jakarta Sans',sans-serif}
a{color:inherit;text-decoration:none}
h1,h2{font-weight:800;letter-spacing:-.03em;line-height:1.08}
h1{font-size:clamp(42px,6.5vw,88px)}
h2{font-size:clamp(32px,4vw,52px);margin-bottom:20px}
.bg{position:fixed;inset:0;z-index:-1;transform-origin:52% 38%;background:center/cover #222;opacity:0}
nav{position:fixed;inset:0 0 auto;z-index:2;display:flex;gap:28px;align-items:center;padding:18px 6vw;background:linear-gradient(#000c,#0000)}
.logo{font-size:24px;font-weight:800;margin-right:auto}.logo b{color:#e11d2a}
.btn{display:inline-block;padding:13px 26px;border-radius:8px;border:1.5px solid #e11d2a;font-weight:600;text-align:center}
.red,.btn:hover{background:#e11d2a}
section{min-height:130vh;padding:100px 6vw 60px;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;background:linear-gradient(90deg,#000c,#0005 55%,#0000)}
p.lead{max-width:44ch;margin:18px 0 28px;font-size:18px}
.plans{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;width:100%}
.plan{background:#0d0d0df2;border-radius:12px;padding:26px;display:flex;flex-direction:column;gap:14px}
.price{font-size:30px;font-weight:800;color:#ff4450}.plan p{flex:1;color:#bbb}
@media(max-width:700px){nav .hide{display:none}nav{gap:16px}nav a{white-space:nowrap}nav .btn{padding:9px 16px}.glass{padding:4px 16px}.item{gap:12px}.item b{width:52px;font-size:18px}.item .btn{padding:8px 14px}}
.glass{width:min(640px,100%);background:#0d0d0db3;border:1px solid #ffffff1f;border-radius:16px;padding:6px 24px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px)}
.item{display:flex;gap:20px;align-items:center;padding:16px 0;border-top:1px solid #ffffff1f}.item:first-child{border:0}
.item b{flex:none;width:64px;font-size:22px;color:#ff4450}.item div{flex:1}.item strong{display:block}.item span{color:#bbb;font-size:14px}
.end{min-height:80vh;align-items:center;text-align:center}
footer{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:28px 6vw;background:#000c;color:#aaa;font-size:14px}
</style>
<link rel="icon" type="image/png" href="assets/images/logo/favicon.png">
</head>
<body>
<?php $photos = glob(__DIR__ . '/assets/images/gym/*.jpg'); ?>
<?php foreach ($photos as $photo): ?>
<div class="bg" style="background-image:url('assets/images/gym/<?= rawurlencode(basename($photo)) ?>')"></div>
<?php endforeach ?>
<nav>
  <a class="logo" href="index.php"><img src="assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></a>
  <a class="hide" href="#plans">Membership</a>
  <a href="auth/login.php">Log in</a>
  <a class="btn red" href="auth/register.php">Join now</a>
</nav>
<section>
  <h1>Your strongest<br>year starts here.</h1>
  <p class="lead">A bright, fully equipped gym with coached classes and simple monthly membership.</p>
  <a class="btn red" href="#plans">See membership prices</a>
</section>
<section>
  <h2>Room to train</h2>
  <p class="lead">Free weights, racks and cardio, with trainers for strength, boxing, yoga and spin.</p>
  <?php if ($next): ?>
  <div class="glass">
    <?php foreach ($next as $c): ?>
    <div class="item"><b><?= date('H:i', strtotime($c['time'])) ?></b>
      <div><strong><?= $e($c['class_name']) ?></strong><span><?= date('l, j M', strtotime($c['date'])) ?> · <?= $e($c['trainer'] ?? 'Flexity team') ?></span></div>
      <a class="btn" href="auth/login.php">Book</a></div>
    <?php endforeach ?>
  </div>
  <?php endif ?>
</section>
<section>
  <h2>Your first week</h2>
  <p class="lead">From sign-up to your first session in three steps.</p>
  <div class="glass">
    <div class="item"><b>01</b><div><strong>Create your account</strong><span>Name, email and password.</span></div></div>
    <div class="item"><b>02</b><div><strong>Pick a plan</strong><span>Group classes come with Standard and higher.</span></div></div>
    <div class="item"><b>03</b><div><strong>Book a class</strong><span>Choose a time and reserve your spot.</span></div></div>
  </div>
</section>
<section id="plans">
  <h2>Membership</h2>
  <div class="plans">
  <?php foreach ($plans as $p): ?>
    <article class="plan">
      <h3><?= $e($p['name']) ?></h3>
      <div class="price"><?= rupiah($p['price']) ?></div>
      <small>per <?= $p['duration_months'] == 1 ? 'month' : $e($p['duration_months']) . ' months' ?></small>
      <p><?= $e($p['benefits']) ?></p>
      <a class="btn" href="auth/register.php">Choose <?= $e($p['name']) ?></a>
    </article>
  <?php endforeach ?>
  </div>
</section>
<section class="end">
  <h2>The floor is yours.</h2>
  <p class="lead">Come in and start your first session.</p>
  <a class="btn red" href="auth/register.php">Join now</a>
</section>
<footer><span>Flexity Gym · Demo project, no real payments</span><a href="auth/admin-login.php">Staff login</a></footer>
<script src="assets/smooth.js"></script>
<script>
const layers = document.querySelectorAll('.bg');
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
function fly() {
  const p = scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight);
  const t = p * (layers.length - 1);
  layers.forEach((el, i) => {
    const d = t - i; // 0 when this photo is current
    el.style.opacity = d < 0 ? Math.max(0, 1 + d) : 1;
    const zoom = layers.length === 1 ? 1 + p * 0.6 : 1.05 + Math.max(0, d + 1) * 0.18;
    if (!still) el.style.transform = `scale(${zoom})`;
  });
}
addEventListener('scroll', fly, { passive: true });
addEventListener('resize', fly);
fly();
</script>
</body>
</html>
