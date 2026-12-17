<?php require_once dirname(__DIR__) . '/lang/bootstrap.php'; site_set_route('/publikacje/'); ?>
<?php
$publications = require __DIR__ . '/publikacje-data.php';
$papersDirectory = dirname(__DIR__) . '/papers';

function publicationEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$groups = [];
foreach ($publications as $publication) {
    if (!isset($publication['year'], $publication['title'])) {
        continue;
    }
    $year = (int) $publication['year'];
    if ($year < 1800 || $year > 2200) {
        continue;
    }
    $groups[$year][] = $publication;
}
krsort($groups, SORT_NUMERIC);
?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= t('publications') ?> | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/publikacje/publikacje.css">
  <?php site_head(); ?>
</head>
<body>
    <?php
    $activePage = 'publikacje';
    require dirname(__DIR__) . '/header.php';
    ?>

    <main class="publications-page site-page">
        <div class="publications-heading page-heading">
            <div>
                <p class="publications-eyebrow page-eyebrow"><?= t('research') ?></p>
                <h1><?= t('publications') ?></h1>
                <p class="publications-intro page-intro"><?= t('publication_intro') ?></p>
            </div>
        </div>

        <div class="publications-card surface-card">
            <?php if (!$groups): ?>
                <p class="publications-empty"><?= t('no_publications') ?></p>
            <?php else: ?>
                <?php foreach ($groups as $year => $items): ?>
                    <section class="publications-year" aria-labelledby="year-<?= $year ?>">
                        <div class="publications-year-heading">
                            <h2 id="year-<?= $year ?>"><?= $year ?></h2>
                            <span class="publications-year-count"><?= count($items) ?> <?= t(site_plural_key(count($items), 'publication')) ?></span>
                        </div>
                        <ol class="publications-list">
                            <?php foreach ($items as $publication): ?>
                                <?php
                                    $title = (string) $publication['title'];
                                    $authorsRaw = $publication['authors'] ?? [];
                                    if (is_array($authorsRaw)) {
                                        $authors = implode(', ', array_filter(array_map('trim', $authorsRaw), fn($a) => $a !== ''));
                                    } else {
                                        $authors = trim((string) $authorsRaw);
                                    }

                                    $publisher = trim((string) ($publication['publisher'] ?? ''));
                                    $status = trim((string) ($publication['status'] ?? ''));
                                    $fileName = (string) ($publication['pdf'] ?? '');
                                    $validFile = $fileName !== '' && basename(str_replace('\\', '/', $fileName)) === $fileName
                                        && $fileName !== '.' && $fileName !== '..'
                                        && strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === 'pdf';
                                    $available = $validFile && is_file($papersDirectory . '/' . $fileName);
                                    $url = '/papers/' . rawurlencode($fileName);
                                ?>
                                <li class="publication-row">
                                    <?php if ($available): ?>
                                        <a class="publication-link" href="<?= publicationEscape($url) ?>" target="_blank" rel="noopener noreferrer" type="application/pdf" aria-label="<?= publicationEscape($title) ?> — <?= t('open_pdf') ?>">
                                            <span class="publication-meta">
                                                <b><span class="publication-title"><?= publicationEscape($title) ?></span></b>
                                                <?php if ($authors !== ''): ?>
                                                    <span class="publication-authors"><?= publicationEscape($authors) ?></span>
                                                <?php endif; ?>
                                                <?php if ($publisher !== '' || $status !== ''): ?>
                                                    <span class="publication-details"><?php if ($publisher !== ''): ?><span class="publication-publisher"><?= publicationEscape($publisher) ?></span><?php endif; ?><?php if ($publisher !== '' && $status !== ''): ?> ⋅ <?php endif; ?><?php if ($status !== ''): ?><span class="publication-status"><?= publicationEscape($status) ?></span><?php endif; ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <span class="publication-file" aria-hidden="true">PDF <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
                                        </a>
                                    <?php else: ?>
                                        <div class="publication-link publication-unavailable">
                                            <span class="publication-meta">
                                                <b><span class="publication-title"><?= publicationEscape($title) ?></span></b>
                                                <?php if ($authors !== ''): ?>
                                                    <span class="publication-authors"><?= publicationEscape($authors) ?></span>
                                                <?php endif; ?>
                                                <?php if ($publisher !== '' || $status !== ''): ?>
                                                    <span class="publication-details"><?php if ($publisher !== ''): ?><span class="publication-publisher"><?= publicationEscape($publisher) ?></span><?php endif; ?><?php if ($publisher !== '' && $status !== ''): ?> ⋅ <?php endif; ?><?php if ($status !== ''): ?><span class="publication-status"><?= publicationEscape($status) ?></span><?php endif; ?></span>
                                                <?php endif; ?>
                                            </span>
                                            <?php if ($fileName !== ''): ?>
                                                <span class="publication-missing"><?= t('missing_pdf') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <p class="publications-note"><?= t('publication_note') ?></p>
    </main>
</body>
</html>
