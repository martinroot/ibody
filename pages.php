<?php
// pages.php — рендер страниц ibody.live
// Доступны: $lang, $page, $t
$SAMPLES = [
  ['name'=>'Twerk','video'=>'/media/samples/twerk.mp4','poster'=>'/media/samples/twerk.jpg'],
  ['name'=>'Deepthroat','video'=>'/media/samples/deepthroat.mp4','poster'=>'/media/samples/deepthroat.jpg'],
  ['name'=>'Orgasm','video'=>'/media/samples/orgasm.mp4','poster'=>'/media/samples/orgasm.jpg'],
  ['name'=>'Throatpie','video'=>'/media/samples/throatpie.mp4','poster'=>'/media/samples/throatpie.jpg'],
  ['name'=>'Blink Blowjob','video'=>'/media/samples/blink_blowjob.mp4','poster'=>'/media/samples/blink_blowjob.jpg'],
  ['name'=>'Two Girls','video'=>'/media/samples/two_girls_blowjob.mp4','poster'=>'/media/samples/two_girls_blowjob.jpg'],
  ['name'=>'Zoom Out','video'=>'/media/samples/zoom_out_missionary.mp4','poster'=>'/media/samples/zoom_out_missionary.jpg'],
];

$modesData = json_decode(file_get_contents(__DIR__.'/modes_data.json'), true)['modes'] ?? [];
$tagCounts = [];
foreach ($modesData as $m) $tagCounts[$m['tag']] = ($tagCounts[$m['tag']] ?? 0) + 1;

// ─── HOME ───
if ($page === '') {
    page_header($lang, aa_t($lang,'hero_t').' | IBody', aa_t($lang,'hero_s'));
    ?>
<section class="hero">
  <h1><?= $t('hero_t') ?></h1>
  <p class="sub"><?= $t('hero_s') ?></p>
  <a class="cta" href="/app/"><?= $t('cta') ?> →</a>
  <div class="ribbon" id="ribbon">
    <div class="rb-track" id="rbTrack">
      <?php
      // лента: сэмплы + стиллы, продублированные для бесшовного цикла
      $items = [];
      foreach ($SAMPLES as $smp) $items[] = ['type'=>'video','src'=>$smp['video'],'poster'=>$smp['poster'],'cap'=>$smp['name']];
      $items[] = ['type'=>'image','src'=>'/media/samples/rough_deepthroat.jpg','cap'=>'Before / After'];
      ?>
      <?php foreach (array_merge($items, $items) as $i => $it): ?>
        <figure class="rb-item" data-real="<?= $i % count($items) ?>">
          <?php if ($it['type']==='video'): ?>
            <video src="<?= $it['src'] ?>" poster="<?= $it['poster'] ?>" muted loop playsinline preload="none" data-autoplay></video>
          <?php else: ?>
            <img src="<?= $it['src'] ?>" alt="" loading="lazy">
          <?php endif; ?>
          <figcaption><b><?= htmlspecialchars($it['cap']) ?></b><span>AI Generated</span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="wrap">
  <h2 class="h2"><?= $t('features_h') ?></h2>
  <p class="mut"><?= $t('features_sh') ?></p>
  <div class="grid4">
    <div class="card"><h3><?= $t('f1_t') ?></h3><p><?= $t('f1_d') ?></p></div>
    <div class="card"><h3><?= $t('f2_t') ?></h3><p><?= $t('f2_d') ?></p></div>
    <div class="card"><h3><?= $t('f3_t') ?></h3><p><?= $t('f3_d') ?></p></div>
    <div class="card"><h3><?= $t('f4_t') ?></h3><p><?= $t('f4_d') ?></p></div>
  </div>
</section>

<section class="wrap">
  <h2 class="h2"><?= $t('ba_t') ?></h2>
  <p class="mut"><?= $t('ba_d') ?></p>
  <div class="before-after">
    <div class="ba-block">
      <img src="/media/samples/rough_deepthroat.jpg" alt="<?= $t('ba_before') ?>" loading="lazy">
      <span class="ba-tag"><?= $t('ba_before') ?></span>
    </div>
    <div class="ba-block">
      <video src="/media/samples/deepthroat.mp4" muted loop playsinline preload="none" data-autoplay poster="/media/samples/deepthroat.jpg"></video>
      <span class="ba-tag after"><?= $t('ba_after') ?> VIDEO</span>
    </div>
  </div>
</section>

<section class="wrap">
  <div class="cta-band">
    <div><h3><?= $t('cta2_t') ?></h3><p class="mut"><?= $t('cta2_d') ?></p></div>
    <a class="cta" href="/app/"><?= $t('cta') ?> →</a>
  </div>
</section>

<script src="/assets/animate.js"></script>
<script src="/assets/ribbon.js"></script>
    <?php
    page_footer($lang);
    exit;
}

