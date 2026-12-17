<?php require_once dirname(__DIR__) . '/lang/bootstrap.php'; site_set_route('/dzialalnosc/'); ?>
<?php
$activities = require __DIR__ . '/dzialalnosc-data.php';

function activityEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function activityExternalUrl($value) {
    if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_URL)) {
        return null;
    }
    return in_array(strtolower(parse_url($value, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)
        ? $value : null;
}

function activityPdfUrl($value) {
    if (!is_string($value) || $value === '' || basename(str_replace('\\', '/', $value)) !== $value
        || strtolower(pathinfo($value, PATHINFO_EXTENSION)) !== 'pdf') {
        return null;
    }
    $directory = realpath(__DIR__ . '/materialy');
    $file = $directory !== false ? realpath($directory . DIRECTORY_SEPARATOR . $value) : false;
    if ($file === false || !str_starts_with($file, $directory . DIRECTORY_SEPARATOR) || !is_file($file)) {
        return null;
    }
    return '/dzialalnosc/materialy/' . rawurlencode($value);
}

function activityText($value) {
    return is_scalar($value) ? trim((string) $value) : '';
}

$groups = [];
foreach ($activities as $activity) {
    if (!is_array($activity) || activityText($activity['title'] ?? '') === '') {
        continue;
    }
    $year = filter_var($activity['year'] ?? null, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1800, 'max_range' => 2200]]);
    if ($year === false) {
        continue;
    }
    $groups[$year][] = $activity;
}
krsort($groups, SORT_NUMERIC);
?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= t('scientific_activity') ?> | Adam Drażyk</title>
    <link rel="icon" type="image/x-icon" href="/images/icon.png">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/publikacje/publikacje.css">
    <link rel="stylesheet" href="/dzialalnosc/dzialalnosc.css">
  <?php site_head(); ?>
</head>
<body>
    <?php
    $activePage = 'dzialalnosc';
    require dirname(__DIR__) . '/header.php';
    ?>

    <main class="activities-page publications-page site-page">
        <div class="page-heading">
            <div>
                <p class="page-eyebrow"><?= t('research') ?></p>
                <h1><?= t('scientific_activity') ?></h1>
                <p class="page-intro"><?= t('activity_intro') ?></p>
            </div>
        </div>

        <div class="publications-card surface-card">
            <?php if (!$groups): ?>
                <p class="publications-empty"><?= t('no_entries') ?></p>
            <?php else: ?>
                <?php foreach ($groups as $year => $items): ?>
                    <section class="publications-year" aria-labelledby="year-<?= $year ?>">
                        <div class="publications-year-heading">
                            <h2 id="year-<?= $year ?>"><?= $year ?></h2>
                        </div>
                        <ul class="publications-list">
                            <?php foreach ($items as $activity): ?>
                                <?php
                                $title = activityText($activity['title']);
                                $type = activityText($activity['type'] ?? '');
                                if ($type === '' && ($activity['category'] ?? '') === 'oeis') $type = 'OEIS';
                                $details = array_filter(array_map('activityText', [
                                    $activity['role'] ?? '',
                                    $activity['event'] ?? '',
                                ]), fn($value) => $value !== '');
                                $datePlace = array_filter(array_map('activityText', [
                                    $activity['date'] ?? '', $activity['place'] ?? '',
                                ]), fn($value) => $value !== '');
                                $authorsRaw = $activity['authors'] ?? [];
                                $authors = is_array($authorsRaw)
                                    ? implode(', ', array_filter(array_map('activityText', $authorsRaw)))
                                    : activityText($authorsRaw);
                                $description = activityText($activity['description'] ?? '');
                                $links = [];
                                if ($url = activityExternalUrl($activity['url'] ?? null)) {
                                    $links[] = ['label' => activityText($activity['url_label'] ?? '') ?: 'WWW', 'url' => $url];
                                }
                                if ($pdf = activityPdfUrl($activity['pdf'] ?? null)) {
                                    $links[] = ['label' => 'PDF', 'url' => $pdf];
                                }
                                foreach ((array) ($activity['links'] ?? []) as $link) {
                                    if (is_array($link) && ($url = activityExternalUrl($link['url'] ?? null))) {
                                        $links[] = ['label' => activityText($link['label'] ?? '') ?: 'WWW', 'url' => $url];
                                    }
                                }
                                $primary = $links[0]['url'] ?? null;
                                ?>
                                <li class="publication-row">
                                    <article class="publication-link activity-entry<?= $primary ? ' activity-clickable' : '' ?>">
                                        <div class="publication-meta activity-meta">
                                            <h3 class="publication-title activity-title">
                                                <?php if ($primary): ?>
                                                    <a class="activity-primary-link" href="<?= activityEscape($primary) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= activityEscape($title . ' (' . tr('new_tab') . ')') ?>"><?= activityEscape($title) ?></a>
                                                <?php else: ?>
                                                    <?= activityEscape($title) ?>
                                                <?php endif; ?>
                                            </h3>
                                            <?php if ($type !== '' || $details): ?>
                                                <p class="activity-details"><?php if ($type !== ''): ?><span class="activity-type"><?= activityEscape($type) ?></span><?php endif; ?><?php if ($details): ?><?= $type !== '' ? ' · ' : '' ?><?= activityEscape(implode(' · ', $details)) ?><?php endif; ?></p>
                                            <?php endif; ?>
                                            <?php if ($authors !== ''): ?>
                                                <p class="activity-secondary"><?= activityEscape($authors) ?></p>
                                            <?php endif; ?>
                                            <?php if ($datePlace): ?>
                                                <p class="activity-secondary"><?= activityEscape(implode(' · ', $datePlace)) ?></p>
                                            <?php endif; ?>
                                            <?php if ($description !== ''): ?>
                                                <p class="activity-description"><?= activityEscape($description) ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($links): ?>
                                            <div class="activity-links">
                                                <?php foreach ($links as $link): ?>
                                                    <a class="publication-file activity-link" href="<?= activityEscape($link['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= activityEscape($link['label'] . ' — ' . $title . ' (' . tr('new_tab') . ')') ?>">
                                                        <?= activityEscape($link['label']) ?>
                                                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <p class="publications-note"><?= t('material_note') ?></p>
    </main>
</body>
</html>
