<?php
// Shared setup, sidebar, styles and helpers for every admin page
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config/db.php';      // also blocks anyone who is not an admin
require_once __DIR__ . '/../config/booking.php'; // CSRF check, membership rules, seat limit
$me = (int)$_SESSION['user_id'];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function rows($sql, $args = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($args); return $s->fetchAll(); }
function row($sql, $args = []) { return rows($sql, $args)[0] ?? null; }
function val($sql, $args = []) { $r = row($sql, $args); return $r ? reset($r) : null; }
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function token() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function done($ok, $message, $to) { $_SESSION['flash'] = [$ok, $message]; header("Location: $to"); exit; }
function day($d, $f = 'j M Y') { return date($f, strtotime($d)); }
function notify($userId, $message) { rows('INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())', [$userId, $message]); }

// A payment taken at the front desk. Price and length come from the database,
// and the membership starts (or extends) at the same time, so the two never disagree.
function sell_plan($userId, $typeId) {
    global $pdo;
    $member = row("SELECT id FROM users WHERE id = ? AND role = 'user'", [$userId]);
    $type = row('SELECT * FROM membership_types WHERE id = ?', [$typeId]);
    if (!$member || !$type) return [false, 'Choose a member and a plan from the lists.'];
    $plan = current_membership($pdo, $userId);
    $renew = $plan && $plan['membership_type_id'] == $type['id'];
    $start = $renew ? $plan['start_date'] : date('Y-m-d');
    $end = date('Y-m-d', strtotime(($renew ? $plan['end_date'] : $start) . " +{$type['duration_months']} months"));
    $pdo->beginTransaction();
    rows("UPDATE memberships SET status = 'expired' WHERE user_id = ? AND status = 'active'", [$userId]);
    rows("INSERT INTO memberships (user_id, membership_type_id, start_date, end_date, status) VALUES (?, ?, ?, ?, 'active')", [$userId, $type['id'], $start, $end]);
    rows("INSERT INTO payments (user_id, amount, status, description, date) VALUES (?, ?, 'paid', ?, NOW())", [$userId, $type['price'], "{$type['name']} membership (front desk)"]);
    notify($userId, "{$type['name']} membership active until " . day($end, 'j F Y') . '.');
    $pdo->commit();
    return [true, "Payment recorded. {$type['name']} is active until " . day($end, 'j F Y') . '.'];
}

function badge($status) {
    $class = ['paid' => 'ok', 'active' => 'ok', 'pending' => 'wait', 'failed' => 'bad'][$status] ?? '';
    return '<span class="tag ' . $class . '">' . e(ucfirst($status)) . '</span>';
}
function seats($booked) {
    return '<div class="seats"><span>' . (int)$booked . ' / ' . SEATS . ' booked</span><div class="bar"><i style="width:' . min(100, round($booked / SEATS * 100)) . '%"></i></div></div>';
}

