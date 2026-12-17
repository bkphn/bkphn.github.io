<?php require_once dirname(__DIR__, 2) . '/lang/bootstrap.php'; site_set_route('/lab/shuffle/'); ?>
<!doctype html>
<html lang="<?= site_language() ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <meta name="description" content="<?= t('shuffle_meta') ?>">
  <link rel="stylesheet" href="/style.css">
  <title><?= t('shuffle_squares') ?> | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
    <link rel="stylesheet" href="/lab/shuffle/shuffle.css">

  <?php site_head(); ?>
</head>
<body>
  <?php
    $activePage = 'laboratorium';
    require dirname(__DIR__, 2) . '/header.php';
  ?>

  <main class="shuffle-page site-page site-page--reading">
    <div class="page-heading">
      <div>
          <p class="eyebrow page-eyebrow"><?= t('combinatorics') ?></p>
          <h1><?= t('shuffle_title') ?></h1>
          <p class="subtitle page-intro"><?= t('shuffle_intro') ?></p>
      </div>
      </div>
      <div class="panel-heading">
        <label for="phrase" id="input-label" class="section-label"><?= t('enter_phrase') ?></label>
        <button type="button" id="example" class="plain-button"><?= t('insert_example') ?></button>
      </div>
      <textarea id="phrase" spellcheck="false" aria-describedby="shuffle-note"></textarea>
      <div class="controls">
        <label class="toggle-wrap" for="diacritics">
          <input type="checkbox" id="diacritics" checked>
          <span>
            <span class="toggle-label"><?= t('diacritics') ?></span>
          </span>
        </label>
        <div class="button-row">
          <button type="button" id="clear" class="button button-secondary ui-button"><?= t('clear') ?></button>
          <button type="button" id="download" class="button ui-button ui-button--primary" disabled><?= t('download_md') ?></button>
        </div>
      </div>
    </section>

    <section class="result-panel" aria-labelledby="results-title">
      <div class="result-heading">
        <h2 id="results-title"><?= t('result') ?></h2>
      </div>
        <div class="result-grid">  
        <div class="result-item">
            <span class="result-label"><?= t('subsequence1') ?> <span class="red">●</span></span>
            <p id="row1" class="result-value red">—</p>
          </div>
          <div class="result-item">
            <span class="result-label"><?= t('subsequence2') ?> <span class="blue">●</span></span>
            <p id="row2" class="result-value blue">—</p>
          </div>
        </div>
      <div class="result-heading">
        <span id="status" class="status" role="status" aria-live="polite"><?= t('enter_text') ?></span>
      </div>
      <div class="result-grid">
        <div class="result-item full">
          <span class="result-label"><?= t('coloring') ?></span>
          <p id="colored-word" class="result-value color-word">—</p>
        </div>
        <div class="result-item">
          <span class="result-label"><?= t('word') ?></span>
          <p id="word" class="result-value">—</p>
        </div>
        <div class="result-item">
          <span class="result-label"><?= t('root') ?></span>
          <p id="root" class="result-value">—</p>
        </div>
        <div class="result-item">
          <span class="result-label"><?= t('phrase') ?></span>
          <p id="original" class="result-value original">—</p>
        </div>
        <div class="result-item">
          <span class="result-label"><?= t('length') ?></span>
          <p id="length" class="result-value">0</p>
        </div>
        <div class="result-item full">
          <span class="result-label">LaTeX</span>
          <pre id="latex" class="math-code">—</pre>
        </div>
      </div>
      <p class="footnote" id="shuffle-note"><?= t('shuffle_note') ?></p>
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
        root: isSquare ? first : '@@no_root@@',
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
        ? '@@enter_text@@'
        : result.isSquare
          ? '@@square_found@@'
          : '@@square_not_found@@';
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({ text: phrase.value, diacritics: diacritics.checked }));
      } catch (_) {  }
    }

    function markdown(result) {
      return [
        `**@@md_word@@** ${result.word}`,
        `**@@md_root@@** ${result.root}`,
        `**@@md_phrase@@** ${result.original}`,
        `**LATEX:** ${result.latex}`,
        `**@@md_length@@** ${result.length}`,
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
        .replace(/[^A-Z0-9]/g, '').toLowerCase().slice(0, 40) || '@@export_default@@';
      anchor.download = `@@export_prefix@@-${safeName}.md`;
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
