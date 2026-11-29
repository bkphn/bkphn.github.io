<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="description" content="Atlas matematyki — interaktywna klasyfikacja MSC2020.">
  <title>Atlas matematyki — MSC2020 | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="./atlas.css">
  <script src="./vendor/mathjax/tex-svg-full.js" defer></script>
  <script src="./atlas.js" defer></script>
</head>
<body>
  <?php
    $activePage = 'programy';
    require dirname(__DIR__, 2) . '/header.php';
  ?>
  <main class="msc-page site-page site-page--atlas" id="mscApp">
    <div class="msc-heading page-heading">
      <div>
        <p class="msc-eyebrow page-eyebrow">MATHEMATICS SUBJECT CLASSIFICATION</p>
        <h1>Atlas matematyki</h1>
        <p class="msc-intro page-intro">Interaktywna mapa dziedzin, poddziałów i klas matematyki.</p>
      </div>
      <div class="msc-search-area" id="searchArea">
        <label for="mscSearch">Znajdź dziedzinę lub kod MSC</label>
        <div class="msc-search-control">
          <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true"><circle cx="10.7" cy="10.7" r="6.3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.4 15.4 4.7 4.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          <input id="mscSearch" type="search" placeholder="np. 05C10, graph theory…" autocomplete="off" spellcheck="false" aria-controls="mscSearchResults" aria-expanded="false" aria-autocomplete="list" aria-haspopup="listbox">
          <kbd>/</kbd>
        </div>
        <div id="mscSearchResults" class="msc-search-results" role="listbox" hidden></div>
      </div>
    </div>

    <section class="msc-explorer" aria-label="Przeglądarka klasyfikacji matematyki">
      <div class="msc-explorer-bar">
        <div class="msc-crumbs" id="mscBreadcrumbs" aria-label="Aktualna ścieżka"></div>
        <span class="msc-collection">MSC2020 <span id="mscTotal">· … pozycji</span></span>
      </div>
      <div class="msc-columns">
        <section class="msc-column" aria-labelledby="mscFieldsLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">01</span><h2 id="mscFieldsLabel">Dziedziny</h2></div>
            <span class="msc-count" id="mscFieldsCount">—</span>
          </div>
          <div class="msc-column-list" id="mscFields" role="list" aria-label="Dziedziny matematyki"></div>
        </section>
        <section class="msc-column" aria-labelledby="mscGroupsLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">02</span><h2 id="mscGroupsLabel">Poddziały</h2></div>
            <span class="msc-count" id="mscGroupsCount">—</span>
          </div>
          <div class="msc-column-list" id="mscGroups" role="list" aria-label="Poddziały wybranej dziedziny"></div>
        </section>
        <section class="msc-column" aria-labelledby="mscClassesLabel">
          <div class="msc-column-head">
            <div class="msc-column-title"><span class="msc-step">03</span><h2 id="mscClassesLabel">Klasy szczegółowe</h2></div>
            <span class="msc-count" id="mscClassesCount">—</span>
          </div>
          <div class="msc-column-list" id="mscClasses" role="list" aria-label="Szczegółowe klasy wybranego poddziału"></div>
        </section>
      </div>
      <section class="msc-detail" id="mscDetail" aria-live="polite" aria-label="Opis wybranej pozycji">
        <div class="msc-empty">Wybierz dziedzinę, aby rozpocząć przeglądanie klasyfikacji.</div>
      </section>
    </section>
    <p class="msc-source">Źródło danych: <a href="https://msc2020.org/" target="_blank" rel="noopener noreferrer">Mathematics Subject Classification 2020</a> (Mathematical Reviews / zbMATH), licencja <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-NC-SA 4.0</a>.</p>
  </main>
</body>
</html>
