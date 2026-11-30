
(() => {
  'use strict';

  const assetVersion = document.currentScript?.dataset.version || '';
  const dataUrl = name => 'data/' + name + (assetVersion ? '?v=' + encodeURIComponent(assetVersion) : '');
  const STORAGE_KEY = 'decipher-web-v2';
  const LEGACY_STORAGE_KEY = 'decipher-web-v1';
  const view = document.getElementById('view');
  const nav = document.getElementById('app-nav');
  const notice = document.getElementById('notice');
  const state = {
    screen: 'menu', data: null, quiz: null,
    selectedIds: new Set(), pendingTimer: null, storageOk: true,
    catalogAlphabet: '', catalogQuery: '', catalogScroll: 0, catalogLetter: null, profileTrail: [], relations: null, relationsError: ''
  };

  const initialStore = () => ({ games: [], errors: {} });
  let store = initialStore();
  try {
    const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
    if (saved && Array.isArray(saved.games) && saved.errors && typeof saved.errors === 'object' && !Array.isArray(saved.errors)) {
      store = { games: saved.games, errors: saved.errors };
    } else {
      const legacy = JSON.parse(localStorage.getItem(LEGACY_STORAGE_KEY) || 'null');
      if (legacy && Array.isArray(legacy.games) && legacy.errors && typeof legacy.errors === 'object' && !Array.isArray(legacy.errors)) {
        const errors = {};
        for (const perProfile of Object.values(legacy.errors)) {
          if (!perProfile || typeof perProfile !== 'object' || Array.isArray(perProfile)) continue;
          for (const [id, count] of Object.entries(perProfile)) {
            const n = Number(count);
            if (Number.isFinite(n) && n > 0) errors[id] = (errors[id] || 0) + n;
          }
        }
        store = {
          games: legacy.games.filter(g => g && typeof g === 'object').map(({profileId, ...game}) => game),
          errors
        };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(store));
      }
    }
  } catch (err) {
    state.storageOk = false;
  }

  const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
  const byId = id => document.getElementById(id);
  const shuffle = array => {
    const copy = array.slice();
    for (let i = copy.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [copy[i], copy[j]] = [copy[j], copy[i]];
    }
    return copy;
  };
  const alphabetMap = () => new Map(state.data.alphabets.map(a => [a.id, a.name]));

  function persist() {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(store)); return true; }
    catch (e) { state.storageOk = false; showNotice('Brak możliwości zapisu danych. Sprawdź ustawienia pamięci przeglądarki.'); return false; }
  }
  function showNotice(msg) { notice.textContent = msg; notice.hidden = false; }
  function clearNotice() { notice.textContent = ''; notice.hidden = true; }
  function cancelPending() {
    if (state.pendingTimer !== null) { clearTimeout(state.pendingTimer); state.pendingTimer = null; }
  }
  function screen(name, html) {
    state.screen = name;
    clearNotice();
    view.innerHTML = html;
    nav.hidden = name === 'error';
    for (const [id, selected] of [['nav-menu', name === 'menu'], ['nav-stats', name === 'stats'], ['nav-catalog', name === 'catalog' || name === 'profile']]) {
      if (selected) byId(id).setAttribute('aria-current', 'page');
      else byId(id).removeAttribute('aria-current');
    }
  }
  function renderMenu() {
    cancelPending();
    screen('menu', `
      <h2>Wybierz tryb nauki</h2>
      <p class="decipher-lead">Rozpoznawaj pochodzenie znaków lub sprawdzaj nazwy poszczególnych liter.</p>
      <div class="mode-grid">
        <button type="button" class="mode-card" data-action="mode-script">
          <span class="mode-index">01 / SYSTEM PISMA</span>
          <strong>Rozpoznaj alfabet</strong>
          <span class="mode-description">Zobacz znak i wskaż, z którego alfabetu pochodzi. Każdy system pisma ma jednakową szansę wylosowania (bez IPA, które jest zapisem fonetycznym).</span>
        </button>
        <button type="button" class="mode-card" data-action="mode-letter">
          <span class="mode-index">02 / ZNAKI I LITERY</span>
          <strong>Rozpoznaj literę</strong>
          <span class="mode-description">Wybierz interesujące Cię alfabety, a następnie rozpoznawaj nazwy wyświetlanych znaków.</span>
        </button>
      </div>
      <p class="decipher-footnote">W każdym trybie zaczynasz z trzema życiami. Prawidłowa odpowiedź daje jeden punkt.</p>
    `);
  }
  function renderAlphabetSelection() {
    cancelPending();
    const selections = state.data.alphabets.map(a => `<label class="select-tile">
      <input type="checkbox" data-alpha="${a.id}" ${state.selectedIds.has(a.id)?'checked':''}>
      <span>${esc(a.name)}</span>
    </label>`).join('');
    screen('alphabets', `
      <h2>Wybierz alfabety</h2>
      <p class="decipher-lead">Możesz uczyć się jednego alfabetu lub połączyć kilka w jednej rozgrywce. Każdy wybrany alfabet ma jednakową szansę wylosowania.</p>
      <div class="alphabet-actions">
        <button class="decipher-btn tertiary" data-action="select-all" type="button">Zaznacz wszystkie</button>
        <button class="decipher-btn tertiary" data-action="select-none" type="button">Odznacz wszystkie</button>
        <span class="selected-count" id="selected-count"></span>
      </div>
      <div class="alphabet-grid">${selections}</div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn" data-action="start-letter">Rozpocznij quiz</button>
      <button type="button" class="decipher-btn secondary" data-action="back-menu">Wróć</button></div>
    `);
    updateSelectionCount();
  }
  function updateSelectionCount() {
    const counter = byId('selected-count');
    if (counter) counter.textContent = `Wybrano: ${state.selectedIds.size} z ${state.data.alphabets.length}`;
  }
  function startQuiz(mode, selectedIds = []) {
    cancelPending();
    const scripts = new Set(state.data.alphabets.filter(a => a.name !== 'IPA').map(a => a.id));
    const chosen = mode === 'Script' ? state.data.letters.filter(l => scripts.has(l.alphabetId)) : state.data.letters.filter(l => selectedIds.includes(l.alphabetId));
    if (!chosen.length) { showNotice('Wybierz przynajmniej jeden alfabet z przypisanymi znakami.'); return; }
    const byAlphabet = new Map();
    for (const letter of chosen) {
      if (!byAlphabet.has(letter.alphabetId)) byAlphabet.set(letter.alphabetId, []);
      byAlphabet.get(letter.alphabetId).push(letter);
    }
    state.quiz = {mode, selectedIds: selectedIds.slice(), letters:chosen, pools:[...byAlphabet.values()], score:0, lives:3, round:0, current:null, correct:'', answers:[], lock:false};
    nextQuestion();
  }
  function nextQuestion() {
    const q = state.quiz;
    if (!q || q.lives <= 0) return;
    const pool = q.pools[Math.floor(Math.random() * q.pools.length)];
    q.current = pool[Math.floor(Math.random() * pool.length)];
    q.round++;
    const map = alphabetMap();
    q.correct = q.mode === 'Script' ? map.get(q.current.alphabetId) : q.current.name;
    const allAnswers = q.mode === 'Script' ? [...new Set(q.letters.map(l=>map.get(l.alphabetId)))] : [...new Set(q.letters.map(l=>l.name))];
    const sameGlyph = new Set(q.letters.filter(l => l.glyph === q.current.glyph).map(l => q.mode === 'Script' ? map.get(l.alphabetId) : l.name));
    q.answers = shuffle([q.correct, ...shuffle(allAnswers.filter(x=>!sameGlyph.has(x))).slice(0,3)]);
    q.lock = false;
    renderQuestion();
  }
  function renderQuestion() {
    const q = state.quiz;
    if (!q) return;
    screen('quiz', `
      <div class="quiz-stats">
        <div>Punkty: <strong id="quiz-score">${q.score}</strong></div>
        <div>Życia: <span class="quiz-hearts" id="quiz-lives" aria-label="${q.lives} życia">${'♥'.repeat(q.lives)}${'♡'.repeat(3-q.lives)}</span></div>
      </div>
      <div class="quiz-prompt">
        <p class="quiz-instruction">${q.mode==='Script'?'Z którego alfabetu pochodzi ten znak?':'Jak nazywa się ten znak?'}</p>
        <div class="quiz-glyph" id="quiz-glyph">${esc(q.current.glyph)}</div>
      </div>
      <div class="choices-grid" role="group" aria-label="Możliwe odpowiedzi">
        ${q.answers.map((a,i)=>`<button class="choice" type="button" data-action="answer" data-answer="${i}">${esc(a)}</button>`).join('')}
      </div>
      <div class="quiz-feedback" id="quiz-feedback" role="status" aria-live="polite"></div>
      <p class="decipher-footnote">Każda poprawna odpowiedź: +1 punkt. Błąd: utrata jednego życia.</p>
    `);
  }
  function answerQuestion(index) {
    const q = state.quiz;
    if (!q || q.lock || index < 0 || index >= q.answers.length) return;
    q.lock = true;
    const answer = q.answers[index];
    const success = answer === q.correct;
    if (success) q.score++;
    else {
      q.lives--;
      const k = q.current.id;
      const errors = store.errors;
      errors[k] = (Number(errors[k]) || 0) + 1;
      persist();
    }
    byId('quiz-score').textContent = String(q.score);
    const lives = byId('quiz-lives');
    lives.textContent = '♥'.repeat(q.lives) + '♡'.repeat(3-q.lives);
    lives.setAttribute('aria-label', `${q.lives} życia`);
    document.querySelectorAll('.choice').forEach(btn => {
      btn.disabled = true;
      const option = q.answers[Number(btn.dataset.answer)];
      if (option === q.correct) btn.classList.add('correct');
      else if (option === answer && !success) btn.classList.add('wrong');
    });
    const feedback = byId('quiz-feedback');
    feedback.classList.add(success?'positive':'negative');
    feedback.textContent = success ? 'Dobra odpowiedź!' : `Poprawna odpowiedź: ${q.correct}`;
    state.pendingTimer = setTimeout(() => {
      state.pendingTimer = null;
      if (state.screen !== 'quiz' || state.quiz !== q) return;
      if (q.lives > 0) nextQuestion();
      else finishQuiz();
    },1000);
  }
  function finishQuiz() {
    const q = state.quiz;
    if (!q) return;
    const keyIds = q.mode === 'Script' ? [-1] : q.selectedIds;
    store.games.push({score:q.score, alphabetIds:keyIds, playedAt:new Date().toISOString()});
    persist();
    const map = alphabetMap();
    const nameFromIds = ids => ids.includes(-1) ? 'Script' : ids.map(id=>map.get(id)).filter(Boolean).sort((a,b)=>a.localeCompare(b)).join(' + ');
    const key = nameFromIds(keyIds);
    const best = Math.max(q.score, ...store.games.filter(g=>nameFromIds(g.alphabetIds||[])===key).map(g=>Number(g.score)||0));
    screen('score', `
      <h2>Koniec rozgrywki</h2>
      <p class="decipher-lead">Wszystkie trzy życia zostały wykorzystane. Oto Twój wynik.</p>
      <div class="score-display">
        <div class="score-tile"><small>Twój wynik</small><div class="score-number">${q.score}</div></div>
        <div class="score-tile"><small>Najlepszy wynik</small><div class="score-number">${best}</div></div>
      </div>
      <p class="decipher-footnote" style="text-align:center">${esc(key)}</p>
      <div class="decipher-toolbar" style="justify-content:center">
        <button type="button" class="decipher-btn" data-action="play-again">Zagraj ponownie</button>
        <button type="button" class="decipher-btn secondary" data-action="back-menu">Menu główne</button>
      </div>
    `);
  }
  function renderStats() {
    cancelPending();
    const map = alphabetMap();
    const bestByName = new Map();
    for (const g of store.games) {
      if (!Array.isArray(g.alphabetIds) || g.alphabetIds.length!==1 || g.alphabetIds[0]===-1) continue;
      const name = map.get(g.alphabetIds[0]);
      if (name) bestByName.set(name,Math.max(bestByName.get(name) ?? -Infinity, Number(g.score)||0));
    }
    const best = [...bestByName].sort((a,b)=>b[1]-a[1]).slice(0,13);
    const errors = store.errors;
    const lettersById = new Map(state.data.letters.map(l=>[l.id,l]));
    const weak = Object.entries(errors).map(([id,count])=>({letter:lettersById.get(Number(id)),count:Number(count)}))
      .filter(x=>x.letter && x.count>0).sort((a,b)=>b.count-a.count).slice(0,13);
    screen('stats', `
      <h2>Twoje statystyki</h2>
      <p class="decipher-lead">Najlepsze wyniki w pojedynczych alfabetach i znaki, przy których najczęściej pojawiały się błędy.</p>
      <div class="stats-grid">
        <section aria-label="Najlepsze wyniki">
          <h3>Najlepsze alfabety</h3>
          ${best.length?`<table class="stats-table"><thead><tr><th>Alfabet</th><th>Punkty</th></tr></thead><tbody>${best.map(([name,score])=>`<tr><td>${esc(name)}</td><td><strong>${score}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">Brak ukończonych quizów w pojedynczych alfabetach.</p>'}
        </section>
        <section aria-label="Najczęstsze błędy">
          <h3>Najtrudniejsze znaki</h3>
          ${weak.length?`<table class="stats-table"><thead><tr><th>Znak / nazwa</th><th>Błędy</th></tr></thead><tbody>${weak.map(({letter,count})=>`<tr><td><span class="stats-glyph">${esc(letter.glyph)}</span> <span style="color:var(--d-muted)">· ${esc(letter.name)}</span></td><td><strong>${count}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">Brak zapisanych błędnych odpowiedzi.</p>'}
        </section>
      </div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-menu">Wróć do menu</button></div>
    `);
  }
  function renderCatalog() {
    cancelPending();
    state.profileTrail = [];
    const options = state.data.alphabets.map(a => `<option value="${esc(a.id)}" ${String(a.id) === state.catalogAlphabet ? 'selected' : ''}>${esc(a.name)}</option>`).join('');
    screen('catalog', `
      <h2>Encyklopedia znaków</h2>
      <p class="decipher-lead">Przeglądaj znaki dostępne w Decipher. Kliknij znak, aby otworzyć jego profil.</p>
      <div class="catalog-controls">
        <label for="catalog-alphabet">System pisma
          <select id="catalog-alphabet">
            <option value="" ${state.catalogAlphabet === '' ? 'selected' : ''}>Wszystkie systemy pisma</option>
            ${options}
          </select>
        </label>
        <label for="catalog-search">Szukaj znaku, nazwy lub kodu
          <input type="search" id="catalog-search" placeholder="np. Sigma, Ω, G017" value="${esc(state.catalogQuery)}" autocomplete="off">
        </label>
      </div>
      <p class="catalog-count" id="catalog-count" role="status" aria-atomic="true"></p>
      <div id="catalog-results" aria-live="off"></div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-menu">Wróć do menu</button></div>
    `);
    updateCatalog();
  }
  function updateCatalog() {
    const normalize = value => String(value ?? '').normalize('NFC').toLowerCase();
    const query = normalize(state.catalogQuery.trim());
    const groups = new Map(state.data.alphabets
      .filter(a => !state.catalogAlphabet || String(a.id) === state.catalogAlphabet)
      .map(a => [a.id, {alphabet:a, letters:[]}]));
    let total = 0;
    for (const letter of state.data.letters) {
      const group = groups.get(letter.alphabetId);
      if (!group || (query && ![letter.name, letter.glyph, letter.catalogCode, letter.transliteration, ...glyphVariants(letter).flatMap(v => [...v].map(unicodeCode))].some(value => normalize(value).includes(query)))) continue;
      group.letters.push(letter);
      total++;
    }
    byId('catalog-count').textContent = `Wyświetlono: ${total} z ${state.data.letters.length} znaków`;
    byId('catalog-results').innerHTML = total ? [...groups.values()].filter(g => g.letters.length).map(({alphabet, letters}) => `
      <section class="catalog-section" aria-labelledby="catalog-heading-${esc(alphabet.id)}">
        <h3 id="catalog-heading-${esc(alphabet.id)}">${esc(alphabet.name)} <span>${letters.length}</span></h3>
        <ul class="catalog-grid">
          ${letters.map(letter => `<li><button type="button" class="catalog-card catalog-link" data-action="open-profile" data-letter="${esc(letter.id)}" aria-label="${esc(letter.name)} – profil znaku"><span class="catalog-glyph" dir="auto">${esc(letter.glyph)}</span><span class="catalog-name" dir="auto">${esc(letter.name)}</span>${letter.transliteration ? `<span class="catalog-reading" dir="auto">${esc(letter.transliteration)}</span>` : ''}${letter.catalogCode && letter.catalogCode !== letter.name ? `<span class="catalog-code">${esc(letter.catalogCode)}</span>` : ''}${letter.deciphered === false ? '<span class="catalog-code">Brak odczytania w katalogu</span>' : ''}</button></li>`).join('')}
        </ul>
      </section>`).join('') : '<p class="decipher-empty">Nie znaleziono znaków pasujących do wyszukiwania.</p>';
  }
  const glyphVariants = letter => letter.glyph.split(',').map(v => v.trim()).filter(Boolean);
  const unicodeCode = ch => `U+${ch.codePointAt(0).toString(16).toUpperCase().padStart(4,'0')}`;
  const profileLetter = id => state.data.letters.find(l => l.id === id);
  const profileFocus = () => {
    const heading = byId('profile-heading');
    if (heading) heading.focus({preventScroll:true});
    window.scrollTo(0, view.getBoundingClientRect().top + window.scrollY - 12);
  };
  function profileNode(letter, selected, extra = '') {
    const name = alphabetMap().get(letter.alphabetId) || '';
    return `<button type="button" class="profile-node${letter.id === selected ? ' current' : ''}" data-action="open-profile" data-letter="${esc(letter.id)}" ${letter.id === selected ? 'aria-current="true"' : ''}>
      <span class="catalog-glyph" dir="auto">${esc(letter.glyph)}</span><strong dir="auto">${esc(letter.name)}</strong><small>${esc(name)}</small>${extra}</button>`;
  }
  function relationError() {
    return state.relationsError ? `<p class="decipher-footnote" role="status">${esc(state.relationsError)}</p>` : '';
  }
  function genealogy(letter) {
    if (!state.relations) return '<p class="decipher-empty">Dane o powiązaniach są obecnie niedostępne.</p>' + relationError();
    const edges = state.relations.edges.filter(([a,b]) => profileLetter(a) && profileLetter(b));
    if (!edges.some(e => e.includes(letter.id))) return '<p class="decipher-empty">Brak udokumentowanych powiązań tego znaku w aktualnej bazie Decipher.</p>';
    let root = letter.id;
    const seen = new Set([root]);
    while (true) {
      const p = edges.find(e => e[1] === root);
      if (!p || seen.has(p[0])) break;
      root = p[0]; seen.add(root);
    }
    function branch(id, path = new Set()) {
      if (path.has(id)) return '';
      const next = new Set([...path,id]);
      const children = edges.filter(e => e[0] === id).map(e => branch(e[1],next)).filter(Boolean);
      return `<li>${profileNode(profileLetter(id),letter.id)}${children.length ? `<ul>${children.join('')}</ul>` : ''}</li>`;
    }
    return `<div class="profile-tree"><ul>${branch(root)}</ul></div>
      <p class="decipher-footnote">Uproszczone drzewo wybranych powiązań historycznych. Greckie znaki reprezentują także dawne warianty pisma; etapy pośrednie mogą być pominięte. Gałęzie hebrajska i syryjska prowadzą przez historyczne pismo aramejskie, a arabska również przez nabatejskie (nieobecne w katalogu). Rozgałęzienia arabskie uwzględniają również różnicowanie znaków za pomocą kropek. W wywodzi się z podwojonego V/U. <a href="https://kaese.name/Typography/Alphabet_evolution_comments.html" target="_blank" rel="noopener noreferrer">Tabela ewolucji alfabetu</a> · <a href="https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-7/" target="_blank" rel="noopener noreferrer">Unicode, rozdział 7</a> · <a href="https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-9/" target="_blank" rel="noopener noreferrer">Rozdział 9</a> · <a href="https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-10/" target="_blank" rel="noopener noreferrer">Rozdział 10</a>.</p>`;
  }
  function similarSigns(letter) {
    if (!state.relations) return '<p class="decipher-empty">Dane o podobieństwie są obecnie niedostępne.</p>' + relationError();
    if (letter.alphabetId === 24) return '<p class="decipher-empty">Kod Morse’a nie jest objęty porównaniem glifów.</p>';
    const matches = (state.relations.similar[String(letter.id)] || []).filter(m => profileLetter(m.id));
    return `${matches.length ? `<div class="profile-similar">${matches.map(m => profileNode(profileLetter(m.id),letter.id,`<small class="profile-pairs" dir="auto">${m.pairs.map(([a,b]) => `${esc(a)} ↔ ${esc(b)}`).join(' · ')}</small>`)).join('')}</div>` : '<p class="decipher-empty">Nie znaleziono podobnych znaków według zastosowanej metody.</p>'}
      <p class="decipher-footnote">Porównanie wariantów znaków według mechanizmu confusables (ICU 76, Unicode 16.0). Wynik zależy od kroju pisma i nie oznacza wspólnego pochodzenia. <a href="https://www.unicode.org/reports/tr39/#Confusable_Detection" target="_blank" rel="noopener noreferrer">Unicode UTS #39</a>.</p>`;
  }
  function renderProfile(id) {
    const letter = profileLetter(id);
    if (!letter) return;
    cancelPending();
    const alphabet = alphabetMap().get(letter.alphabetId) || '';
    const variants = glyphVariants(letter);
    screen('profile', `
      <div class="profile-nav"><button type="button" class="decipher-btn secondary" data-action="back-catalog">← Encyklopedia</button>${state.profileTrail.length ? '<button type="button" class="decipher-btn tertiary" data-action="back-profile">Poprzedni znak</button>' : ''}</div>
      <div class="profile-hero">
        <div class="profile-glyph catalog-glyph" dir="auto">${esc(letter.glyph)}</div>
        <div class="profile-info"><p class="profile-eyebrow">PROFIL ZNAKU</p><h2 id="profile-heading" tabindex="-1" dir="auto">${esc(letter.name)}</h2>
          <dl><dt>System pisma / zapisu</dt><dd>${esc(alphabet)}</dd><dt>Unicode</dt><dd class="profile-unicode">${variants.map(v => `<div><span class="catalog-glyph" dir="auto">${esc(v)}</span><code>${[...v].map(unicodeCode).join(' ')}</code></div>`).join('')}</dd>
          ${letter.catalogCode ? `<dt>Kod katalogowy</dt><dd>${esc(letter.catalogCode)}</dd>` : ''}${letter.transliteration ? `<dt>Transliteracja</dt><dd dir="auto">${esc(letter.transliteration)}</dd>` : ''}${letter.deciphered === false ? '<dt>Odczytanie</dt><dd>Brak odczytania w katalogu</dd>' : ''}</dl>
          ${letter.alphabetId === 24 ? '<p class="decipher-footnote">Kody Unicode dotyczą symboli składających się na zapis Morse’a, nie pojedynczej litery Morse’a.</p>' : ''}
        </div>
      </div>
      <section class="profile-section"><h3>Genealogia znaku</h3>${genealogy(letter)}</section>
      <section class="profile-section"><h3>Znaki podobne wizualnie</h3>${similarSigns(letter)}</section>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-catalog">Wróć do encyklopedii</button></div>
    `);
    state.currentProfile = id;
    profileFocus();
  }
  function openProfile(id) {
    if (!profileLetter(id)) return;
    if (state.screen === 'catalog') {
      state.catalogScroll = window.scrollY;
      state.catalogLetter = id;
      state.profileTrail = [];
    } else if (state.screen === 'profile') {
      if (state.currentProfile === id) return;
      state.profileTrail.push(state.currentProfile);
    }
    renderProfile(id);
  }
  function backToCatalog() {
    const scroll = state.catalogScroll, id = state.catalogLetter;
    renderCatalog();
    requestAnimationFrame(() => {
      const button = view.querySelector(`.catalog-link[data-letter="${id}"]`);
      if (button) button.focus({preventScroll:true});
      window.scrollTo(0,scroll);
    });
  }
  view.addEventListener('input', e => {
    if (e.target.id === 'catalog-search') {
      state.catalogQuery = e.target.value;
      updateCatalog();
    }
  });
  view.addEventListener('change', e => {
    if (e.target.id === 'catalog-alphabet') {
      state.catalogAlphabet = e.target.value;
      updateCatalog();
    } else if (e.target.matches('[data-alpha]')) {

      const id = Number(e.target.dataset.alpha);
      if (e.target.checked) state.selectedIds.add(id);
      else state.selectedIds.delete(id);
      updateSelectionCount();
    }
  });
  view.addEventListener('click', e => {
    const target = e.target.closest('[data-action]');
    if (!target) return;
    const action = target.dataset.action;
    if (action==='open-profile') openProfile(Number(target.dataset.letter));
    else if (action==='back-catalog') backToCatalog();
    else if (action==='back-profile') { if (state.profileTrail.length) renderProfile(state.profileTrail.pop()); }
    else if (action==='mode-script') startQuiz('Script');
    else if (action==='mode-letter') renderAlphabetSelection();
    else if (action==='select-all' || action==='select-none') {
      state.selectedIds = action==='select-all' ? new Set(state.data.alphabets.map(a=>a.id)) : new Set();
      view.querySelectorAll('[data-alpha]').forEach(el => { el.checked = state.selectedIds.has(Number(el.dataset.alpha)); });
      updateSelectionCount();
    }
    else if (action==='start-letter') {
      if (!state.selectedIds.size) { showNotice('Wybierz co najmniej jeden alfabet.'); return; }
      startQuiz('Letter',[...state.selectedIds]);
    }
    else if (action==='answer') answerQuestion(Number(target.dataset.answer));
    else if (action==='play-again') {
      if (state.quiz) startQuiz(state.quiz.mode, state.quiz.selectedIds);
    }
    else if (action==='back-menu') renderMenu();
  });
  byId('nav-menu').addEventListener('click',renderMenu);
  byId('nav-stats').addEventListener('click',renderStats);
  byId('nav-catalog').addEventListener('click',renderCatalog);

  Promise.all([
    fetch(dataUrl('alphabets.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('Alfabety: '+r.status);return r.json();}),
    fetch(dataUrl('letters.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('Znaki: '+r.status);return r.json();}),
    fetch(dataUrl('letter-relations.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('Relacje: '+r.status);return r.json();}).catch(error=>{state.relationsError = 'Nie udało się wczytać data/letter-relations.json: ' + error.message; console.warn(state.relationsError); return null;})
  ]).then(([alphabets,letters,relations])=>{
    if (!Array.isArray(alphabets)||!Array.isArray(letters)||!letters.length) throw new Error('Niepełny zestaw danych');
    state.data={alphabets,letters};
    state.relations=relations && Array.isArray(relations.edges) && relations.similar ? relations : null;
    if (!state.relations && !state.relationsError) state.relationsError = 'Nieprawidłowy format data/letter-relations.json.';
    renderMenu();
    if (!state.storageOk) showNotice('Tryb prywatny lub ustawienia przeglądarki mogą uniemożliwić zapis wyników.');
  }).catch(error=>{
    screen('error',`<h2>Nie udało się wczytać danych</h2><p class="decipher-lead">Sprawdź, czy katalog <code>data/</code> zawiera pliki <code>alphabets.json</code> i <code>letters.json</code> oraz czy otwierasz stronę przez serwer HTTP/PHP.</p><p class="decipher-empty">${esc(error.message)}</p>`);
  });
})();
