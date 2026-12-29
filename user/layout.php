<?php
// Shared setup, sidebar and styles for every member page
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/booking.php';
$uid = $_SESSION['user_id'];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function rows($sql, $args = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($args); return $s->fetchAll(); }
function token() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function done($ok, $message, $to) { $_SESSION['flash'] = [$ok, $message]; header("Location: $to"); exit; }

function page_start($title, $active, $heading, $subtitle) {
    global $uid;
    $unread = rows('SELECT COUNT(*) AS n FROM notifications WHERE user_id = ? AND is_read = 0', [$uid])[0]['n'];
    $photos = glob(__DIR__ . '/../assets/images/gym/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    $photo = $photos ? '../assets/images/gym/' . rawurlencode(basename($photos[0])) : '';
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    $nav = [['dashboard', 'layout-grid', 'Overview'], ['book_class', 'dumbbell', 'Classes'], ['health_stats', 'activity', 'Health'],
        ['payments', 'wallet', 'Payments'], ['notification', 'bell', 'Alerts'], ['profile', 'user', 'Profile']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Flexity Gym</title>
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--red:#c4141f;--ink:#0d0d0f;--mute:#62626a;--line:#e8e8ec}
body{font:14px/1.45 'Plus Jakarta Sans',sans-serif;background:#f4f4f6;color:var(--ink);font-variant-numeric:tabular-nums}
a{color:inherit;text-decoration:none} ::selection{background:var(--red);color:#fff}
:focus-visible{outline:3px solid var(--red);outline-offset:2px}
svg.lucide{width:19px;height:19px;flex:none}
aside{position:fixed;inset:0 auto 0 0;width:216px;background:var(--ink);color:#fff;padding:24px 14px;display:flex;flex-direction:column;gap:4px}
aside img{width:52px;height:52px;object-fit:contain;align-self:center;margin:0 0 24px}
aside a{display:flex;gap:12px;align-items:center;padding:11px 14px;border-radius:12px;color:#b9b9c0;font-weight:600;transition:.2s}
aside a:hover{background:#ffffff14;color:#fff} aside a.on{background:var(--red);color:#fff}
aside .out{margin-top:auto}
aside b{margin-left:auto;background:#fff;color:var(--red);border-radius:99px;padding:0 7px;font-size:12px}
main{margin-left:216px;padding:28px}
h1{font-size:28px;letter-spacing:-.02em} h2{font-size:17px;margin-bottom:14px}
.sub{color:var(--mute)} header{margin-bottom:22px}
.grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
.box{background:#fff;border-radius:20px;padding:22px;grid-column:span 4;min-width:0}
.hero{grid-column:span 8;min-height:290px;color:#fff;display:flex;flex-direction:column;justify-content:flex-end;align-items:flex-start;gap:10px;background:linear-gradient(90deg,#000e,#0006),url('<?= $photo ?>') center/cover var(--ink)}
.hero h2{font-size:clamp(26px,3.2vw,40px);line-height:1.1;margin:0;max-width:18ch}
.plan{background:var(--ink);color:#fff;display:flex;flex-direction:column;justify-content:space-between;gap:16px}
.plan .sub,.hero .sub{color:#d0d0d6}
.big{font-size:56px;font-weight:800;line-height:1;letter-spacing:-.04em} .big small{font-size:16px;font-weight:600;letter-spacing:0;margin-left:6px}
.bar{height:6px;background:#8884;border-radius:9px;overflow:hidden} .bar i{display:block;height:100%;background:var(--red)}
.btn{font:600 13px 'Plus Jakarta Sans',sans-serif;display:inline-block;border:0;border-radius:99px;padding:10px 20px;background:var(--red);color:#fff;cursor:pointer;transition:background .2s,transform .2s}
.btn:hover{background:#9d0f18;transform:translateY(-1px)} .ghost{background:#ffffff24}
.row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-top:1px solid var(--line)}
.row strong{display:block} .row form{flex:none}
.wide{grid-column:span 8}
polyline{fill:none;stroke:var(--red);stroke-width:3;stroke-linecap:round;stroke-linejoin:round;vector-effect:non-scaling-stroke}
.stats{display:flex;gap:28px;margin-top:12px} .stats strong{display:block;font-size:20px}
.note{padding:13px 18px;border-radius:14px;margin-bottom:18px;font-weight:600;background:var(--ink);color:#fff} .note.bad{background:var(--red)}
@media(max-width:1100px){.box,.wide,.hero{grid-column:span 12}}
@media(max-width:760px){
aside{inset:auto 0 0 0;width:auto;flex-direction:row;padding:6px;z-index:5;overflow-x:auto}
aside img{display:none} aside a{flex-direction:column;gap:2px;font-size:11px;padding:7px 10px} aside .out{margin:0} aside b{display:none}
main{margin:0;padding:18px 14px 90px}}
.full{grid-column:span 12}
label{display:block;font-weight:600;margin:0 0 12px}
input{display:block;width:100%;margin-top:5px;padding:11px 14px;border:1px solid #cfcfd6;border-radius:12px;font:inherit}
input:focus{border-color:var(--red)} table{width:100%;border-collapse:collapse} th,td{text-align:left;padding:11px 8px;border-top:1px solid var(--line)}
.scroll{overflow-x:auto} .dark{background:var(--ink);color:#fff} .dark .sub{color:#d0d0d6} .dark ul{list-style:none;margin:14px 0;color:#d0d0d6}
.chip{display:inline-block;padding:8px 18px;border-radius:99px;background:#fff;font-weight:600;margin:0 6px 16px 0} .chip.on{background:var(--ink);color:#fff}
@media(max-width:1100px){.grid>.box{grid-column:span 12!important}}
.cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:14px}
.card{background:#fff;border-radius:18px;padding:18px;display:flex;flex-direction:column;gap:10px}
.card .btn{width:100%;margin-top:auto} .between{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.time{font-size:26px;font-weight:800;letter-spacing:-.03em;line-height:1} .small{font-size:12.5px}
.who{display:flex;align-items:center;gap:10px} .av{width:34px;height:34px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-weight:800;font-size:12px;flex:none}
.card.dark{background:var(--ink)} .card.dark .av{background:var(--red)} .card.dark .btn{background:#fff;color:var(--ink)} .dark .bar{background:#fff3}
.strip{display:flex;gap:28px;align-items:center;flex-wrap:wrap;border-radius:20px;padding:22px 26px;margin-bottom:14px} .strip .grow{flex:1;min-width:200px}
.checks{list-style:none;display:grid;gap:8px;margin-bottom:8px} .checks li{display:flex;gap:8px} .checks svg{color:var(--red);width:16px;height:16px;margin-top:2px}
.fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:0 14px}
.feed{display:flex;gap:14px;align-items:center;padding:14px 0;border-top:1px solid var(--line)} .feed .grow{flex:1}
.ico{width:40px;height:40px;border-radius:12px;background:#fbe9ea;color:var(--red);display:grid;place-items:center;flex:none} .feed.read .ico{background:#efeff2;color:var(--mute)}
.stack{display:flex;flex-direction:column;gap:14px;grid-column:span 4;min-width:0} .stack.main{grid-column:span 8}
.grid{align-items:stretch} @media(max-width:1100px){.stack,.stack.main{grid-column:span 12}}
dialog{margin:auto;border:0;border-radius:20px;padding:26px;width:min(400px,92vw);box-shadow:0 30px 80px #0006}
dialog::backdrop{background:#000a} dialog p{font-size:16px;font-weight:600;margin-bottom:20px} dialog div{display:flex;gap:10px;justify-content:flex-end}
.btn.plain{background:#efeff2;color:var(--ink)}
@media(max-width:760px){aside{gap:0}aside a{flex:1;min-width:0;padding:7px 0;font-size:10px}aside .out{margin:0}}
</style>
</head>
<body>
<aside>
  <img src="../assets/images/logo/favicon.png" alt="Flexity">
  <?php foreach ($nav as [$page, $icon, $label]): ?>
    <a href="<?= $page ?>.php" class="<?= $page === $active ? 'on' : '' ?>"><i data-lucide="<?= $icon ?>"></i><?= $label ?><?php if ($page === 'notification' && $unread): ?><b><?= $unread ?></b><?php endif; ?></a>
  <?php endforeach; ?>
  <a href="../auth/logout.php" class="out"><i data-lucide="log-out"></i>Log out</a>
</aside>
<main>
  <header><h1><?= e($heading) ?></h1><?php if ($subtitle): ?><p class="sub"><?= e($subtitle) ?></p><?php endif; ?></header>
  <?php if ($flash): ?><p class="note <?= $flash[0] ? '' : 'bad' ?>" role="status"><?= e($flash[1]) ?></p><?php endif; ?>
<?php }

function page_end() { ?>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<dialog id="ask"><p></p><div><button type="button" class="btn plain" data-no></button><button type="button" class="btn" data-yes></button></div></dialog>
<script>
const ask = document.getElementById('ask');
document.querySelectorAll('form[data-ask]').forEach(form => form.addEventListener('submit', event => {
  if (form.dataset.ok) return;
  event.preventDefault();
  const button = event.submitter, yes = ask.querySelector('[data-yes]'), no = ask.querySelector('[data-no]');
  ask.querySelector('p').textContent = form.dataset.ask;
  yes.textContent = form.dataset.yes || 'Confirm';
  no.textContent = form.dataset.no || 'Go back';
  yes.onclick = () => { form.dataset.ok = 1; ask.close(); form.requestSubmit(button); };
  no.onclick = () => ask.close();
  ask.showModal();
}));
window.lucide && lucide.createIcons();
const c = document.getElementById('count');
if (c) {
  const h = Math.max(0, Math.floor((new Date(c.dataset.at) - Date.now()) / 36e5));
  c.textContent = h < 1 ? 'starting soon' : h < 48 ? `in ${h} hours` : `in ${Math.floor(h / 24)} days`;
}
if (window.gsap && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  gsap.from('.box', {y: 24, opacity: 0, duration: .7, ease: 'expo.out', stagger: .07, clearProps: 'all'});
  gsap.from('.bar i', {width: 0, duration: 1.2, delay: .3, ease: 'expo.out'});
  gsap.from('polyline', {clipPath: 'inset(0 100% 0 0)', duration: 1.2, delay: .4, ease: 'power2.out'});
  document.querySelectorAll('[data-num]').forEach(el => {
    const n = {v: 0};
    gsap.to(n, {v: +el.dataset.num, duration: 1.2, ease: 'expo.out', onUpdate: () => el.textContent = Math.round(n.v)});
  });
}
</script>
<script src="../assets/smooth.js"></script>
</body>
</html>
<?php }
