<?php
// router.php — единая точка входа ibody.live (по образцу bite.red)
declare(strict_types=1);
require_once __DIR__.'/i18n.php';

$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri  = rtrim($uri, '/');
$parts = explode('/', trim($uri, '/'));
$lang = $parts[0] ?? '';
$page = $parts[1] ?? '';

if (!isset($LANG_META[$lang])) {
    // дефолт — английский, выбор языка через выпадающий список
    header('Location: /en/', true, 302);
    exit;
}

$dir = $lang === 'ar' ? 'rtl' : 'ltr';
$t = fn(string $k) => aa_t($lang, $k);

function page_header(string $lang, string $title, string $desc = ''): void {
    global $dir; ?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?= htmlspecialchars($title) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= htmlspecialchars($desc) ?>"><?php endif; ?>
<link rel="icon" href="/media/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/site.css">
<script defer src="https://vibemetrics.click/tracker.js" data-site-id="ibody-live" data-site-key="AYUO9ARAjfRH6cIA1MqIjGhjtNLJDua9biqefme7IDA"></script>
</head>
<body class="site-<?= $lang ?>">
<header class="nav">
  <div class="nav-in">
    <a class="brand" href="/<?= $lang ?>/"><img src="/media/ibody_logo.svg" alt="iBody"></a>
    <nav>
      <a href="/<?= $lang ?>/modes"><?= aa_t($lang,'nav_modes') ?></a>
      <a href="/<?= $lang ?>/blog"><?= aa_t($lang,'nav_blog') ?></a>
      <a href="/<?= $lang ?>/partners"><?= aa_t($lang,'nav_partners') ?></a>
    </nav>
    <div class="nav-right">
      <details class="langsel">
        <summary><?= $LANG_META[$lang]['flag'] ?></summary>
        <div class="langmenu">
          <?php foreach ($GLOBALS['LANG_META'] as $lc=>$meta): ?>
            <a href="/<?= $lc ?>/"><?= $meta['flag'] ?> <?= $meta['name'] ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <a class="login" href="/app/"><?= aa_t($lang,'nav_login') ?></a>
    </div>
  </div>
</header>
<?php
}

function page_footer(string $lang): void { ?>
<footer>
  <div class="foot-links">
    <a href="/<?= $lang ?>/privacy"><?= aa_t($lang,'privacy_t') ?></a>
    <a href="/<?= $lang ?>/terms"><?= aa_t($lang,'terms_t') ?></a>
    <a href="/<?= $lang ?>/partners"><?= aa_t($lang,'nav_partners') ?></a>
    <a href="/<?= $lang ?>/blog"><?= aa_t($lang,'nav_blog') ?></a>
  </div>
  <div class="copy">© <?= date('Y') ?> IBody. All rights reserved. · 18+</div>
</footer>
</body></html>
<?php }

switch ($page) {
case '':
case 'modes':
case 'blog':
case 'partners':
case 'privacy':
case 'terms':
    require __DIR__.'/pages.php';
    break;
default:
    http_response_code(404);
    page_header($lang, '404');
    echo '<div class="wrap"><h1>404</h1><p><a href="/'.$lang.'/">Home</a></p></div>';
    page_footer($lang);
}
