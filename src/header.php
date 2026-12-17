<?php
require_once __DIR__ . '/lang/bootstrap.php';
$activePage = $activePage ?? '';
$languages = ['pl' => 'Polski', 'en' => 'English', 'szl' => 'Ślōnski'];
$navigation = [
    'home' => ['/', 'home'],
    'publikacje' => ['/publikacje/', 'publications'],
    'dzialalnosc' => ['/dzialalnosc/', 'activity'],
    'laboratorium' => ['/lab/', 'lab'],
];
?>
<header class="site-header">
  <a class="site-name" href="<?= site_url('/') ?>">ADAM DRAŻYK</a>
  <nav class="menu" aria-label="<?= t('menu_main') ?>">
    <?php foreach ($navigation as $page => [$route, $key]): ?>
      <a href="<?= site_url($route) ?>"<?= $activePage === $page ? ' aria-current="page"' : '' ?>><?= t($key) ?></a>
    <?php endforeach; ?>
  </nav>
  <details class="site-language" id="site-language">
    <summary aria-label="<?= t('language') ?>: <?= htmlspecialchars($languages[site_language()], ENT_QUOTES, 'UTF-8') ?>"><span><?= strtoupper(site_language()) ?></span><span class="site-language-arrow" aria-hidden="true"></span></summary>
    <ul class="site-language-options">
      <?php foreach ($languages as $lang => $label): ?>
        <li><a href="<?= site_url(site_route(), $lang) ?>" lang="<?= $lang ?>" hreflang="<?= $lang ?>" title="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"<?= site_language() === $lang ? ' aria-current="true"' : '' ?>><?= strtoupper($lang) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </details>
</header>
<script>
(() => {
  const selector = document.getElementById('site-language');
  selector.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    const url = new URL(link.href);
    url.search = location.search;
    url.hash = location.hash;
    link.href = url.href;
  }));
  document.addEventListener('click', event => {
    if (!selector.contains(event.target)) selector.open = false;
  });
  selector.addEventListener('keydown', event => {
    if (event.key === 'Escape' && selector.open) {
      selector.open = false;
      selector.querySelector('summary').focus();
    }
  });
})();
</script>
