<?php $activePage = 'laboratorium'; ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>Laboratorium | Adam Drażyk</title>
  <link rel="icon" type="image/png" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <?php require dirname(__DIR__) . '/header.php'; ?>
  <main class="site-page site-page--wide">
    <div class="page-heading">
      <div>
        <p class="page-eyebrow">PROGRAMY</p>
        <h1>Laboratorium</h1>
        <p class="page-intro">Zbiór interaktywnych narzędzi z różnych dziedzin nauki.</p>
      </div>
    </div>
    <section class="games-grid" aria-label="Dostępne narzędzia">
      <a class="game-card" href="/dodatki/decipher/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">Aa</span></span>
        <span class="game-title">Decipher</span>
        <span class="game-description">Nauka alfabetów</span>
      </a>
      <a class="game-card" href="/dodatki/grafy/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">G</span></span>
        <span class="game-title">Grafy słów</span>
        <span class="game-description">Grafy reprezentowalne przez słowa</span>
      </a>
      <a class="game-card" href="/dodatki/shuffle/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">ш</span></span>
        <span class="game-title">Przetasowane kwadraty</span>
        <span class="game-description">Analiza słów i podciągów</span>
      </a>
      <a class="game-card" href="/dodatki/atlas/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">Σ</span></span>
        <span class="game-title">Atlas matematyki</span>
        <span class="game-description">Klasyfikacja MSC2020</span>
      </a>
      <a class="game-card" href="/dodatki/conway/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">∞</span></span>
        <span class="game-title">Gra w życie Conwaya</span>
        <span class="game-description">Symulacja automatu komórkowego</span>
      </a>
      <a class="game-card" href="/dodatki/turing/">
        <span class="game-cover"><span class="cover-monogram" aria-hidden="true">δ</span></span>
        <span class="game-title">Maszyna Turinga</span>
        <span class="game-description">Symulator obliczeń na taśmie</span>
      </a>
    </section>
  </main>
</body>
</html>
