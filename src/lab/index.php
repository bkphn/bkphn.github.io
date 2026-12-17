<?php require_once dirname(__DIR__) . '/lang/bootstrap.php'; site_set_route('/lab/'); ?>
<?php $activePage = 'laboratorium'; ?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title><?= t('lab') ?> | Adam Drażyk</title>
  <link rel="icon" type="image/png" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <?php site_head(); ?>
</head>
<body>
  <?php require dirname(__DIR__) . '/header.php'; ?>
  <main class="site-page site-page--wide">
    <div class="page-heading">
      <div>
        <p class="page-eyebrow"><?= t('programs') ?></p>
        <h1><?= t('lab') ?></h1>
        <p class="page-intro"><?= t('lab_intro') ?></p>
      </div>
    </div>
    <section class="games-grid" aria-label="<?= t('available_tools') ?>">
      <a class="game-card" href="<?= site_url('/lab/decipher/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">Aa</span></span>
        <span class="game-title">Decipher</span>
        <span class="game-description"><?= t('alphabet_learning') ?></span>
      </a>
      <a class="game-card" href="<?= site_url('/lab/grafy/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">𝒢</span></span>
        <span class="game-title"><?= t('word_graphs') ?></span>
        <span class="game-description"><?= t('word_representable') ?></span>
      </a>
      <a class="game-card" href="<?= site_url('/lab/shuffle/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">ш</span></span>
        <span class="game-title"><?= t('shuffle_squares') ?></span>
        <span class="game-description"><?= t('word_analysis') ?></span>
      </a>
      <a class="game-card" href="<?= site_url('/lab/atlas/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">Σ</span></span>
        <span class="game-title"><?= t('atlas') ?></span>
        <span class="game-description"><?= t('msc_classification') ?></span>
      </a>
      <a class="game-card" href="<?= site_url('/lab/conway/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">∞</span></span>
        <span class="game-title"><?= t('conway') ?></span>
        <span class="game-description"><?= t('cellular_simulation') ?></span>
      </a>
      <a class="game-card" href="<?= site_url('/lab/turing/') ?>">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">δ</span></span>
        <span class="game-title"><?= t('turing') ?></span>
        <span class="game-description"><?= t('turing_card') ?></span>
      </a>
    </section>
  </main>
</body>
</html>
