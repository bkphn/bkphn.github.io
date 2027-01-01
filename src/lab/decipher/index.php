<?php require_once dirname(__DIR__, 2) . '/lang/bootstrap.php'; site_set_route('/lab/decipher/'); ?>
<?php
  $siteRoot = dirname(__DIR__, 2);
  $embedded = is_file($siteRoot . '/header.php') && is_file($siteRoot . '/style.css');
  $decipherFiles = ['app.js', 'decipher.css', 'data/alphabets.json', 'data/letters.json', 'data/names.json', 'data/letter-relations.json'];
  $decipherVersion = hash('sha256', site_language() . hash_file('sha256', $siteRoot . '/lang/' . site_language() . '.php') . implode('', array_map(static fn($file) => hash_file('sha256', __DIR__ . '/' . $file), $decipherFiles)));
?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>Decipher | Adam Drażyk</title>
  <?php if ($embedded): ?>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <?php endif; ?>
  <link rel="stylesheet" href="/lab/decipher/decipher.css?v=<?= $decipherVersion ?>">
  <script src="<?= site_url('/lab/decipher/app.js') ?>?v=<?= $decipherVersion ?>" data-version="<?= $decipherVersion ?>" defer></script>
  <?php site_head(); ?>
</head>
<body<?= $embedded ? '' : ' class="decipher-standalone"' ?>>
<?php
  $activePage = 'laboratorium';
  if ($embedded) require $siteRoot . '/header.php';
?>
<main class="decipher-page site-page" id="decipher-app">
  <div class="decipher-heading page-heading">
    <div>
      <p class="decipher-eyebrow page-eyebrow"><?= t('alphabet_eyebrow') ?></p>
      <h1>Decipher</h1>
      <p class="decipher-description page-intro"><?= t('decipher_intro') ?></p>
    </div>
  </div>
  <nav class="decipher-subnav" id="app-nav" aria-label="<?= t('app_nav') ?>" hidden>
    <button type="button" class="subnav-button" id="nav-menu">Menu</button>
    <button type="button" class="subnav-button" id="nav-stats"><?= t('stats') ?></button>
    <button type="button" class="subnav-button" id="nav-catalog"><?= t('catalog') ?></button>
  </nav>
  <div id="view" class="decipher-surface surface-card" aria-live="polite">
    <p class="loading-message"><?= t('loading_alphabets') ?></p>
  </div>
  <div class="decipher-notice" id="notice" role="status" aria-live="polite" hidden></div>
</main>
</body>
</html>
