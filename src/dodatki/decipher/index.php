<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>Decipher — Nauka alfabetów | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="decipher.css">
  <script src="app.js" defer></script>
</head>
<body>
<?php
  $activePage = 'programy';
  require dirname(__DIR__, 2) . '/header.php';
?>
<main class="decipher-page site-page" id="decipher-app">
  <div class="decipher-heading page-heading">
    <div>
      <p class="decipher-eyebrow page-eyebrow">NAUKA ALFABETÓW</p>
      <h1>Decipher</h1>
      <p class="decipher-description page-intro">Rozpoznawaj znaki różnych systemów pisma.</p>
    </div>
  </div>
  <nav class="decipher-subnav" id="app-nav" aria-label="Nawigacja aplikacji" hidden>
    <button type="button" class="subnav-button" id="nav-menu">Menu gry</button>
    <button type="button" class="subnav-button" id="nav-stats">Statystyki</button>
    <button type="button" class="subnav-button" id="nav-catalog">Encyklopedia</button>
  </nav>
  <div id="view" class="decipher-surface surface-card" aria-live="polite">
    <p class="loading-message">Wczytywanie alfabetów…</p>
  </div>
  <div class="decipher-notice" id="notice" role="status" aria-live="polite" hidden></div>
</main>
</body>
</html>
