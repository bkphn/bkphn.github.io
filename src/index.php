<?php require_once __DIR__ . '/lang/bootstrap.php'; site_set_route('/'); ?>
<?php
$activePage = 'home';
$home = require __DIR__ . '/home-data.php';
function homeEscape($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function homeText($value) { return is_scalar($value) ? trim((string) $value) : ''; }
function homeUrl($value) {
    $value = homeText($value);
    return filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($value, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true) ? $value : '';
}
function homeImage($value) {
    $value = homeText($value);
    if (!preg_match('~^/images/[a-zA-Z0-9_./-]+\.(?:png|jpe?g|webp|svg)$~i', $value)) return '';
    $root = realpath(__DIR__ . '/images');
    $file = realpath(__DIR__ . $value);
    return $root && $file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) ? $value : '';
}
function homeList($value) { return array_values(array_filter(array_map('homeText', (array) $value), fn($s) => $s !== '')); }
function homeIcon($name) {
    $icons = [
        'linkedin' => '<rect width="24" height="24" rx="4" fill="#2867b2"/><path fill="#fff" d="M5 9h3v10H5zm1.5-4.5a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4zM10 9h3v1.4c.6-1 1.6-1.6 3.1-1.6 2.7 0 3.9 1.6 3.9 4.5V19h-3v-5.2c0-1.4-.5-2.2-1.8-2.2-1.4 0-2.2 1-2.2 2.4v5h-3z"/>',
        'github' => '<path fill="#24292f" d="M12 .8a11.2 11.2 0 0 0-3.54 21.83c.56.1.76-.24.76-.54v-2.1c-3.12.68-3.78-1.33-3.78-1.33-.51-1.3-1.25-1.65-1.25-1.65-1.02-.7.08-.69.08-.69 1.12.08 1.72 1.15 1.72 1.15 1 1.71 2.62 1.22 3.26.94.1-.73.39-1.22.71-1.5-2.49-.28-5.1-1.25-5.1-5.54 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.08 1.15a10.7 10.7 0 0 1 5.6 0c2.14-1.45 3.08-1.15 3.08-1.15.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.3-2.62 5.25-5.12 5.53.4.35.76 1.03.76 2.08v3.11c0 .3.2.65.77.54A11.2 11.2 0 0 0 12 .8z"/>',
        'scholar' => '<circle cx="12" cy="15.5" r="7.8" fill="#a0c3ff"/><path fill="#4285f4" d="M0 10 12 0l12 10-12 8z"/><path fill="#356ac3" d="M12 0v18l12-8z"/>',
        'orcid' => '<circle cx="12" cy="12" r="12" fill="#a6ce39"/><path fill="#fff" d="M6.5 9h1.7v9H6.5zm.85-4a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2zM10 7h4.2a5.5 5.5 0 0 1 0 11H10zm1.7 1.6v7.8h2.3a3.9 3.9 0 0 0 0-7.8z"/>',
        'oeis' => '<circle cx="12" cy="12" r="12" fill="#245466"/><path d="M4 17 8 13l4 2 4-7 4 2" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><g fill="#fff"><circle cx="4" cy="17" r="1.4"/><circle cx="8" cy="13" r="1.4"/><circle cx="12" cy="15" r="1.4"/><circle cx="16" cy="8" r="1.4"/><circle cx="20" cy="10" r="1.4"/></g>',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($icons[$name] ?? '<circle cx="12" cy="12" r="11" fill="currentColor"/><path d="M8 16 16 8m-7 0h7v7" stroke="white" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>') . '</svg>';
}
$name = homeText($home['name'] ?? '') ?: tr('personal_site');
$photo = homeImage($home['photo'] ?? '');
$affiliation = homeText($home['affiliation'] ?? '');
$bio = homeList($home['bio'] ?? []);
$interests = homeList($home['interests'] ?? []);
$programming = homeList($home['programming'] ?? []);
$profiles = array_filter((array) ($home['profiles'] ?? []), fn($p) => is_array($p) && homeText($p['label'] ?? '') !== '' && homeUrl($p['url'] ?? '') !== '');
$details = array_filter((array) ($home['details'] ?? []), fn($p) => is_array($p) && homeText($p['label'] ?? '') !== '' && homeText($p['value'] ?? '') !== '');
$contact = (array) ($home['contact'] ?? []);
$email = homeText($contact['email'] ?? '');
$email = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
$office = homeText($contact['office'] ?? '');
$address = homeText($contact['address'] ?? '');
?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title><?= homeEscape($name) ?></title>
  <?php if ($bio): ?><meta name="description" content="<?= homeEscape($bio[0]) ?>"><?php endif; ?>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="/home.css">
  <?php site_head(); ?>
</head>
<body>
  <?php require __DIR__ . '/header.php'; ?>
  <main class="home-page site-page">
    <div class="home-overview surface-card">
      <aside class="home-identity" aria-label="<?= t('photo_profiles') ?>">
        <?php if ($photo): ?>
          <img class="home-photo" src="<?= homeEscape($photo) ?>" alt="<?= homeEscape($name) ?>">
        <?php else: ?>
          <div class="home-photo home-photo-placeholder" aria-hidden="true"><svg viewBox="0 0 80 80" fill="none"><circle cx="40" cy="27" r="14"/><path d="M13 68c0-15 12-24 27-24s27 9 27 24"/></svg></div>
        <?php endif; ?>
        <?php if ($profiles): ?>
          <nav class="home-profiles" aria-label="<?= t('external_profiles') ?>">
            <?php foreach ($profiles as $profile): $icon = homeText($profile['icon'] ?? ''); $image = homeImage($icon); ?>
              <a class="home-profile" href="<?= homeEscape(homeUrl($profile['url'])) ?>" target="_blank" rel="noopener noreferrer" title="<?= homeEscape($profile['label']) ?>" aria-label="<?= homeEscape($profile['label']) ?> (<?= t('new_tab') ?>)">
                <?php if ($image): ?><img src="<?= homeEscape($image) ?>" alt=""><?php else: ?><?= homeIcon($icon) ?><?php endif; ?>
              </a>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
      </aside>
      <div class="home-introduction">
        <h1 class="page-title"><?= homeEscape($name) ?></h1>
        <?php if ($affiliation): ?><p class="home-affiliation"><?= homeEscape($affiliation) ?></p><?php endif; ?>
        <?php if ($bio): ?><section class="home-bio" aria-labelledby="about-title"><h2 id="about-title"><?= t('about') ?></h2><?php foreach ($bio as $paragraph): ?><p><?= homeEscape($paragraph) ?></p><?php endforeach; ?></section><?php endif; ?>
        <?php if ($interests): ?><section class="home-interests" aria-labelledby="interests-title"><h2 id="interests-title"><?= t('interests') ?></h2><ul class="home-interest-list"><?php foreach ($interests as $interest): ?><li><?= homeEscape($interest) ?></li><?php endforeach; ?></ul></section><?php endif; ?>
      </div>
    </div>
    <?php if ($details || $programming || $email || $office || $address): ?>
      <div class="home-information surface-card">
        <?php if ($details): ?>
          <section class="home-section" aria-labelledby="details-title"><h2 id="details-title"><?= t('details') ?></h2><dl class="home-details">
            <?php foreach ($details as $detail): $url = homeUrl($detail['url'] ?? ''); ?>
              <div><dt><?= homeEscape($detail['label']) ?></dt><dd><?php if ($url): ?><a href="<?= homeEscape($url) ?>" target="_blank" rel="noopener noreferrer"><?= homeEscape($detail['value']) ?></a><?php else: ?><?= homeEscape($detail['value']) ?><?php endif; ?></dd></div>
            <?php endforeach; ?>
          </dl></section>
        <?php endif; ?>
        <?php if ($programming): ?><section class="home-section" aria-labelledby="programming-title"><h2 id="programming-title"><?= t('programming') ?></h2><ul class="home-programming-list"><?php foreach ($programming as $language): ?><li><?= homeEscape($language) ?></li><?php endforeach; ?></ul></section><?php endif; ?>
        <?php if ($email || $office || $address): ?><section class="home-section" aria-labelledby="contact-title"><h2 id="contact-title"><?= t('contact') ?></h2><dl class="home-details">
          <?php if ($email): ?><div><dt>E-mail</dt><dd><a href="mailto:<?= homeEscape($email) ?>"><?= homeEscape($email) ?></a></dd></div><?php endif; ?>
          <?php if ($office): ?><div><dt><?= t('office') ?></dt><dd><?= homeEscape($office) ?></dd></div><?php endif; ?>
          <?php if ($address): ?><div><dt><?= t('address') ?></dt><dd class="home-address"><?= homeEscape($address) ?></dd></div><?php endif; ?>
        </dl></section><?php endif; ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