// ─── MODES ───
if ($page === 'modes') {
    // группируем по тегам
    $groups = [];
    foreach ($modesData as $m) $groups[$m['tag']][] = $m;
    page_header($lang, aa_t($lang,'modes_t').' ('.count($modesData).') — IBody');
    ?>
<section class="wrap wide">
  <h1 class="h2"><?= $t('modes_t') ?></h1>
  <p class="mut"><?= count($modesData) ?> <?= $t('modes_s') ?> · <?= $t('coins') ?></p>
  <p class="rules-note"><?= $t('rules_note') ?> → <a href="/<?= $lang ?>/terms"><?= $t('terms_t') ?></a></p>
  <?php foreach ($groups as $tag => $list): ?>
    <h3 class="tag-h"><?= htmlspecialchars($tag) ?> <span class="cnt"><?= count($list) ?></span></h3>
    <div class="modes-grid">
      <?php foreach ($list as $m):
        $lname = $m['localized_name'][$lang] ?? $m['localized_name']['en'] ?? $m['name'];
        $desc  = $m['description'][$lang] ?? $m['description']['en'] ?? ''; ?>
      <div class="mode-card" <?= $desc ? 'title="'.htmlspecialchars($desc).'"' : '' ?>>
        <div class="mode-emoji">🎬</div>
        <div class="mode-name"><?= htmlspecialchars($lname) ?></div>
        <div class="mode-slug"><?= htmlspecialchars($m['name']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>
    <?php
    page_footer($lang);
    exit;
}

// ─── BLOG ───
if ($page === 'blog') {
    page_header($lang, aa_t($lang,'blog_t').' — IBody');
    ?>
<section class="wrap">
  <a class="back" href="/<?= $lang ?>/">← </a>
  <h1 class="h2"><?= $t('blog_t') ?></h1>
  <p class="mut"><?= $t('blog_s') ?></p>
  <p class="empty"><?= $t('blog_empty') ?></p>
</section>
    <?php page_footer($lang); exit;
}

// ─── PARTNERS ───
if ($page === 'partners') {
    page_header($lang, aa_t($lang,'partners_t').' — IBody');
    ?>
<section class="wrap">
  <a class="back" href="/<?= $lang ?>/">← </a>
  <h1 class="h2"><?= $t('partners_t') ?></h1>
  <p class="mut"><?= $t('partners_h') ?></p>
  <div class="grid4">
    <div class="card"><h3>up to 80%</h3><p>commission on payments</p></div>
    <div class="card"><h3>Lifetime</h3><p>revenue per referred user</p></div>
    <div class="card"><h3>24/7</h3><p>real-time statistics</p></div>
    <div class="card"><h3>Ready-made</h3><p>links, tracker postbacks</p></div>
  </div>
  <p><a class="cta" href="https://t.me/+partners">Become a partner →</a></p>
</section>
    <?php page_footer($lang); exit;
}

// ─── PRIVACY / TERMS ───
$body = $page === 'privacy'
? <<<HTML
<p><b>Updated June 30, 2026 · IBody</b></p>
<p>At IBody we take your data seriously. This policy explains what information we collect, how we use it, and what rights you have.</p>
<p><b>Uploaded images</b> are encrypted and deleted after processing. We do not sell data and do not use your prompts for advertising.</p>
<p>We store account email, hashed API keys and request logs (timestamps, task ids, credits spent). Logs older than 180 days are purged automatically.</p>
<p>Deletion requests: support via Telegram.</p>
HTML
: <<<HTML
<p><b>Updated June 30, 2026 · IBody</b></p>
<p>These Terms govern your use of the IBody service and constitute a legally binding agreement. By accessing the Service, you agree to these terms.</p>
<p><b>Adults only (18+).</b> Prohibited: any content involving minors; non-consensual intimate imagery of real people; illegal content under applicable law.</p>
<p><b>Credits</b> are prepaid and non-transferable. Subscriptions renew until cancelled; cancellation stops future charges. Usage limitations may apply per plan.</p>
<p>Abuse of the service leads to account termination without refund.</p>
HTML;
if ($page === 'privacy' || $page === 'terms') {
    $title = $page === 'privacy' ? $t('privacy_t') : $t('terms_t');
    page_header($lang, $title.' — IBody');
    ?>
<section class="wrap legal">
  <a class="back" href="/<?= $lang ?>/">← </a>
  <h1 class="h2"><?= $title ?></h1>
  <?= $body ?>
</section>
    <?php page_footer($lang); exit;
}
