<?php require_once dirname(__DIR__, 2) . '/lang/bootstrap.php'; site_set_route('/lab/atlas/'); ?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="description" content="<?= t('atlas_meta') ?>">
  <title><?= t('atlas') ?> | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="/lab/atlas/atlas.css">
  <script src="/lab/atlas/vendor/mathjax/tex-svg-full.js" defer></script>
  <script src="<?= site_url('/lab/atlas/atlas.js') ?>" defer></script>
  <?php site_head(); ?>
</head>
<body>
  <?php
    $activePage = 'laboratorium';
    require dirname(__DIR__, 2) . '/header.php';
  ?>
  <main class="msc-page site-page site-page--atlas" id="mscApp">
    <div class="msc-heading page-heading">
      <div>
        <p class="msc-eyebrow page-eyebrow">MATHEMATICS SUBJECT CLASSIFICATION</p>
        <h1><?= t('atlas') ?></h1>
        <p class="msc-intro page-intro"><?= t('atlas_intro') ?></p>
      </div>
      <div class="msc-search-area" id="searchArea">
        <label for="mscSearch"><?= t('find_field') ?></label>
        <div class="msc-search-control">
          <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true"><circle cx="10.7" cy="10.7" r="6.3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.4 15.4 4.7 4.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          <input id="mscSearch" type="search" placeholder="<?= t('msc_example') ?>" autocomplete="off" spellcheck="false" aria-controls="mscSearchResults" aria-expanded="false" aria-autocomplete="list" aria-haspopup="listbox">
          <kbd>/</kbd>
        </div>
        <div id="mscSearchResults" class="msc-search-results" role="listbox" hidden></div>
      </div>
    </div>

    <section class="msc-explorer" aria-label="<?= t('msc_explorer') ?>">
      <div class="msc-explorer-bar">
        <div class="msc-crumbs" id="mscBreadcrumbs" aria-label="<?= t('current_path') ?>"></div>
        <span class="msc-collection">MSC2020 <span id="mscTotal"><?= t('msc_total') ?></span></span>
      </div>
      <div class="msc-columns">
        <section class="msc-column" aria-labelledby="mscFieldsLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">01</span><h2 id="mscFieldsLabel"><?= t('fields') ?></h2></div>
            <span class="msc-count" id="mscFieldsCount">—</span>
          </div>
          <div class="msc-column-list" id="mscFields" role="list" aria-label="<?= t('math_fields') ?>"></div>
        </section>
        <section class="msc-column" aria-labelledby="mscGroupsLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">02</span><h2 id="mscGroupsLabel"><?= t('groups') ?></h2></div>
            <span class="msc-count" id="mscGroupsCount">—</span>
          </div>
          <div class="msc-column-list" id="mscGroups" role="list" aria-label="<?= t('chosen_field_groups') ?>"></div>
        </section>
        <section class="msc-column" aria-labelledby="mscClassesLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">03</span><h2 id="mscClassesLabel"><?= t('classes') ?></h2></div>
            <span class="msc-count" id="mscClassesCount">—</span>
          </div>
          <div class="msc-column-list" id="mscClasses" role="list" aria-label="<?= t('chosen_group_classes') ?>"></div>
        </section>
      </div>
      <section class="msc-detail" id="mscDetail" aria-live="polite" aria-label="<?= t('selected_description') ?>">
        <div class="msc-empty"><?= t('select_field') ?></div>
      </section>
    </section>
    <p class="msc-source"><?= t('data_source') ?> <a href="https://msc2020.org/" target="_blank" rel="noopener noreferrer">Mathematics Subject Classification 2020</a> <?= t('license_fragment') ?> <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-NC-SA 4.0</a>.</p>
  </main>
</body>
</html>
