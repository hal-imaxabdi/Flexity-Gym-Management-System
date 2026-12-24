<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
require_once __DIR__ . '/../config/db.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function post($key) { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }

// CSRF: every POST must carry the token from this session
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], post('csrf'))) {
    http_response_code(403);
    exit('This form has expired. Go back, refresh the page and try again.');
}

function sign_in(array $user) {
    session_regenerate_id(true); // stops session fixation
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['is_admin'] = $user['role'] === 'admin';
    header('Location: ' . ($_SESSION['is_admin'] ? '../admin/admin_dashboard.php' : '../user/dashboard.php'));
    exit;
}

function field($name, $label, $type, $auto, $value = '') { ?>
    <div>
      <label for="<?= $name ?>"><?= $label ?></label>
      <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" value="<?= e($value) ?>" <?= $auto === 'new-password' ? 'minlength="8"' : '' ?> required>
    </div>
<?php }

function page_top($title, $subtitle, $error, $linkUrl, $linkText) {
    $page = basename($_SERVER['SCRIPT_FILENAME']);
    $GLOBALS['staffLink'] = $page === 'login.php' ? [$linkUrl, $linkText] : ($page === 'admin-login.php' ? [$linkUrl, $linkText] : null);
    $photos = glob(__DIR__ . '/../assets/images/gym/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    $photo = $photos ? '../assets/images/gym/' . rawurlencode(basename($photos[0])) : '';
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
body{min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;font:14px/1.4 'Plus Jakarta Sans',sans-serif;color:#111;
  background:linear-gradient(#000c,#000b),url('<?= $photo ?>') center/cover fixed #0b0b0b}
a{color:inherit;text-decoration:none}
.home{position:fixed;top:20px;left:24px;display:flex;align-items:center;gap:12px;padding:6px 20px 6px 6px;border-radius:99px;color:#fff;font-weight:600;
  background:#ffffff1a;border:1px solid #ffffff33;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);transition:background .35s,border-color .35s,transform .35s cubic-bezier(.2,.8,.2,1)}
.home span{display:grid;place-items:center;width:36px;height:36px;border-radius:50%;background:#fff;color:#111;transition:background .35s,color .35s}
.home svg{width:18px;height:18px;transition:transform .35s cubic-bezier(.2,.8,.2,1)}
.home:hover,.home:focus-visible{background:#ffffff2e;border-color:#ffffff66;transform:translateY(-2px)}
.home:hover span,.home:focus-visible span{background:#c4141f;color:#fff}
.home:hover svg,.home:focus-visible svg{transform:translateX(-4px)}
.home:active{transform:scale(.96)}
@media(prefers-reduced-motion:reduce){.home,.home *{transition:none!important}}
main{flex:1;display:grid;place-items:center;padding:70px 16px 16px}
.card{width:min(<?= $page === 'register.php' ? 640 : 480 ?>px,100%);background:#fff;border-radius:24px;padding:28px 40px;box-shadow:0 30px 80px #000b}
.mark{display:block;height:56px;margin:0 auto 6px}
h1{font-size:25px;font-weight:800;letter-spacing:-.02em;text-align:center}
.sub{color:#666;text-align:center;margin:2px 0 16px}
.tabs{display:grid;grid-template-columns:1fr 1fr;background:#f1f1f2;border-radius:99px;padding:4px;margin-bottom:16px}
.tabs a{text-align:center;padding:8px;border-radius:99px;font-weight:600;color:#555}
.tabs a:hover{color:#111}
.tabs a[aria-current]{background:#111;color:#fff}
form{display:grid;grid-template-columns:<?= $page === 'register.php' ? '1fr 1fr' : '1fr' ?>;gap:12px 16px}
label{display:block;font-size:13px;font-weight:600;margin-bottom:5px}
input{width:100%;height:46px;font:inherit;padding:0 14px;border:1px solid #ddd;border-radius:12px;background:#fafafa}
input:focus{outline:0;border-color:#c4141f;background:#fff;box-shadow:0 0 0 4px #c4141f22}
button{grid-column:1/-1;height:50px;margin-top:6px;border:0;border-radius:99px;background:#c4141f;color:#fff;font:600 15px 'Plus Jakarta Sans',sans-serif;cursor:pointer}
button:hover{background:#a30f19}
button:focus-visible,a:focus-visible{outline:2px solid #c4141f;outline-offset:3px}
.error{background:#fdecee;color:#9b111c;border-radius:10px;padding:8px 12px;margin-bottom:12px}
.alt{text-align:center;margin-top:14px}.alt a{color:#666;font-weight:600}.alt a:hover{color:#c4141f}
@media(max-width:600px){form{grid-template-columns:1fr;gap:9px}.card{padding:20px}}
@media(max-height:700px){.mark{height:38px}.sub{display:none}h1{margin-bottom:10px}.card{padding-top:16px;padding-bottom:16px}input{height:40px}button{height:44px}main{padding-top:62px}.home{top:8px}}
</style>
</head>
<body>
<a class="home" href="../index.php">
  <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></span>
  Back to home
</a>
<main><div class="card">
  <img class="mark" src="../assets/images/logo/favicon.png" alt="Flexity">
  <h1><?= e($title) ?></h1>
  <p class="sub"><?= e($subtitle) ?></p>
  <?php if ($page !== 'admin-login.php'): ?>
  <nav class="tabs">
    <a href="login.php" <?= $page === 'login.php' ? 'aria-current="page"' : '' ?>>Log in</a>
    <a href="register.php" <?= $page === 'register.php' ? 'aria-current="page"' : '' ?>>Create account</a>
  </nav>
  <?php endif ?>
  <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
<?php }

// $alt is no longer shown: the tabs cover switching between log in and sign up
function page_bottom($button, $alt = '') { ?>
    <button type="submit"><?= e($button) ?></button>
  </form>
  <?php if ($s = $GLOBALS['staffLink']): ?><p class="alt"><a href="<?= e($s[0]) ?>"><?= e($s[1]) ?></a></p><?php endif ?>
</div></main>
</body>
</html>
<?php }