function page_start($active, $heading, $action = '') {
    global $me;
    $name = val('SELECT name FROM users WHERE id = ?', [$me]);
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    $nav = [['dashboard', 'layout-grid', 'Overview'], ['users', 'users', 'Members'], ['classes', 'dumbbell', 'Classes'],
        ['trainers', 'user-check', 'Trainers'], ['payments', 'wallet', 'Payments'], ['notifications', 'send', 'Messages']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($heading) ?> | Flexity Admin</title>
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--red:#c4141f;--ink:#0d0d0f;--mute:#62626a;--line:#e8e8ec;--soft:#f4f4f6}
body{font:14px/1.45 'Plus Jakarta Sans',sans-serif;background:var(--soft);color:var(--ink);font-variant-numeric:tabular-nums}
a{color:inherit;text-decoration:none} ::selection{background:var(--red);color:#fff}
:focus-visible{outline:3px solid var(--red);outline-offset:2px}
svg.lucide{width:19px;height:19px;flex:none}
aside{position:fixed;inset:0 auto 0 0;width:216px;background:var(--ink);color:#fff;padding:24px 14px;display:flex;flex-direction:column;gap:4px;z-index:5}
aside img{width:52px;height:52px;object-fit:contain;align-self:center}
aside .who{text-align:center;color:#8d8d96;font-size:12.5px;margin:8px 0 20px}
aside a{display:flex;gap:12px;align-items:center;padding:11px 14px;border-radius:12px;color:#b9b9c0;font-weight:600;transition:background .2s,color .2s}
aside a:hover{background:#ffffff14;color:#fff} aside a.on{background:var(--red);color:#fff}
aside .out{margin-top:auto}
main{margin-left:216px;padding:28px}
header{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:22px}
h1{font-size:28px;letter-spacing:-.02em} h2{font-size:17px}
.sub{color:var(--mute)} .small{font-size:12.5px}
.box{background:#fff;border-radius:20px;padding:22px;min-width:0;margin-bottom:18px}
.head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px}
.cols{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:18px;align-items:start}
.figures{display:grid;grid-template-columns:repeat(3,1fr);background:var(--ink);color:#fff}
.figures div+div{border-left:1px solid #ffffff1f;padding-left:24px}
.figures strong{display:block;font-size:34px;font-weight:800;letter-spacing:-.03em;line-height:1.2}
.figures span{color:#b9b9c0}
.btn{font:600 13px 'Plus Jakarta Sans',sans-serif;display:inline-flex;align-items:center;gap:7px;border:1.5px solid var(--red);border-radius:99px;padding:8px 18px;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap}
.btn:hover{background:#9d0f18;border-color:#9d0f18}
.btn.line{background:#fff;color:var(--ink);border-color:#d6d6dc} .btn.line:hover{border-color:var(--ink)}
.btn.sm{padding:5px 13px;font-size:12.5px}
.actions{display:flex;gap:8px;justify-content:flex-end;align-items:center;flex-wrap:wrap}
table{width:100%;border-collapse:collapse} th,td{text-align:left;padding:11px 8px;border-top:1px solid var(--line);vertical-align:middle}
th{color:var(--mute);font-weight:600;font-size:12.5px;border-top:0} .num{text-align:right}
.scroll{overflow-x:auto}
.tag{display:inline-block;padding:3px 10px;border-radius:99px;background:var(--soft);font-weight:600;font-size:12px}
.tag.ok{background:var(--ink);color:#fff} .tag.wait{background:#fff;border:1.5px solid var(--ink)} .tag.bad{background:#fbe9ea;color:#9b111c}
.row{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:13px 0;border-top:1px solid var(--line);flex-wrap:wrap}
.row .grow{flex:1;min-width:170px} .row strong{display:block}
.when{width:76px;font-weight:800;font-size:20px;line-height:1.1;letter-spacing:-.02em} .when small{display:block;font-size:12px;font-weight:600;color:var(--mute);letter-spacing:0}
.seats{width:150px;font-size:12.5px;font-weight:600}
.bar{height:6px;background:var(--line);border-radius:9px;overflow:hidden;margin-top:5px} .bar i{display:block;height:100%;background:var(--red)}
.chart{display:flex;gap:10px;align-items:flex-end;height:150px}
.chart div{flex:1;height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:6px;font-size:12px;color:var(--mute)}
.chart i{display:block;width:100%;background:var(--ink);border-radius:8px 8px 2px 2px;min-height:3px} .chart div:last-child i{background:var(--red)}
label{display:block;font-weight:600;font-size:13px}
input,select,textarea{display:block;width:100%;margin-top:5px;padding:10px 13px;border:1px solid #d6d6dc;border-radius:12px;font:inherit;background:#fff;font-weight:400}
input:focus,select:focus,textarea:focus{border-color:var(--red)}
.fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:16px} .wide{grid-column:1/-1}
.tabs{display:flex;gap:6px;flex-wrap:wrap} .tabs a{padding:7px 16px;border-radius:99px;background:var(--soft);font-weight:600} .tabs a.on{background:var(--ink);color:#fff}
.search{max-width:260px;margin:0}
.note{padding:13px 18px;border-radius:14px;margin-bottom:18px;font-weight:600;background:var(--ink);color:#fff} .note.bad{background:var(--red)}
.empty{color:var(--mute);padding:14px 0;border-top:1px solid var(--line)}
dialog{margin:auto;border:0;border-radius:20px;padding:26px;width:min(420px,92vw);box-shadow:0 30px 80px #0006}
dialog::backdrop{background:#000a} dialog p{font-size:16px;font-weight:600;margin-bottom:20px}
@media(max-width:1100px){.cols{grid-template-columns:minmax(0,1fr)}}
[hidden]{display:none!important}
@media(max-width:760px){
aside{inset:auto 0 0 0;width:auto;flex-direction:row;padding:6px;overflow-x:auto}
aside img,aside .who{display:none} aside a{flex-direction:column;gap:2px;font-size:11px;padding:7px 9px} aside .out{margin:0}
main{margin:0;padding:18px 14px 90px}
.figures{grid-template-columns:1fr;gap:10px} .figures div+div{border:0;padding:0}}
@media(max-width:760px){aside{gap:0}aside a{flex:1;min-width:0;padding:7px 0;font-size:10px}aside .out{margin:0}}
</style>
</head>
<body>
<aside>
  <img src="../assets/images/logo/favicon.png" alt="Flexity">
  <p class="who"><?= e($name) ?></p>
  <?php foreach ($nav as [$page, $icon, $label]): ?>
    <a href="admin_<?= $page ?>.php" <?= $page === $active ? 'class="on" aria-current="page"' : '' ?>><i data-lucide="<?= $icon ?>"></i><?= $label ?></a>
  <?php endforeach; ?>
  <a href="../auth/admin-logout.php" class="out"><i data-lucide="log-out"></i>Log out</a>
</aside>
<main>
  <header><h1><?= e($heading) ?></h1><?= $action ?></header>
  <?php if ($flash): ?><p class="note <?= $flash[0] ? '' : 'bad' ?>" role="status"><?= e($flash[1]) ?></p><?php endif; ?>
<?php }

function page_end() { ?>
</main>
<dialog id="ask"><p></p><div class="actions"><button type="button" class="btn line" data-no>Go back</button><button type="button" class="btn" data-yes></button></div></dialog>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
const ask = document.getElementById('ask');
document.querySelectorAll('form[data-ask]').forEach(form => form.addEventListener('submit', event => {
  if (form.dataset.ok) return;
  event.preventDefault();
  const button = event.submitter, yes = ask.querySelector('[data-yes]');
  ask.querySelector('p').textContent = form.dataset.ask;
  yes.textContent = form.dataset.yes || 'Confirm';
  yes.onclick = () => { form.dataset.ok = 1; ask.close(); form.requestSubmit(button); };
  ask.querySelector('[data-no]').onclick = () => ask.close();
  ask.showModal();
}));
// Search box: hides rows that don't match
document.querySelectorAll('[data-search]').forEach(box => box.addEventListener('input', () => {
  const q = box.value.toLowerCase();
  document.querySelectorAll(box.dataset.search).forEach(r => r.hidden = !r.textContent.toLowerCase().includes(q));
}));
window.lucide && lucide.createIcons();
if (window.gsap && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  gsap.from('.bar i', {width: 0, duration: 1, ease: 'expo.out'});
  gsap.from('.chart i', {height: 0, duration: 1, ease: 'expo.out', stagger: .06});
  document.querySelectorAll('[data-num]').forEach(el => {
    const n = {v: 0}, money = el.dataset.money;
    gsap.to(n, {v: +el.dataset.num, duration: 1, ease: 'expo.out', onUpdate: () => el.textContent = (money ? 'Rp ' : '') + Math.round(n.v).toLocaleString('id-ID')});
  });
}
</script>
<script src="../assets/smooth.js"></script>
</body>
</html>
<?php }
