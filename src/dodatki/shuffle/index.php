<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="description" content="Analizator kwadratów słów: podział na dwa podciągi, kolorowanie LaTeX i eksport Markdown.">
  <link rel="stylesheet" href="/style.css">
  <title>Przetasowane kwadraty | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
    <link rel="stylesheet" href="shuffle.css">

</head>
<body>
  <?php
    $activePage = 'programy';
    require dirname(__DIR__, 2) . '/header.php';
  ?>

  <main class="shuffle-page site-page site-page--reading">
    <div class="page-heading">
      <div>
          <p class="eyebrow page-eyebrow">KOMBINATORYKA NA SŁOWACH</p>
          <h1>Przetasowane Kwadraty</h1>
          <p class="subtitle page-intro">Narzędzie ułatwiające poszukiwanie nowych przetasowanych kwadratów.</p>
      </div>
      </div>
      <div class="panel-heading">
        <label for="phrase" id="input-label" class="section-label">Wpisz zwrot</label>
        <button type="button" id="example" class="plain-button">Wstaw przykład</button>
      </div>
      <textarea id="phrase" spellcheck="false" aria-describedby="input-info"></textarea>
      <div class="controls">
        <label class="toggle-wrap" for="diacritics">
          <input type="checkbox" id="diacritics" checked>
          <span>
            <span class="toggle-label">Rozróżniaj diakryty</span>
          </span>
        </label>
        <div class="button-row">
          <button type="button" id="clear" class="button button-secondary ui-button">Wyczyść</button>
          <button type="button" id="download" class="button ui-button ui-button--primary" disabled>Pobierz MD</button>
        </div>
      </div>
    </section>

    <section class="result-panel" aria-labelledby="results-title">
      <div class="result-heading">
        <h2 id="results-title">Wynik</h2>
      </div>
        <div class="result-grid">  
        <div class="result-item">
            <span class="result-label">Podciąg 1 <span class="red">●</span></span>
            <p id="row1" class="result-value red">—</p>
          </div>
          <div class="result-item">
            <span class="result-label">Podciąg 2 <span class="blue">●</span></span>
            <p id="row2" class="result-value blue">—</p>
          </div>
        </div>
      <div class="result-heading">
        <span id="status" class="status" role="status" aria-live="polite">Wpisz tekst, aby rozpocząć.</span>
      </div>
      <div class="result-grid">
        <div class="result-item full">
          <span class="result-label">Kolorowanie</span>
          <p id="colored-word" class="result-value color-word">—</p>
        </div>
        <div class="result-item">
          <span class="result-label">Słowo</span>
          <p id="word" class="result-value">—</p>
        </div>
        <div class="result-item">
          <span class="result-label">Pierwiastek</span>
          <p id="root" class="result-value">—</p>
        </div>
        <div class="result-item">
          <span class="result-label">Zwrot</span>
          <p id="original" class="result-value original">—</p>
        </div>
        <div class="result-item">
          <span class="result-label">Długość</span>
          <p id="length" class="result-value">0</p>
        </div>
        <div class="result-item full">
          <span class="result-label">LaTeX</span>
          <pre id="latex" class="math-code">—</pre>
        </div>
      </div>
      <p class="footnote">Spacje i znaki interpunkcyjne nie wchodzą do słowa. Kolory oznaczają przydział liter do dwóch podciągów przez algorytm zachłanny z oryginalnego skryptu.</p>
    </section>
  </main>

  <script>
  (() => {
    'use strict';

    const phrase = document.getElementById('phrase');
    const diacritics = document.getElementById('diacritics');
    const download = document.getElementById('download');
    const status = document.getElementById('status');
    const output = {
      colored: document.getElementById('colored-word'),
      word: document.getElementById('word'),
      root: document.getElementById('root'),
      row1: document.getElementById('row1'),
      row2: document.getElementById('row2'),
      original: document.getElementById('original'),
      length: document.getElementById('length'),
      latex: document.getElementById('latex')
    };
    const STORAGE_KEY = 'kwadraty-v1';
    const lettersAndDigits = /[\p{L}\p{N}]/u;
    let lastResult = null;

    function simplifyDiacritics(value) {
      return value.replace(/Ł/g, 'L').replace(/ł/g, 'l')
        .normalize('NFD').replace(/\p{M}/gu, '').normalize('NFC');
    }

    function analyze(text, keepDiacritics) {
      let normalized = text.normalize('NFC').toLocaleUpperCase('pl-PL');
      if (!keepDiacritics) normalized = simplifyDiacritics(normalized);

      const row1 = [];
      const row2 = [];
      const assignments = [];
      const wordLetters = [];

      for (const letter of normalized) {
        if (!lettersAndDigits.test(letter)) continue;
        wordLetters.push(letter);
        const index = row2.length;
        if (row1.length > index && letter === row1[index]) {
          row2.push(letter);
          assignments.push({ letter, color: 'blue' });
        } else {
          row1.push(letter);
          assignments.push({ letter, color: 'red' });
        }
      }

      const word = wordLetters.join('');
      const first = row1.join('');
      const second = row2.join('');
      const isSquare = word.length > 0 && first === second;
      const groups = [];
      for (const part of assignments) {
        const previous = groups[groups.length - 1];
        if (previous && previous.color === part.color) previous.text += part.letter;
        else groups.push({ color: part.color, text: part.letter });
      }
      const latex = word.length === 0
        ? ''
        : '$\\text{' + groups.map(group => `\\color{${group.color}}${group.text}`).join('') + '}$';

      return {
        original: text,
        word,
        first,
        second,
        root: isSquare ? first : 'BRAK',
        isSquare,
        length: wordLetters.length,
        groups,
        latex
      };
    }

    function render() {
      const result = analyze(phrase.value, diacritics.checked);
      lastResult = result;
      const hasWord = result.length > 0;
      download.disabled = !hasWord;
      output.word.textContent = result.word || '—';
      output.root.textContent = hasWord ? result.root : '—';
      output.row1.textContent = result.first || '—';
      output.row2.textContent = result.second || '—';
      output.original.textContent = result.original || '—';
      phrase.classList.toggle('is-square', result.isSquare);
      output.length.textContent = String(result.length);
      output.latex.textContent = result.latex || '—';
      output.colored.replaceChildren();
      if (!hasWord) output.colored.textContent = '—';
      for (const group of result.groups) {
        const span = document.createElement('span');
        span.className = group.color;
        span.textContent = group.text;
        output.colored.appendChild(span);
      }
      status.classList.toggle('success', result.isSquare);
      status.textContent = !hasWord
        ? 'Wpisz tekst, aby rozpocząć.'
        : result.isSquare
          ? 'Podciągi są identyczne – znaleziono pierwiastek.'
          : 'Podciągi są różne – algorytm nie znalazł pierwiastka.';
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ text: phrase.value, diacritics: diacritics.checked }));
      } catch (_) {  }
    }

    function markdown(result) {
      return [
        `**SŁOWO:** ${result.word}`,
        `**PIERWIASTEK:** ${result.root}`,
        `**ZWROT:** ${result.original}`,
        `**LATEX:** ${result.latex}`,
        `**DŁUGOŚĆ:** ${result.length}`,
        ''
      ].join('\n');
    }

    function downloadMarkdown() {
      if (!lastResult || !lastResult.length) return;
      const contents = markdown(lastResult);
      const blob = new Blob([contents], { type: 'text/markdown;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const anchor = document.createElement('a');
      anchor.href = url;
      const safeName = simplifyDiacritics(lastResult.word)
        .replace(/[^A-Z0-9]/g, '').toLowerCase().slice(0, 40) || 'wynik';
      anchor.download = `kwadrat-${safeName}.md`;
      document.body.appendChild(anchor);
      anchor.click();
      anchor.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    phrase.addEventListener('input', render);
    diacritics.addEventListener('change', render);
    download.addEventListener('click', downloadMarkdown);
    document.getElementById('example').addEventListener('click', () => {
      phrase.value = 'Nina, mima mama.';
      render();
      phrase.focus();
    });
    document.getElementById('clear').addEventListener('click', () => {
      phrase.value = '';
      render();
      phrase.focus();
    });

    try {
      const stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
      if (stored && typeof stored.text === 'string') phrase.value = stored.text;
      if (stored && typeof stored.diacritics === 'boolean') diacritics.checked = stored.diacritics;
    } catch (_) {  }
    render();
  })();
  </script>
</body>
</html>
