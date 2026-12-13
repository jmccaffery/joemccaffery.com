<?php
// Nolan McCaffery pitching archive. Reads stories.json; no database.
declare(strict_types=1);

$data = json_decode((string)file_get_contents(__DIR__ . '/stories.json'), true) ?: [];
$player = $data['player'] ?? [];
$seasons = $data['seasons'] ?? [];
$links = $data['links'] ?? [];

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function nice_date(string $ymd): string {
    $t = strtotime($ymd);
    return $t ? date('M j, Y', $t) : $ymd;
}

$total = 0;
$updated = '';
foreach ($seasons as $s) {
    foreach ($s['items'] ?? [] as $it) {
        $total++;
        if (($it['date'] ?? '') > $updated) $updated = $it['date'];
    }
}
$name = $player['name'] ?? '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (!empty($data['noindex'])): ?><meta name="robots" content="noindex"><?php endif; ?>
<title><?= h($name) ?> · <?= h($data['kicker'] ?? 'Career archive') ?></title>
<meta name="description" content="<?= h($data['description'] ?? '') ?>">
<style>
  :root {
    --ink: #1c1c1c; --muted: #6b6b6b; --line: #e4e0da; --paper: #fbfaf7;
    --accent: #d9661f; --accent-soft: #fbeee5; --star: #b5481a;
  }
  * { box-sizing: border-box; }
  body { margin: 0; background: var(--paper); color: var(--ink);
         font: 16px/1.5 Georgia, "Times New Roman", serif; }
  a { color: inherit; }
  .wrap { max-width: 860px; margin: 0 auto; padding: 0 20px; }
  header { border-bottom: 4px solid var(--ink); padding: 40px 0 24px; }
  .kicker { font: 600 12px/1 system-ui, sans-serif; letter-spacing: .14em; text-transform: uppercase; color: var(--accent); }
  h1 { font-size: clamp(34px, 6vw, 54px); line-height: 1.05; margin: 10px 0 8px; letter-spacing: -.01em; }
  .bio { color: var(--muted); font-size: 17px; margin: 0; }
  nav.seasons { position: sticky; top: 0; z-index: 2; background: var(--paper); border-bottom: 1px solid var(--line);
                font: 600 13px/1 system-ui, sans-serif; }
  nav.seasons .wrap { scrollbar-width: none; display: flex; gap: 6px; overflow-x: auto; padding-top: 10px; padding-bottom: 10px; }
  nav.seasons a { text-decoration: none; padding: 7px 11px; border-radius: 999px; white-space: nowrap; border: 1px solid var(--line); }
  nav.seasons a:hover { border-color: var(--ink); }
  section.season { padding: 34px 0 10px; scroll-margin-top: 50px; }
  h2 { font-size: 26px; margin: 0; }
  .sub { font: 14px/1.4 system-ui, sans-serif; color: var(--muted); margin: 4px 0 0; }
  .line { display: inline-block; margin-top: 12px; font: 600 14px/1.4 system-ui, sans-serif;
          background: var(--accent-soft); color: #7a3510; padding: 6px 10px; border-radius: 6px; }
  .honor { font: 600 14px/1.4 system-ui, sans-serif; color: var(--star); margin: 10px 0 0; }
  ol.stories { list-style: none; padding: 0; margin: 18px 0 0; border-top: 1px solid var(--line); }
  ol.stories li { display: grid; grid-template-columns: 108px 1fr; gap: 4px 18px; padding: 14px 0; border-bottom: 1px solid var(--line); }
  .date { font: 13px/1.6 system-ui, sans-serif; color: var(--muted); padding-top: 2px; }
  .title { font-size: 18px; line-height: 1.3; font-weight: 700; text-decoration: none; }
  .title:hover { text-decoration: underline; }
  li.star .title::before { content: "★ "; color: var(--star); }
  .meta { font: 13px/1.5 system-ui, sans-serif; color: var(--muted); margin-top: 3px; }
  .meta a { color: var(--muted); }
  .paid { font: 700 11px/1 system-ui, sans-serif; color: #fff; background: var(--ink); border-radius: 3px;
          padding: 2px 4px; margin-left: 6px; vertical-align: 2px; }
  .note { font: 14px/1.45 system-ui, sans-serif; margin-top: 4px; }
  footer { margin: 40px 0 60px; padding-top: 20px; border-top: 4px solid var(--ink); font: 14px/1.6 system-ui, sans-serif; }
  footer h3 { font: 600 12px/1 system-ui, sans-serif; letter-spacing: .14em; text-transform: uppercase; color: var(--accent); margin: 0 0 10px; }
  footer ul { margin: 0 0 18px; padding-left: 18px; }
  footer p { color: var(--muted); margin: 6px 0; }
  @media (max-width: 560px) {
    ol.stories li { grid-template-columns: 1fr; gap: 2px; }
    .title { font-size: 17px; }
  }
</style>
</head>
<body>
<header>
  <div class="wrap">
    <div class="kicker"><?= h($data['kicker'] ?? 'Career archive') ?></div>
    <h1><?= h($name) ?></h1>
    <p class="bio"><?= h(implode(' · ', array_filter([$player['position'] ?? '', $player['hometown'] ?? '', isset($player['high_school']) ? $player['high_school'] . ' High School' : '', $player['class'] ?? '', $player['college'] ?? '']))) ?></p>
  </div>
</header>

<nav class="seasons" aria-label="Seasons">
  <div class="wrap">
  <?php foreach ($seasons as $s): ?>
    <a href="#s<?= h($s['id']) ?>"><?= h($s['tab'] ?? explode(' · ', $s['title'])[0]) ?></a>
  <?php endforeach; ?>
  </div>
</nav>

<main class="wrap">
<?php foreach ($seasons as $s): ?>
  <section class="season" id="s<?= h($s['id']) ?>">
    <h2><?= h($s['title']) ?></h2>
    <?php if (!empty($s['subtitle'])): ?><p class="sub"><?= h($s['subtitle']) ?></p><?php endif; ?>
    <?php if (!empty($s['line'])): ?><div class="line"><?= h($s['line']) ?></div><?php endif; ?>
    <?php foreach ($s['honors'] ?? [] as $hon): ?><p class="honor">★ <?= h($hon) ?></p><?php endforeach; ?>
    <ol class="stories">
    <?php foreach ($s['items'] ?? [] as $it): ?>
      <li class="<?= !empty($it['star']) ? 'star' : '' ?>">
        <div class="date"><?= h($it['date_label'] ?? nice_date($it['date'])) ?></div>
        <div>
          <a class="title" href="<?= h($it['url']) ?>" rel="noopener" target="_blank"><?= h($it['title']) ?></a>
          <div class="meta">
            <?= h($it['outlet']) ?><?php if (!empty($it['paid'])): ?><span class="paid" title="Subscription required">$</span><?php endif; ?>
            <?php foreach ($it['also'] ?? [] as $a): ?>
              · also <a href="<?= h($a['url']) ?>" rel="noopener" target="_blank"><?= h($a['outlet']) ?></a><?php if (!empty($a['paid'])): ?><span class="paid" title="Subscription required">$</span><?php endif; ?>
            <?php endforeach; ?>
          </div>
          <?php if (!empty($it['note'])): ?><div class="note"><?= h($it['note']) ?></div><?php endif; ?>
        </div>
      </li>
    <?php endforeach; ?>
    </ol>
  </section>
<?php endforeach; ?>

<footer>
  <?php if ($links): ?>
  <h3>Profiles and stats</h3>
  <ul>
    <?php foreach ($links as $l): ?><li><a href="<?= h($l['url']) ?>" rel="noopener" target="_blank"><?= h($l['title']) ?></a></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>
  <p><?= $total ?> stories · latest <?= h(nice_date($updated)) ?>. ★ marks stories about <?= h(explode(' ', $name)[0]) ?>; <span class="paid" style="margin-left:0">$</span> means the outlet needs a subscription.</p>
</footer>
</main>
</body>
</html>
