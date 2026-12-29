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
<title>Flexity Gym | Train with coaches, book in seconds</title>
<link rel="icon" type="image/png" href="assets/images/logo/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.3.4/dist/lenis.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#0c0c0e;color:#f4f4f5;font:16px/1.65 'Plus Jakarta Sans',sans-serif}
a{color:inherit;text-decoration:none}
h1,h2{font-weight:800;letter-spacing:-.035em;line-height:1.05}
h1{font-size:clamp(44px,8vw,104px)} h2{font-size:clamp(30px,4vw,48px);margin-bottom:36px}
nav{position:absolute;inset:0 0 auto;z-index:2;display:flex;gap:28px;align-items:center;padding:22px 6vw}
nav img{height:28px;display:block} nav .logo{margin-right:auto}
.btn{display:inline-block;padding:13px 28px;border-radius:99px;background:#d9202c;color:#fff;font-weight:600;transition:transform .25s,background .25s}
.btn:hover{transform:translateY(-2px);background:#b3121d} .btn.line{background:#ffffff14}
.hero{min-height:100svh;display:flex;flex-direction:column;justify-content:flex-end;padding:120px 6vw 9vh;position:relative;overflow:hidden}
.hero>.photo{position:absolute;inset:-8% 0;background:url('assets/images/gym/1.jpg') center/cover;z-index:-2;will-change:transform}
.hero::after{content:"";position:absolute;inset:0;background:linear-gradient(#0c0c0e66,#0c0c0e33 40%,#0c0c0e);z-index:-1}
.hero p{font-size:19px;max-width:46ch;margin:20px 0 30px;color:#d4d4d8}
.actions{display:flex;gap:12px;flex-wrap:wrap}
section{padding:110px 6vw}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}
.tile{height:460px;border-radius:24px;overflow:hidden;position:relative}
.tile img{width:100%;height:100%;object-fit:cover;transition:transform .8s} .tile:hover img{transform:scale(1.06)}
.tile div{position:absolute;inset:auto 0 0;padding:70px 24px 24px;background:linear-gradient(#0000,#000e)} .tile h3{font-size:22px}
.row{display:flex;gap:24px;align-items:center;padding:24px 0;border-top:1px solid #ffffff1f}
.row time{width:130px;font-weight:800;font-size:22px;line-height:1.2} .row time small{display:block;font-size:13px;color:#a1a1aa}
.row div{flex:1} .row strong{display:block;font-size:19px} .row span,.muted{color:#a1a1aa}
.plan{background:#17171a;border-radius:24px;padding:30px;display:flex;flex-direction:column;gap:16px}
.plan.hot{background:#f4f4f5;color:#111} .plan.hot p{color:#52525b}
.plan p{flex:1;color:#a1a1aa} .price{font-size:28px;font-weight:800} .plan .btn{text-align:center}
.cta{text-align:center} .cta h2{margin-bottom:28px}
footer{padding:30px 6vw;border-top:1px solid #ffffff1f;color:#a1a1aa;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.rise{opacity:0;transform:translateY(34px);transition:opacity .8s,transform .8s cubic-bezier(.2,.8,.2,1)} .rise.in{opacity:1;transform:none}
@media(max-width:700px){nav .hide{display:none} section{padding:70px 6vw} .tile{height:340px} .row time{width:80px;font-size:18px}}
@media(prefers-reduced-motion:reduce){.rise{opacity:1;transform:none;transition:none}}
</style>
<noscript><style>.rise{opacity:1;transform:none}</style></noscript>
</head>
<body>
<nav>
  <a class="logo" href="index.php"><img src="assets/images/logo/flexity-light.png" alt="Flexity"></a>
  <a class="hide" href="#schedule">Schedule</a>
  <a class="hide" href="#plans">Membership</a>
  <a href="auth/login.php">Log in</a>
</nav>

<header class="hero">
  <div class="photo"></div>
  <h1>Show up.<br>Get stronger.</h1>
  <p>Coached classes, serious equipment and a spot you can book from your phone in seconds.</p>
  <div class="actions"><a class="btn" href="auth/register.php">Join Flexity</a><a class="btn line" href="#schedule">See upcoming classes</a></div>
</header>

<section>
  <h2 class="rise">Train your way</h2>
  <div class="grid">
    <?php foreach ([['4', 'Strength', 'Barbells, racks and coaching on your form.'], ['3', 'Conditioning', 'Classes that build stamina without guesswork.'], ['2', 'Recovery', 'Track your weight and heart rate as you progress.']] as [$img, $title, $text]): ?>
    <article class="tile rise"><img src="assets/images/<?= $img ?>.jpg" alt="<?= $title ?>" loading="lazy"><div><h3><?= $title ?></h3><p><?= $text ?></p></div></article>
    <?php endforeach ?>
  </div>
</section>

<?php if ($next): ?>
<section id="schedule">
  <h2 class="rise">Coming up next</h2>
  <?php foreach ($next as $c): ?>
  <div class="row rise">
    <time><?= date('H:i', strtotime($c['time'])) ?><small><?= date('D, j M', strtotime($c['date'])) ?></small></time>
    <div><strong><?= $e($c['class_name']) ?></strong><span><?= $e($c['trainer'] ?? 'Flexity team') ?></span></div>
    <a class="btn line" href="auth/login.php">Book</a>
  </div>
  <?php endforeach ?>
</section>
<?php endif ?>

<section id="plans">
  <h2 class="rise">Simple membership</h2>
  <div class="grid">
  <?php foreach ($plans as $p): ?>
    <article class="plan rise <?= $p['name'] === 'Standard' ? 'hot' : '' ?>">
      <h3><?= $e($p['name']) ?></h3>
      <div class="price"><?= rupiah($p['price']) ?></div>
      <small>per <?= $p['duration_months'] == 12 ? 'year' : 'month' ?></small>
      <p><?= $e($p['benefits']) ?></p>
      <a class="btn" href="auth/register.php">Choose <?= $e($p['name']) ?></a>
    </article>
  <?php endforeach ?>
  </div>
</section>

<section class="cta rise">
  <h2>Your first class is waiting.</h2>
  <a class="btn" href="auth/register.php">Create your account</a>
</section>
<footer><span>Flexity Gym · Demo project, no real payments</span><a href="auth/admin-login.php">Staff login</a></footer>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.3.4/dist/lenis.min.js"></script>
<script>
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const seen = new IntersectionObserver(list => list.forEach(x => { if (x.isIntersecting) { x.target.classList.add('in'); seen.unobserve(x.target); } }), { threshold: .12 });
document.querySelectorAll('.rise').forEach(el => seen.observe(el));
if (window.Lenis && !still) {
  const photo = document.querySelector('.hero .photo');
  const lenis = new Lenis({ autoRaf: true, anchors: true });
  lenis.on('scroll', ({ scroll }) => { if (scroll < innerHeight) photo.style.transform = `translateY(${scroll * .08}px)`; });
}
</script>
</body>
</html>
