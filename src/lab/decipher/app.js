
(() => {
  'use strict';

  const assetVersion = document.currentScript?.dataset.version || '';
  const dataUrl = name => '/lab/decipher/data/' + name + (assetVersion ? '?v=' + encodeURIComponent(assetVersion) : '');
  const siteLanguage = ['pl', 'en', 'szl'].includes(document.documentElement.lang)
    ? document.documentElement.lang : 'pl';
  const sortLocale = siteLanguage === 'szl' ? 'pl' : siteLanguage;
  const nameCollator = new Intl.Collator(sortLocale);
  // Canonical data stays in English. Use a localized view model for every screen,
  // falling back to Polish for Silesian letter names and then to the original.
  function localizeNames(records, names = {}) {
    return records.map(record => {
      const translations = names[record.id] || {};
      const name = translations[siteLanguage]
        || (siteLanguage === 'szl' ? translations.pl : undefined)
        || record.name;
      return {...record, name, originalName: record.name,
        nameAliases: [...new Set([record.name, ...Object.values(translations)])]};
    });
  }
  const CATALOG_BATCH_SIZE = 120;
  const CATALOG_HIDDEN_CODE_ALPHABETS = new Set([52, 55, 58, 59, 60, 61]);
  const PROFILE_TYPEFACE_LABELS = Object.freeze({
    'western-italic': '@@typeface_italic@@',
    'western-sans': 'Sans-serif',
    'greek-alternate': '@@typeface_greek_alternate@@',
    'armenian-serif': 'Serif',
    'armenian-sans': 'Sans-serif',
    'hebrew-serif': 'Serif',
    'hebrew-sans': 'Sans-serif',
    'hebrew-hand': '@@typeface_handwritten@@',
    'hebrew-rashi': 'Rashi',
    'arabic-naskh': 'Naskh',
    'arabic-kufi': 'Kufi',
    'georgian-serif': 'Serif',
    'georgian-sans': 'Sans-serif',
    'devanagari-serif': 'Serif',
    'devanagari-sans': 'Sans-serif',
    'myanmar-serif': 'Serif',
    'myanmar-sans': 'Sans-serif',
    'ethiopic-serif': 'Serif',
    'ethiopic-sans': 'Sans-serif',
    'khmer-serif': 'Serif',
    'khmer-sans': 'Sans-serif',
    'thai-looped': '@@typeface_looped@@',
    'thai-loopless': '@@typeface_loopless@@',
    'japanese-serif': 'Serif',
    'japanese-sans': 'Sans-serif',
    'korean-serif': 'Serif',
    'korean-sans': 'Sans-serif',
    'latin-fraktur': '@@typeface_fraktur@@',
    'latin-uncial': '@@typeface_uncial@@',
    'cyrillic-bulgarian': '@@typeface_bulgarian@@',
    'cyrillic-serbian-italic': '@@typeface_serbian_italic@@',
    'ocs-ustav': 'Ustav / Poluustav',
    'ocs-synodal': '@@typeface_synodal@@',
    'glagolitic-round': '@@typeface_round@@',
    'glagolitic-angular': '@@typeface_angular@@',
    'arabic-ruqah': 'Ruqʿah',
    'arabic-nastaliq': 'Nastaʿlīq',
    'syriac-estrangelo': 'Estrangelo',
    'syriac-serto': 'Serto',
    'syriac-madnhaya': 'Madnhaya',
    'khmer-moul': 'Moul',
    'japanese-hand': '@@typeface_handwritten@@',
    'korean-brush': '@@typeface_brush@@',
    'devanagari-hand': '@@typeface_handwritten@@',
    'ipa-serif': 'Serif',
    'ipa-sans': 'Sans-serif',
    'sitelen-hand': '@@typeface_handwritten@@',
  });
  const GREEK_ALTERNATE_LABELS = Object.freeze({
    159: '@@greek_variant_beta@@',
    162: '@@greek_variant_epsilon@@',
    165: '@@greek_variant_theta@@',
    167: '@@greek_variant_kappa@@',
    173: '@@greek_variant_pi@@',
    174: '@@greek_variant_rho@@',
    177: '@@greek_variant_upsilon@@',
    178: '@@greek_variant_phi@@',
  });
  const PROFILE_FORM_LABELS = Object.freeze({
    'numeric': '@@form_numeric@@',
    'isolated': '@@form_isolated@@',
    'initial': '@@form_initial@@',
    'medial': '@@form_medial@@',
    'final': '@@form_final@@',
    'nonfinal': '@@form_nonfinal@@',
  });
  const ALPHABET_CATEGORIES = [
    ['european', '@@alphabet_category_european@@'],
    ['caucasian', '@@alphabet_category_caucasian@@'],
    ['middle_eastern', '@@alphabet_category_middle_eastern@@'],
    ['asian', '@@alphabet_category_asian@@'],
    ['african', '@@alphabet_category_african@@'],
    ['american', '@@alphabet_category_american@@'],
    ['oceanian', '@@alphabet_category_oceanian@@'],
    ['historical', '@@alphabet_category_historical@@'],
    ['constructed', '@@alphabet_category_constructed@@'],
    ['fictional', '@@alphabet_category_fictional@@'],
    ['specialized', '@@alphabet_category_specialized@@'],
    ['other', '@@alphabet_category_other@@'],
  ];
  const STORAGE_KEY = 'decipher-web-v2';
  const LEGACY_STORAGE_KEY = 'decipher-web-v1';
  const CATALOG_STORAGE_KEY = 'decipher-catalog-alphabet';
  const view = document.getElementById('view');
  const nav = document.getElementById('app-nav');
  const notice = document.getElementById('notice');
  const state = {
    screen: 'menu', data: null, quiz: null,
    selectedIds: new Set(), selectedCategories: new Set(), pendingTimer: null, storageOk: true,
    catalogAlphabet: '1', catalogTypeface: null, catalogForm: null, catalogQuery: '', catalogLoaded: 0, catalogScroll: 0, catalogLetter: null, profileTrail: [], relations: null, relationsError: ''
  };

  function loadCatalogAlphabet() {
    try {
      return localStorage.getItem(CATALOG_STORAGE_KEY) ?? '1';
    } catch {
      return '1';
    }
  }
  
  function saveCatalogAlphabet(id) {
    state.catalogAlphabet = String(id);
    try {
      localStorage.setItem(
        CATALOG_STORAGE_KEY,
        state.catalogAlphabet
      );
    } catch {
    }
  }
  
  state.catalogAlphabet = loadCatalogAlphabet();
  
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
  const alphabetMap = () => state.data.alphabetNames;
  const quizAlphabets = () => state.data.alphabets.filter(a => state.data.quizAlphabetIds.has(a.id));

  const scriptAlphabets = () => quizAlphabets().filter(a => a.id !== 29);
  const categoryId = alphabet => ALPHABET_CATEGORIES.some(([id]) => id === alphabet.category) ? alphabet.category : 'other';
  function groupAlphabets(alphabets) {
    const groups = new Map(ALPHABET_CATEGORIES.map(([id]) => [id, []]));
    for (const alphabet of alphabets) groups.get(categoryId(alphabet)).push(alphabet);
    return ALPHABET_CATEGORIES.map(([id, title]) => ({
      id, title, alphabets: groups.get(id).sort((a,b) => nameCollator.compare(a.name, b.name))
    })).filter(group => group.alphabets.length);
  }
  const selectedScriptIds = () => scriptAlphabets().filter(a => state.selectedCategories.has(categoryId(a))).map(a => a.id);

  function persist() {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(store)); return true; }
    catch (e) { state.storageOk = false; showNotice('@@storage_error@@'); return false; }
  }
  function showNotice(msg) { notice.textContent = msg; notice.hidden = false; }
  function clearNotice() { notice.textContent = ''; notice.hidden = true; }
  function cancelPending() {
    if (state.pendingTimer !== null) { clearTimeout(state.pendingTimer); state.pendingTimer = null; }
  }
  let catalogObserver = null;
  let catalogGroups = [];
  let catalogTotal = 0;
  let catalogGroupIndex = 0;
  let catalogGroupOffset = 0;
  function stopCatalogObserver() {
    if (catalogObserver) catalogObserver.disconnect();
    catalogObserver = null;
  }
  function clearCatalogPreview() {
    state.catalogTypeface = null;
    state.catalogForm = null;
  }
  function catalogPreviewActive() {
    return state.catalogTypeface !== null || state.catalogForm !== null;
  }
  function screen(name, html) {
    stopCatalogObserver();
    state.screen = name;
    if (name !== 'catalog') clearCatalogPreview();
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
      <h2>@@learning_mode@@</h2>
      <p class="decipher-lead">@@learning_mode_intro@@</p>
      <div class="mode-grid">
        <button type="button" class="mode-card" data-action="mode-script">
          <span class="mode-index">01 / @@writing_system_upper@@</span>
          <strong>@@recognize_alphabet@@</strong>
          <span class="mode-description">@@recognize_alphabet_info@@</span>
        </button>
        <button type="button" class="mode-card" data-action="mode-letter">
          <span class="mode-index">02 / @@letters_upper@@</span>
          <strong>@@recognize_letter@@</strong>
          <span class="mode-description">@@recognize_letter_info@@</span>
        </button>
      </div>
      <p class="decipher-footnote">@@three_lives@@</p>
    `);
  }
  function renderAlphabetSelection() {
    cancelPending();
    const selections = groupAlphabets(quizAlphabets()).map(({id, title, alphabets}) => {
      const tiles = alphabets
        .map(a => `<label class="select-tile">
          <input type="checkbox" data-alpha="${esc(a.id)}" ${state.selectedIds.has(a.id) ? 'checked' : ''}>
          <span>${esc(a.name)}</span>
        </label>`).join('');
      return `<section class="alphabet-section" aria-labelledby="alphabet-heading-${id}">
        <h3 id="alphabet-heading-${id}">${esc(title)}</h3>
        <div class="alphabet-grid">${tiles}</div>
      </section>`;
    }).join('');
    screen('alphabets', `
      <h2>@@choose_alphabets@@</h2>
      <p class="decipher-lead">@@choose_alphabets_info@@</p>
      <div class="alphabet-actions">
        <button class="decipher-btn tertiary" data-action="select-all" type="button">@@select_all@@</button>
        <button class="decipher-btn tertiary" data-action="select-none" type="button">@@select_none@@</button>
        <span class="selected-count" id="selected-count"></span>
      </div>
      <div class="alphabet-sections">${selections}</div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn" data-action="start-letter">@@start_quiz@@</button>
      <button type="button" class="decipher-btn secondary" data-action="back-menu">@@back@@</button></div>
    `);
    updateSelectionCount();
  }
  function updateSelectionCount() {
    const counter = byId('selected-count');
    if (counter) counter.textContent = `@@selected@@ ${state.selectedIds.size} @@of@@ ${quizAlphabets().length}`;
  }
  function renderScriptCategorySelection() {
    cancelPending();
    const groups = groupAlphabets(scriptAlphabets());
    screen('categories', `
      <h2>@@choose_script_categories@@</h2>
      <p class="decipher-lead">@@script_category_minimum@@</p>
      <div class="alphabet-actions">
        <button class="decipher-btn tertiary" data-action="select-all-categories" type="button">@@select_all@@</button>
        <button class="decipher-btn tertiary" data-action="select-none-categories" type="button">@@select_none@@</button>
        <span class="selected-count" id="selected-count"></span>
      </div>
      <div class="alphabet-grid">
        ${groups.map(({id,title,alphabets}) => `<label class="select-tile">
          <input type="checkbox" data-category="${esc(id)}" ${state.selectedCategories.has(id) ? 'checked' : ''}>
          <span>${esc(title)} <small class="category-size">(${alphabets.length})</small></span>
        </label>`).join('')}
      </div>
      <div class="decipher-toolbar">
        <button type="button" class="decipher-btn" id="start-script" data-action="start-script">@@start_quiz@@</button>
        <button type="button" class="decipher-btn secondary" data-action="back-menu">@@back@@</button>
      </div>
    `);
    updateCategorySelectionCount();
  }
  function updateCategorySelectionCount() {
    const groups = groupAlphabets(scriptAlphabets());
    const count = groups.filter(group => state.selectedCategories.has(group.id)).length;
    byId('selected-count').textContent = `@@selected@@ ${count} @@of@@ ${groups.length}`;
    byId('start-script').disabled = selectedScriptIds().length < 2;
  }
  function startQuiz(mode, selectedIds = []) {
    cancelPending();
    const selected = new Set(selectedIds);
    const scripts = new Set(scriptAlphabets().map(a => a.id));
    const chosen = state.data.letters.filter(l => l.quizEligible !== false && selected.has(l.alphabetId) && (mode !== 'Script' || scripts.has(l.alphabetId)));
    if (!chosen.length) { showNotice('@@choose_at_least_one@@'); return; }
    const ids = [...new Set(chosen.map(l => l.alphabetId))];
    if (mode === 'Script' && ids.length < 2) { showNotice('@@script_category_minimum@@'); return; }
    const owners = new Map();
    if (mode === 'Script') {
      for (const letter of chosen) {
        for (const glyph of glyphVariants(letter)) {
          const key = glyphKey(letter, glyph);
          if (!owners.has(key)) owners.set(key, new Set());
          owners.get(key).add(letter.alphabetId);
        }
      }
    }
    const byAlphabet = new Map();
    for (const letter of chosen) {
      if (mode === 'Script') {
        const indistinguishable = new Set();
        for (const glyph of glyphVariants(letter)) {
          for (const id of owners.get(glyphKey(letter, glyph))) indistinguishable.add(id);
        }
        if (indistinguishable.size >= ids.length) continue;
      }
      if (!byAlphabet.has(letter.alphabetId)) byAlphabet.set(letter.alphabetId, []);
      byAlphabet.get(letter.alphabetId).push(letter);
    }
    if (!byAlphabet.size) { showNotice('@@no_characters@@'); return; }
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
    const shown = new Set(glyphVariants(q.current).map(v => glyphKey(q.current, v)));
    const sameGlyph = new Set(q.letters.filter(l => glyphVariants(l).some(v => shown.has(glyphKey(l, v)))).map(l => q.mode === 'Script' ? map.get(l.alphabetId) : l.name));
    q.answers = shuffle([q.correct, ...shuffle(allAnswers.filter(x=>!sameGlyph.has(x))).slice(0,3)]);
    q.lock = false;
    renderQuestion();
  }
  function renderQuestion() {
    const q = state.quiz;
    if (!q) return;
    screen('quiz', `
      <div class="quiz-stats">
        <div>@@points_label@@ <strong id="quiz-score">${q.score}</strong></div>
        <div>@@lives_label@@ <span class="quiz-hearts" id="quiz-lives" aria-label="${q.lives} @@lives@@">${'♥'.repeat(q.lives)}${'♡'.repeat(3-q.lives)}</span></div>
      </div>
      <div class="quiz-prompt">
        <p class="quiz-instruction">${q.mode==='Script'?'@@script_question@@':'@@letter_question@@'}</p>
        <div class="quiz-glyph" id="quiz-glyph" data-alphabet-id="${esc(q.current.alphabetId)}">${esc(q.current.glyph)}</div>
      </div>
      <div class="choices-grid" role="group" aria-label="@@answers@@">
        ${q.answers.map((a,i)=>`<button class="choice" type="button" data-action="answer" data-answer="${i}">${esc(a)}</button>`).join('')}
      </div>
      <div class="quiz-feedback" id="quiz-feedback" role="status" aria-live="polite"></div>
      <p class="decipher-footnote">@@quiz_note@@</p>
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
    lives.setAttribute('aria-label', `${q.lives} @@lives@@`);
    document.querySelectorAll('.choice').forEach(btn => {
      btn.disabled = true;
      const option = q.answers[Number(btn.dataset.answer)];
      if (option === q.correct) btn.classList.add('correct');
      else if (option === answer && !success) btn.classList.add('wrong');
    });
    const feedback = byId('quiz-feedback');
    feedback.classList.add(success?'positive':'negative');
    feedback.textContent = success ? '@@correct@@' : `@@correct_answer@@ ${q.correct}`;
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
    const game = {score:q.score, alphabetIds:keyIds, playedAt:new Date().toISOString()};
    const map = alphabetMap();
    const nameFromIds = ids => ids.map(id=>map.get(id)).filter(Boolean).sort((a,b)=>nameCollator.compare(a, b)).join(' + ');
    let key, matches;
    if (q.mode === 'Script') {
      const groups = groupAlphabets(scriptAlphabets());
      const chosen = new Set(q.selectedIds);
      const selectedGroups = groups.filter(group => group.alphabets.some(a => chosen.has(a.id)));
      game.scriptCategories = selectedGroups.map(group => group.id).sort();
      const all = selectedGroups.length === groups.length;
      key = all ? '@@all_scripts@@' : selectedGroups.map(group => group.title).join(' + ');
      matches = g => g.alphabetIds?.includes(-1) && (Array.isArray(g.scriptCategories)
        ? JSON.stringify([...g.scriptCategories].sort()) === JSON.stringify(game.scriptCategories)
        : all);
    } else {
      key = nameFromIds(keyIds);
      const idKey = ids => JSON.stringify([...new Set(ids)].sort((a,b) => a-b));
      matches = g => Array.isArray(g.alphabetIds) && !g.alphabetIds.includes(-1)
        && idKey(g.alphabetIds) === idKey(keyIds);
    }
    store.games.push(game);
    persist();
    const best = Math.max(q.score, ...store.games.filter(matches).map(g=>Number(g.score)||0));
    screen('score', `
      <h2>@@game_over@@</h2>
      <p class="decipher-lead">@@game_over_info@@</p>
      <div class="score-display">
        <div class="score-tile"><small>@@your_score@@</small><div class="score-number">${q.score}</div></div>
        <div class="score-tile"><small>@@best_score@@</small><div class="score-number">${best}</div></div>
      </div>
      <p class="decipher-footnote" style="text-align:center">${esc(key)}</p>
      <div class="decipher-toolbar" style="justify-content:center">
        <button type="button" class="decipher-btn" data-action="play-again">@@play_again@@</button>
        <button type="button" class="decipher-btn secondary" data-action="back-menu">@@menu_main@@</button>
      </div>
    `);
  }
  function renderStats() {
    cancelPending();
    const map = alphabetMap();
    const bestById = new Map();
    for (const g of store.games) {
      if (!Array.isArray(g.alphabetIds) || g.alphabetIds.length!==1 || g.alphabetIds[0]===-1) continue;
      const id = g.alphabetIds[0];
      if (map.has(id)) bestById.set(id,Math.max(bestById.get(id) ?? -Infinity, Number(g.score)||0));
    }
    const best = [...bestById].sort((a,b)=>b[1]-a[1]).slice(0,13);
    const errors = store.errors;
    const lettersById = new Map(state.data.letters.map(l=>[l.id,l]));
    const weak = Object.entries(errors).map(([id,count])=>({letter:lettersById.get(Number(id)),count:Number(count)}))
      .filter(x=>x.letter && x.count>0).sort((a,b)=>b.count-a.count).slice(0,13);
    screen('stats', `
      <h2>@@your_stats@@</h2>
      <p class="decipher-lead">@@stats_info@@</p>
      <div class="stats-grid">
        <section aria-label="@@best_scores@@">
          <h3>@@best_alphabets@@</h3>
          ${best.length?`<table class="stats-table"><thead><tr><th>@@alphabet@@</th><th>@@points@@</th></tr></thead><tbody>${best.map(([id,score])=>`<tr><td>${esc(map.get(id))}</td><td><strong>${score}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">@@no_quizzes@@</p>'}
        </section>
        <section aria-label="@@most_errors@@">
          <h3>@@hardest_characters@@</h3>
          ${weak.length?`<table class="stats-table"><thead><tr><th>@@character_name@@</th><th>@@errors@@</th></tr></thead><tbody>${weak.map(({letter,count})=>`<tr><td><span class="stats-glyph" data-alphabet-id="${esc(letter.alphabetId)}">${esc(letter.glyph)}</span> <span style="color:var(--d-muted)">· ${esc(letter.name)}</span></td><td><strong>${count}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">@@no_errors@@</p>'}
        </section>
      </div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-menu">@@back_menu@@</button></div>
    `);
  }
  function catalogAlphabetLabel(alphabet) {
    const name = alphabet?.name || '@@all_scripts@@';
    const previewLabel = state.catalogForm ? PROFILE_FORM_LABELS[state.catalogForm] : PROFILE_TYPEFACE_LABELS[state.catalogTypeface];
    return previewLabel ? `${name} – ${previewLabel}` : name;
  }
  function renderCatalog(restore = false) {
    cancelPending();

    if (
      state.catalogAlphabet !== '' &&
      !state.data.alphabets.some(
        a => String(a.id) === state.catalogAlphabet
      )
    ) {
      saveCatalogAlphabet('1');
      clearCatalogPreview();
    }
    state.profileTrail = [];
    const current = state.data.alphabets.find(a => String(a.id) === state.catalogAlphabet);
    const groups = groupAlphabets(state.data.alphabets);
    const groupButtons = groups.map(({id,title}) => `
      <button type="button" class="catalog-picker-item catalog-picker-group${current && categoryId(current) === id ? ' is-current-group' : ''}" data-action="catalog-group" data-catalog-group="${esc(id)}" aria-expanded="false" aria-controls="catalog-group-${esc(id)}">
        <span>${esc(title)}</span><span class="catalog-picker-arrow" aria-hidden="true"></span>
      </button>`).join('');
    const panels = groups.map(({id,title,alphabets}) => `
      <div class="catalog-picker-options" id="catalog-group-${esc(id)}" data-catalog-panel="${esc(id)}" hidden>
        <button type="button" class="catalog-picker-item catalog-picker-back" data-action="catalog-group-back">← ${esc(title)}</button>
        ${alphabets.map(a => `<button type="button" class="catalog-picker-item" data-action="catalog-pick" data-alpha-id="${esc(a.id)}"${String(a.id) === state.catalogAlphabet ? ' aria-current="true"' : ''}>${esc(a.name)}</button>`).join('')}
      </div>`).join('');
    screen('catalog', `
      <h2>@@character_catalog@@</h2>
      <p class="decipher-lead">@@catalog_info@@</p>
      <div class="catalog-controls">
        <div class="catalog-picker-control">
          <span id="catalog-alphabet-title">@@writing_system@@</span>
          <div class="catalog-picker" id="catalog-picker">
            <button type="button" class="catalog-picker-trigger" id="catalog-alphabet" data-action="toggle-catalog-picker" aria-expanded="false" aria-controls="catalog-picker-popup" aria-labelledby="catalog-alphabet-title catalog-alphabet-label">
              <span id="catalog-alphabet-label">${esc(catalogAlphabetLabel(current))}</span>
              <span class="catalog-picker-chevron" aria-hidden="true"></span>
            </button>
            <div class="catalog-picker-popup" id="catalog-picker-popup" hidden>
              <div class="catalog-picker-groups">
                <button type="button" class="catalog-picker-item" data-action="catalog-pick" data-alpha-id=""${state.catalogAlphabet === '' ? ' aria-current="true"' : ''}>@@all_scripts@@</button>
                ${groupButtons}
              </div>
              ${panels}
            </div>
          </div>
        </div>
        <label for="catalog-search">@@search_character@@
          <input type="search" id="catalog-search" placeholder="@@decipher_example@@" value="${esc(state.catalogQuery)}" autocomplete="off">
        </label>
      </div>
      <p class="catalog-count" id="catalog-count" role="status" aria-atomic="true"></p>
      <div id="catalog-results" aria-live="off"></div>
      <div id="catalog-sentinel" style="height:1px" aria-hidden="true"></div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-menu">@@back_menu@@</button></div>
    `);
    updateCatalog(restore === true ? Math.max(CATALOG_BATCH_SIZE, state.catalogLoaded) : CATALOG_BATCH_SIZE, restore !== true);
  }
  function positionCatalogSubmenu() {
    const popup = byId('catalog-picker-popup');
    if (!popup || popup.hidden) return;
    const viewport = window.visualViewport;
    const viewportTop = viewport?.offsetTop ?? 0;
    const viewportBottom = viewportTop + (viewport?.height ?? document.documentElement.clientHeight);
    const edgeMargin = 8;
    const gap = 4;
    const minimumHeight = 96;
    const top = viewportTop + edgeMargin;
    const bottom = viewportBottom - edgeMargin;
    const anchor = byId('catalog-picker').getBoundingClientRect();
    if (anchor.bottom <= viewportTop || anchor.top >= viewportBottom) {
      closeCatalogPicker();
      return;
    }
    const below = Math.max(0, bottom - anchor.bottom - gap);
    const above = Math.max(0, anchor.top - gap - top);
    const opensAbove = below < minimumHeight && above > below;
    popup.dataset.placement = opensAbove ? 'above' : 'below';
    popup.style.setProperty('--catalog-picker-height', `${opensAbove ? above : below}px`);

    if (!popup.dataset.activeGroup) return;
    const panel = popup.querySelector('[data-catalog-panel]:not([hidden])');
    if (!panel) return;
    if (!window.matchMedia('(min-width:641px)').matches) {
      panel.style.removeProperty('top');
      panel.style.removeProperty('--catalog-picker-height');
      return;
    }
    const group = popup.querySelector('[data-catalog-group][aria-expanded="true"]');
    const groups = popup.querySelector('.catalog-picker-groups');
    if (!group || !groups) return;
    const row = group.getBoundingClientRect();
    const list = groups.getBoundingClientRect();
    const visibleTop = Math.max(top, list.top + groups.clientTop);
    const visibleBottom = Math.min(bottom, list.top + groups.clientTop + groups.clientHeight);
    if (row.bottom <= visibleTop || row.top >= visibleBottom) {
      showCatalogCategory(null);
      return;
    }
    const preferredTop = Math.max(row.top, visibleTop);
    const usableHeight = Math.min(minimumHeight, panel.scrollHeight + 2, Math.max(0, bottom - top));
    const panelTop = Math.max(top, Math.min(preferredTop, bottom - usableHeight));
    panel.style.top = `${panelTop - popup.getBoundingClientRect().top}px`;
    panel.style.setProperty('--catalog-picker-height', `${Math.max(0, bottom - panelTop)}px`);
  }

  function showCatalogCategory(id, focusOptions = false) {
    const popup = byId('catalog-picker-popup');
    if (!popup) return;
    if (id) popup.dataset.activeGroup = id;
    else delete popup.dataset.activeGroup;
    popup.querySelectorAll('[data-catalog-group]').forEach(button => {
      button.setAttribute('aria-expanded', String(button.dataset.catalogGroup === id));
    });
    let active = null;
    popup.querySelectorAll('[data-catalog-panel]').forEach(panel => {
      panel.hidden = panel.dataset.catalogPanel !== id;
      if (!panel.hidden) active = panel;
    });
    positionCatalogSubmenu();
    if (focusOptions && active && !active.hidden) {
      (active.querySelector('[aria-current="true"]') || active.querySelector('[data-action="catalog-pick"]'))?.focus({preventScroll:true});
    }
  }
  function openCatalogPicker() {
    const popup = byId('catalog-picker-popup');
    if (!popup) return;
    popup.hidden = false;
    byId('catalog-alphabet').setAttribute('aria-expanded', 'true');
    showCatalogCategory(null);
  }
  function closeCatalogPicker(restoreFocus = false) {
    const popup = byId('catalog-picker-popup');
    if (!popup || popup.hidden) return;
    popup.hidden = true;
    showCatalogCategory(null);
    const trigger = byId('catalog-alphabet');
    trigger.setAttribute('aria-expanded', 'false');
    if (restoreFocus) trigger.focus({preventScroll:true});
  }
  function selectCatalogAlphabet(id) {
    const alphabet = state.data.alphabets.find(a => String(a.id) === id);
    if (id !== '' && !alphabet) return;
    saveCatalogAlphabet(id);
    clearCatalogPreview();
    byId('catalog-alphabet-label').textContent = catalogAlphabetLabel(alphabet);
    const picker = byId('catalog-picker');
    picker.querySelectorAll('[data-action="catalog-pick"]').forEach(button => {
      if (button.dataset.alphaId === id) button.setAttribute('aria-current', 'true');
      else button.removeAttribute('aria-current');
    });
    picker.querySelectorAll('[data-catalog-group]').forEach(button => {
      button.classList.toggle('is-current-group', !!alphabet && button.dataset.catalogGroup === categoryId(alphabet));
    });
    closeCatalogPicker(true);
    updateCatalog();
  }
  function catalogCardName(letter) {
    if (letter.alphabetId === 59) {
      if (letter.name === 'Ára (Long Carrier Alt)') return 'Ára Alt';
      return letter.name.replace(/\s*\([^()]*\)$/, '');
    }
    if (letter.alphabetId === 60) {
      return letter.name
        .replace(/\s*\(E[0-9A-F]{3}\)$/, '')
        .split(' ')
        .map((word, i) => {
          if (/^(KHUZDUL|DORIATHRIN|NOLDORIN|ENGLISH)$/.test(word)) {
            return word[0] + word.slice(1).toLowerCase();
          }
          if (/^(VARIANT|SHORT|REVERSED|SCHWA|GLOTTAL|STOP)$/.test(word)) {
            return i === 0 ? word[0] + word.slice(1).toLowerCase() : word.toLowerCase();
          }
          return word;
        })
        .join(' ');
    }
    return letter.name;
  }
  function updateCatalog(limit = CATALOG_BATCH_SIZE, observe = true) {
    stopCatalogObserver();
    const normalize = value => String(value ?? '').normalize('NFC').toLowerCase();
    const query = normalize(state.catalogQuery.trim());
    const groups = new Map(state.data.alphabets
      .filter(a => !state.catalogAlphabet || String(a.id) === state.catalogAlphabet)
      .map(a => [a.id, {alphabet:a, letters:[]}]));
    for (const letter of state.data.letters) {
      const group = groups.get(letter.alphabetId);
      if (!group) continue;
      const forms = characterForms(letter);
      const searchableForms = forms.filter(form => form.id === 'numeric');
      const encoded = profileUnicodeVariants(letter);
      const searchFields = [letter.name, ...letter.nameAliases, catalogCardName(letter), letter.glyph, letter.catalogCode, letter.transliteration,
        ...encoded, ...encoded.flatMap(v => [...v].map(unicodeCode)),
        ...searchableForms.flatMap(form => [form.name, form.value])];
      if (query && !searchFields.some(value => normalize(value).includes(query))) {
        if (!letter.joiningType || !glyphVariants(letter).some(g => normalize(g) === query.replace(/\u200d/g, ''))) continue;
      }
      if (state.catalogTypeface && !letterTypefaces(letter, group.alphabet).includes(state.catalogTypeface)) continue;
      if (state.catalogForm && !forms.some(form => form.id === state.catalogForm)) continue;
      group.letters.push(letter);
    }
    catalogGroups = [...groups.values()].filter(group => group.letters.length);
    if (state.catalogForm === 'numeric') {
      for (const group of catalogGroups) group.letters.sort((a, b) => characterForms(a).find(f => f.id === 'numeric').value - characterForms(b).find(f => f.id === 'numeric').value);
    }
    catalogTotal = catalogGroups.reduce((sum, group) => sum + group.letters.length, 0);
    catalogGroupIndex = 0;
    catalogGroupOffset = 0;
    state.catalogLoaded = 0;
    byId('catalog-results').innerHTML = catalogTotal ? '' : '<p class="decipher-empty">@@no_characters@@</p>';
    appendCatalogBatch(limit);
    if (observe) observeCatalogEnd();
  }
  function appendCatalogBatch(limit = CATALOG_BATCH_SIZE) {
    const results = byId('catalog-results');
    let remaining = Math.min(limit, catalogTotal - state.catalogLoaded);
    while (remaining > 0) {
      const {alphabet, letters} = catalogGroups[catalogGroupIndex];
      const end = Math.min(letters.length, catalogGroupOffset + remaining);
      const batch = letters.slice(catalogGroupOffset, end);
      let grid = byId(`catalog-grid-${alphabet.id}`);
      if (!grid) {
        results.insertAdjacentHTML('beforeend', `<section class="catalog-section" aria-labelledby="catalog-heading-${esc(alphabet.id)}"><h3 id="catalog-heading-${esc(alphabet.id)}">${esc(alphabet.name)} <span>${letters.length}</span></h3><ul class="catalog-grid" id="catalog-grid-${esc(alphabet.id)}"></ul></section>`);
        grid = byId(`catalog-grid-${alphabet.id}`);
      }
      grid.insertAdjacentHTML('beforeend', batch.map(letter => {
        const name = catalogCardName(letter);
        const typeface = state.catalogTypeface;
        const form = state.catalogForm ? characterForms(letter).find(f => f.id === state.catalogForm) : null;
        const sample = form ? formGlyphSample(letter, form) : typeface ? typefaceGlyphSample(letter, typeface) : esc(letter.glyph);
        const formCaption = form?.id === 'numeric' ? `<span class="catalog-reading">${esc(numericFormDetails(form))}</span>` : '';
        return `<li><button type="button" class="catalog-card catalog-link" data-action="open-profile" data-letter="${esc(letter.id)}" aria-label="${esc(name)} – @@character_profile_label@@"><span class="catalog-glyph" data-alphabet-id="${esc(letter.alphabetId)}"${typeface ? ` data-typeface="${esc(typeface)}"` : ''} dir="auto">${sample}</span><span class="catalog-name" dir="auto">${esc(name)}</span>${formCaption}${letter.alphabetId !== 60 && letter.transliteration ? `<span class="catalog-reading" dir="auto">${esc(letter.transliteration)}</span>` : ''}${!CATALOG_HIDDEN_CODE_ALPHABETS.has(letter.alphabetId) && letter.catalogCode && letter.catalogCode !== letter.originalName ? `<span class="catalog-code">${esc(letter.catalogCode)}</span>` : ''}</button></li>`;
      }).join(''));
      remaining -= batch.length;
      state.catalogLoaded += batch.length;
      catalogGroupOffset = end;
      if (end === letters.length) {
        catalogGroupIndex++;
        catalogGroupOffset = 0;
      }
    }
    byId('catalog-count').textContent = `@@shown@@ ${state.catalogLoaded} @@of@@ ${catalogTotal} @@results@@ (${state.data.letters.length} @@in_database@@)`;
    byId('catalog-sentinel').hidden = state.catalogLoaded >= catalogTotal;
  }
  function observeCatalogEnd() {
    stopCatalogObserver();
    const sentinel = byId('catalog-sentinel');
    if (state.screen !== 'catalog' || !sentinel || state.catalogLoaded >= catalogTotal) return;
    const observer = new IntersectionObserver(entries => {
      if (catalogObserver !== observer || state.screen !== 'catalog' || !entries.some(entry => entry.isIntersecting)) return;
      stopCatalogObserver();
      appendCatalogBatch();
      observeCatalogEnd();
    }, {rootMargin:'0px', threshold:0});
    catalogObserver = observer;
    observer.observe(sentinel);
  }
  const glyphVariants = letter => letter.glyph.split(',').map(v => v.trim()).filter(Boolean);
  function characterForms(letter) {
    const forms = Array.isArray(letter.forms) ? letter.forms : [];
    if (!['D','R','L'].includes(letter.joiningType)) return forms;
    const glyph = glyphVariants(letter)[0];
    const joiner = '\u200d';
    const result = [{id:'isolated', glyphs:[glyph]}];
    if (letter.joiningType === 'D' || letter.joiningType === 'L') result.push({id:'initial', glyphs:[glyph + joiner]});
    if (letter.joiningType === 'D') result.push({id:'medial', glyphs:[joiner + glyph + joiner]});
    if (letter.joiningType === 'D' || letter.joiningType === 'R') result.push({id:'final', glyphs:[joiner + glyph]});
    return [...result, ...forms];
  }
  function profileUnicodeVariants(letter) {
    const explicit = Array.isArray(letter.forms) ? letter.forms.flatMap(form => form.glyphs) : [];
    return [...new Set([...glyphVariants(letter), ...explicit])];
  }
  function numericFormDetails(form) {
    return [form.name, form.value].filter(value => value != null).join(' · ');
  }
  function formTitle(form) {
    return form.id === 'numeric' && form.name ? `${PROFILE_FORM_LABELS[form.id]} · ${form.name}` : PROFILE_FORM_LABELS[form.id];
  }
  function formGlyphSample(letter, form) {
    const dir = [5,10,25,35].includes(letter.alphabetId) ? 'rtl' : 'ltr';
    return form.glyphs.map(glyph => `<span class="profile-form-char" data-form-script="${esc(letter.alphabetId)}" dir="${dir}">${esc(glyph)}</span>`).join('<span class="profile-typeface-separator">,</span> ');
  }
  const glyphKey = (letter, glyph) => {
    const normalized = glyph.normalize('NFC');
    return state.data.alphabetById.get(letter.alphabetId)?.fontMapping
      ? `font:${letter.alphabetId}:${normalized}`
      : normalized;
  };
  const unicodeCode = ch => `U+${ch.codePointAt(0).toString(16).toUpperCase().padStart(4,'0')}`;
  const profileLetter = id => state.data.letterById.get(id);
  const profileFocus = () => {
    const heading = byId('profile-heading');
    if (heading) heading.focus({preventScroll:true});
    window.scrollTo(0, view.getBoundingClientRect().top + window.scrollY - 12);
  };
  function profileNode(letter, selected) {
    const name = alphabetMap().get(letter.alphabetId) || '';
    return `<button type="button" class="profile-node${letter.id === selected ? ' current' : ''}" data-action="open-profile" data-letter="${esc(letter.id)}" ${letter.id === selected ? 'aria-current="true"' : ''}>
      <span class="catalog-glyph" data-alphabet-id="${esc(letter.alphabetId)}" dir="auto">${esc(letter.glyph)}</span><strong dir="auto">${esc(letter.name)}</strong><small>${esc(name)}</small></button>`;
  }
  function initializeRelations(r) {
    if (!r || r.schemaVersion !== 4 || !Array.isArray(r.edges) || !r.similar || typeof r.similar !== 'object' || Array.isArray(r.similar)) throw new Error('Wymagany format genealogii v4.');
    const incoming = new Map(), outgoing = new Map(), pairs = new Set(), vertices = new Set();
    const add = (map, id, edge) => { if (!map.has(id)) map.set(id, []); map.get(id).push(edge); };
    for (const e of r.edges) {
      const key = `${e.source}:${e.target}`;
      if (!profileLetter(e.source) || !profileLetter(e.target) || e.source === e.target || pairs.has(key) || typeof e.direct !== 'boolean') throw new Error('@@invalid_edge@@ ' + key);
      pairs.add(key); vertices.add(e.source); vertices.add(e.target); add(incoming,e.target,e); add(outgoing,e.source,e);
    }
    const degrees = new Map([...vertices].map(id => [id, (incoming.get(id) || []).length]));
    const queue = [...degrees].filter(([,n]) => n === 0).map(([id]) => id);
    for (let i=0;i<queue.length;i++) for (const e of outgoing.get(queue[i]) || []) {
      degrees.set(e.target,degrees.get(e.target)-1);
      if (degrees.get(e.target) === 0) queue.push(e.target);
    }
    if (queue.length !== degrees.size) throw new Error('Genealogia zawiera cykl.');
    for (const [id,matches] of Object.entries(r.similar)) {
      if (!profileLetter(Number(id)) || !Array.isArray(matches) || matches.some(other => !profileLetter(other) || other === Number(id)) || new Set(matches).size !== matches.length) throw new Error('@@invalid_similarities@@ ' + id);
    }
    return {similar:r.similar, incoming, outgoing};
  }
  function genealogy(letter) {
    if (!state.relations) return '';
    const {incoming,outgoing} = state.relations;
    const selectedEdges = new Set();
    const ranks = new Map([[letter.id,0]]);
    function traverse(map, endpoint, direction) {
      const visited = new Map();
      function visit(id) {
        if (visited.has(id)) return visited.get(id);
        let distance = 0;
        for (const e of map.get(id) || []) {
          selectedEdges.add(e);
          distance = Math.max(distance, visit(e[endpoint])+1);
        }
        visited.set(id,distance);
        return distance;
      }
      visit(letter.id);
      const distances = new Map([[letter.id,0]]);
      const ordered = [...visited.keys()].sort((a,b)=>visited.get(b)-visited.get(a));
      for (const id of ordered) {
        for (const e of map.get(id) || []) {
          const next = e[endpoint];
          distances.set(next, Math.max(distances.get(next) || 0, distances.get(id)+1));
        }
      }
      for (const [id,distance] of distances) ranks.set(id,direction*distance);
    }
    traverse(incoming,'source',-1);
    traverse(outgoing,'target',1);
    if (!selectedEdges.size) return '';
    const edges = [...selectedEdges].sort((a,b)=>a.source-b.source || a.target-b.target);
    const levels = new Map();
    for (const [id,rank] of ranks) {
      if (!levels.has(rank)) levels.set(rank,[]);
      levels.get(rank).push(id);
    }
    const rows = [...levels].sort((a,b)=>a[0]-b[0]).map(([,row])=>row);
    const order = rows.flat();
    const positions = new Map(), nodeWidth=156, nodeHeight=116, stepX=180, stepY=182;
    const width=Math.max(300,...rows.map(row=>row.length*stepX+24)), height=rows.length*stepY-30;
    rows.forEach((row,i)=>{
      row.sort((a,b)=>{
        const mean = id => { const p=edges.filter(e=>e.target===id).map(e=>positions.get(e.source)?.x).filter(Number.isFinite); return p.length?p.reduce((x,y)=>x+y,0)/p.length:0; };
        return mean(a)-mean(b)||a-b;
      });
      row.forEach((id,j)=>positions.set(id,{x:(width-row.length*stepX)/2+j*stepX+(stepX-nodeWidth)/2,y:14+i*stepY}));
    });
    const paths = edges.map(e=>{
      const a=positions.get(e.source), b=positions.get(e.target), x1=a.x+nodeWidth/2, y1=a.y+nodeHeight, x2=b.x+nodeWidth/2,y2=b.y-5, mid=(y1+y2)/2;
      return `<path class="dag-edge${e.direct?'':' indirect'}" d="M${x1} ${y1} C${x1} ${mid} ${x2} ${mid} ${x2} ${y2}" marker-end="url(#dag-arrow)"/>`;
    }).join('');
    const nodes = order.map(id=>{const p=positions.get(id);return `<div class="dag-node" style="left:${p.x}px;top:${p.y}px;width:${nodeWidth}px;height:${nodeHeight}px">${profileNode(profileLetter(id),letter.id)}</div>`;}).join('');
    return `<div class="profile-dag-scroll" tabindex="0" aria-label="@@genealogy_scroll@@"><div class="profile-dag" style="width:${width}px;height:${height}px"><svg width="${width}" height="${height}" aria-hidden="true"><defs><marker id="dag-arrow" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8 Z" fill="#71838b"/></marker></defs>${paths}</svg>${nodes}</div></div>`;
  }
  function similarSigns(letter) {
    if (!state.relations) return '';
    if (letter.alphabetId === 24) return '';
    const matches = (state.relations.similar[String(letter.id)] || []).filter(id => profileLetter(id));
    return matches.length ? `<div class="profile-similar">${matches.map(id => profileNode(profileLetter(id),letter.id)).join('')}</div>` : '';
  }
  function letterTypefaces(letter, writingSystem) {
    const keys = letter.typefaces ?? writingSystem?.typefaces;
    if (!Array.isArray(keys)) return [];
    return [...new Set(keys)].filter(key => typeof key === 'string' && Object.hasOwn(PROFILE_TYPEFACE_LABELS, key));
  }
  function typefaceLabel(letter, typeface) {
    if (typeface === 'greek-alternate') return GREEK_ALTERNATE_LABELS[letter.id] ?? PROFILE_TYPEFACE_LABELS[typeface];
    return PROFILE_TYPEFACE_LABELS[typeface];
  }
  function typefaceGlyphSample(letter, typeface) {
    const locales = {
      'cyrillic-bulgarian': 'bg',
      'cyrillic-serbian-italic': 'sr',
      'japanese-hand': 'ja',
      'korean-brush': 'ko',
    };
    const lang = locales[typeface] ? ` lang="${locales[typeface]}"` : '';
    return glyphVariants(letter).map(glyph => `<span class="profile-typeface-char" dir="auto"${lang}>${esc(glyph)}</span>`).join('<span class="profile-typeface-separator">,</span> ');
  }
  function profileVariants(letter, writingSystem) {
    const forms = characterForms(letter);
    const types = letterTypefaces(letter, writingSystem);
    if (!forms.length && !types.length) return '';
    return `
      <section class="profile-section profile-typeface-section" aria-labelledby="profile-variants-heading">
        <h3 id="profile-variants-heading">@@profile_variants@@</h3>
        <div class="profile-typefaces" tabindex="0" role="region" aria-labelledby="profile-variants-heading">
          ${forms.map(form => `
            <button type="button" class="profile-typeface" data-action="catalog-form" data-form="${esc(form.id)}" aria-label="@@browse_form@@: ${esc(formTitle(form))}">
              <span class="profile-typeface-sample"><span class="profile-typeface-text" dir="auto">${formGlyphSample(letter, form)}</span></span>
              <span class="profile-typeface-caption">${esc(formTitle(form))}</span>
            </button>`).join('')}
          ${types.map(key => `
            <button type="button" class="profile-typeface" data-action="catalog-typeface" data-typeface="${esc(key)}" aria-label="@@browse_typeface@@: ${esc(typefaceLabel(letter, key))}">
              <span class="profile-typeface-sample"><span class="profile-typeface-text" dir="auto">${typefaceGlyphSample(letter, key)}</span></span>
              <span class="profile-typeface-caption">${esc(typefaceLabel(letter, key))}</span>
            </button>`).join('')}
        </div>
      </section>`;
  }
  function alphabetLetters(alphabetId) {
    return state.data.letters.filter(letter => letter.alphabetId === alphabetId);
  }
  function profileNeighbors(letter) {
    const letters = alphabetLetters(letter.alphabetId);
    const index = letters.findIndex(item => item.id === letter.id);
    return {
      previous: index > 0 ? letters[index - 1] : null,
      next: index >= 0 && index < letters.length - 1 ? letters[index + 1] : null
    };
  }
  function profileArrows(letter) {
    const {previous, next} = profileNeighbors(letter);
    return `
      <div class="profile-nav-arrows">
        <button type="button" id="profile-previous-letter" class="decipher-btn secondary profile-arrow" data-action="profile-previous-letter" aria-label="@@previous_alphabet_character@@" title="@@previous_alphabet_character@@"${previous ? '' : ' disabled'}>←</button>
        <button type="button" id="profile-next-letter" class="decipher-btn secondary profile-arrow" data-action="profile-next-letter" aria-label="@@next_alphabet_character@@" title="@@next_alphabet_character@@"${next ? '' : ' disabled'}>→</button>
      </div>`;
  }
  function stepProfile(direction) {
    if (state.screen !== 'profile' || !['previous','next'].includes(direction)) return;
    const letter = profileLetter(state.currentProfile);
    if (!letter) return;
    const neighbor = profileNeighbors(letter)[direction];
    if (!neighbor) return;
    renderProfile(neighbor.id);
    const button = byId(`profile-${direction}-letter`);
    if (button && !button.disabled) button.focus({preventScroll:true});
  }
  function renderProfile(id) {
    const letter = profileLetter(id);
    if (!letter) return;
    cancelPending();
    const alphabet = alphabetMap().get(letter.alphabetId) || '';
    const variants = profileUnicodeVariants(letter);
    const writingSystem = state.data.alphabetById.get(letter.alphabetId);
    screen('profile', `
      <div class="profile-nav">
        <div class="profile-nav-back"><button type="button" class="decipher-btn secondary" data-action="back-catalog">@@back_catalog_arrow@@</button>${state.profileTrail.length ? '<button type="button" class="decipher-btn tertiary" data-action="back-profile">@@previous_char@@</button>' : ''}</div>
        ${profileArrows(letter)}
      </div>
      <div class="profile-hero">
        <div class="profile-glyph catalog-glyph" data-alphabet-id="${esc(letter.alphabetId)}" dir="auto">${esc(letter.glyph)}</div>
        <div class="profile-info"><p class="profile-eyebrow">@@character_profile@@</p><h2 id="profile-heading" tabindex="-1" dir="auto">${esc(letter.name)}</h2>
          <dl><dt>@@writing_notation@@</dt><dd><button type="button" class="profile-alphabet-link" data-action="catalog-alphabet" data-alpha-id="${esc(letter.alphabetId)}">${esc(alphabet)}</button></dd><dt>${writingSystem?.fontMapping ? `@@catalog_code@@ (${esc(writingSystem.fontMapping)})` : 'Unicode'}</dt><dd class="profile-unicode">${variants.map(v => `<div><span class="catalog-glyph${letter.forms ? ' profile-form-char' : ''}"${letter.forms ? ` data-form-script="${esc(letter.alphabetId)}"` : ''} data-alphabet-id="${esc(letter.alphabetId)}" dir="auto">${esc(v)}</span><code>${[...v].map(unicodeCode).join(' ')}</code></div>`).join('')}</dd>
          ${letter.catalogCode && !writingSystem?.fontMapping ? `<dt>@@catalog_code@@</dt><dd>${esc(letter.catalogCode)}</dd>` : ''}${letter.transliteration ? `<dt>@@transliteration@@</dt><dd dir="auto">${esc(letter.transliteration)}</dd>` : ''}</dl>
          ${letter.alphabetId === 24 ? '<p class="decipher-footnote">@@morse_note@@</p>' : ''}
          ${writingSystem?.fontCredit ? `<p class="decipher-footnote"><a href="${esc(writingSystem.fontSource)}" target="_blank" rel="noopener noreferrer">${esc(writingSystem.fontCredit)}</a></p>` : ''}
        </div>
      </div>
      ${profileVariants(letter, writingSystem)}
      ${(() => { const content = genealogy(letter); return content ? `<section class="profile-section"><h3>@@genealogy@@</h3>${content}</section>` : ''; })()}
      ${(() => { const content = similarSigns(letter); return content ? `<section class="profile-section"><h3>@@confusable@@</h3><p class="decipher-footnote">@@confusables_note@@</p>${content}</section>` : ''; })()}
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-catalog">@@back_catalog@@</button></div>
    `);
    state.currentProfile = id;
    profileFocus();
    
    const dagScroll = view.querySelector('.profile-dag-scroll');
    
    if (dagScroll) {
      dagScroll.scrollLeft =
        (dagScroll.scrollWidth - dagScroll.clientWidth) / 2;
    }
  }
  function openProfile(id) {
    const letter = profileLetter(id);
    if (!letter) return;
    if (state.screen === 'catalog') {
      state.catalogScroll = catalogPreviewActive() ? null : window.scrollY;
      if (catalogPreviewActive()) {
        const index = alphabetLetters(letter.alphabetId).findIndex(item => item.id === id);
        state.catalogLoaded = Math.max(state.catalogLoaded, index + 1);
      }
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
    renderCatalog(true);
    requestAnimationFrame(() => {
      if (state.screen !== 'catalog') return;
      const button = view.querySelector(`.catalog-link[data-letter="${id}"]`);
      if (button) button.focus({preventScroll:true});
      if (scroll === null && button) button.scrollIntoView({block:'center', inline:'nearest'});
      else window.scrollTo(0,scroll ?? 0);
      observeCatalogEnd();
    });
  }
  function openAlphabetCatalog(id, typeface = null, form = null) {
    const alphabet = state.data.alphabetById.get(Number(id));
    if (!alphabet) return;
    saveCatalogAlphabet(String(alphabet.id));
    state.catalogTypeface = typeface;
    state.catalogForm = form;
    state.catalogQuery = '';
    state.catalogScroll = 0;
    state.catalogLetter = null;
    renderCatalog();
    byId('catalog-alphabet').focus({preventScroll:true});
    window.scrollTo(0, view.getBoundingClientRect().top + window.scrollY - 12);
  }
  function openTypefaceCatalog(key) {
    if (state.screen !== 'profile') return;
    const letter = profileLetter(state.currentProfile);
    if (!letter) return;
    const alphabet = state.data.alphabetById.get(letter.alphabetId);
    if (!letterTypefaces(letter, alphabet).includes(key)) return;
    openAlphabetCatalog(letter.alphabetId, key);
  }
  function openFormCatalog(key) {
    if (state.screen !== 'profile') return;
    const letter = profileLetter(state.currentProfile);
    if (!letter || !characterForms(letter).some(form => form.id === key)) return;
    openAlphabetCatalog(letter.alphabetId, null, key);
  }
  view.addEventListener('input', e => {
    if (e.target.id === 'catalog-search') {
      state.catalogQuery = e.target.value;
      updateCatalog();
    }
  });
  view.addEventListener('change', e => {
    if (e.target.matches('[data-alpha]')) {
      const id = Number(e.target.dataset.alpha);
      if (e.target.checked) state.selectedIds.add(id);
      else state.selectedIds.delete(id);
      updateSelectionCount();
    } else if (e.target.matches('[data-category]')) {
      const id = e.target.dataset.category;
      if (e.target.checked) state.selectedCategories.add(id);
      else state.selectedCategories.delete(id);
      updateCategorySelectionCount();
    }
  });
  view.addEventListener('scroll', e => {
    if (e.target.matches('.catalog-picker-groups')) positionCatalogSubmenu();
  }, true);
  window.addEventListener('resize', positionCatalogSubmenu);
  window.addEventListener('scroll', positionCatalogSubmenu, {passive:true});
  window.visualViewport?.addEventListener('resize', positionCatalogSubmenu);
  window.visualViewport?.addEventListener('scroll', positionCatalogSubmenu);

  view.addEventListener('pointerover', e => {
    if (e.pointerType !== 'mouse' || !window.matchMedia('(min-width:641px) and (hover:hover)').matches) return;
    const group = e.target.closest('[data-catalog-group]');
    if (group) showCatalogCategory(group.dataset.catalogGroup);
    else if (e.target.closest('.catalog-picker-groups [data-action="catalog-pick"]')) showCatalogCategory(null);
  });
  view.addEventListener('focusout', e => {
    const picker = byId('catalog-picker');
    if (picker && picker.contains(e.target) && e.relatedTarget && !picker.contains(e.relatedTarget)) closeCatalogPicker();
  });
  view.addEventListener('keydown', e => {
    if (e.key === 'Escape' && byId('catalog-picker-popup')?.hidden === false) {
      e.preventDefault();
      closeCatalogPicker(true);
    }
    if (e.key === 'ArrowDown' && e.target.id === 'catalog-alphabet') {
      e.preventDefault();
      openCatalogPicker();
      byId('catalog-picker-popup').querySelector('.catalog-picker-item')?.focus({preventScroll:true});
    }
  });
  document.addEventListener('pointerdown', e => {
    const picker = byId('catalog-picker');
    if (picker && !picker.contains(e.target)) closeCatalogPicker();
  });
  view.addEventListener('click', e => {
    const target = e.target.closest('[data-action]');
    if (!target) return;
    const action = target.dataset.action;
    if (action==='open-profile') openProfile(Number(target.dataset.letter));
    else if (action==='toggle-catalog-picker') {
      if (byId('catalog-picker-popup').hidden) openCatalogPicker();
      else closeCatalogPicker(true);
    }
    else if (action==='catalog-group') showCatalogCategory(target.dataset.catalogGroup, true);
    else if (action==='catalog-group-back') {
      const popup = byId('catalog-picker-popup');
      const group = popup.dataset.activeGroup;
      showCatalogCategory(null);
      popup.querySelector(`[data-catalog-group="${group}"]`)?.focus({preventScroll:true});
    }
    else if (action==='catalog-pick') selectCatalogAlphabet(target.dataset.alphaId);
    else if (action==='catalog-alphabet') openAlphabetCatalog(target.dataset.alphaId);
    else if (action==='catalog-typeface') openTypefaceCatalog(target.dataset.typeface);
    else if (action==='catalog-form') openFormCatalog(target.dataset.form);
    else if (action==='profile-previous-letter') stepProfile('previous');
    else if (action==='profile-next-letter') stepProfile('next');
    else if (action==='back-catalog') backToCatalog();
    else if (action==='back-profile') { if (state.profileTrail.length) renderProfile(state.profileTrail.pop()); }
    else if (action==='mode-script') renderScriptCategorySelection();
    else if (action==='select-all-categories' || action==='select-none-categories') {
      state.selectedCategories = action==='select-all-categories' ? new Set(groupAlphabets(scriptAlphabets()).map(group => group.id)) : new Set();
      view.querySelectorAll('[data-category]').forEach(el => { el.checked = state.selectedCategories.has(el.dataset.category); });
      updateCategorySelectionCount();
    }
    else if (action==='start-script') {
      const ids = selectedScriptIds();
      if (ids.length < 2) { showNotice('@@script_category_minimum@@'); return; }
      startQuiz('Script', ids);
    }
    else if (action==='mode-letter') renderAlphabetSelection();
    else if (action==='select-all' || action==='select-none') {
      state.selectedIds = action==='select-all' ? new Set(quizAlphabets().map(a=>a.id)) : new Set();
      view.querySelectorAll('[data-alpha]').forEach(el => { el.checked = state.selectedIds.has(Number(el.dataset.alpha)); });
      updateSelectionCount();
    }
    else if (action==='start-letter') {
      if (!state.selectedIds.size) { showNotice('@@choose_one@@'); return; }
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
  byId('nav-catalog').addEventListener('click', () => {
    if (state.screen === 'catalog') {
      if (catalogPreviewActive()) selectCatalogAlphabet(state.catalogAlphabet);
      return;
    }
    state.catalogQuery = '';
    state.catalogScroll = 0;
    state.catalogLetter = null;
    renderCatalog();
    window.scrollTo(
      0,
      view.getBoundingClientRect().top + window.scrollY - 12
    );
  });

  Promise.all([
    fetch(dataUrl('alphabets.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('@@alphabet_error@@ '+r.status);return r.json();}),
    fetch(dataUrl('letters.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('@@character_error@@ '+r.status);return r.json();}),
    fetch(dataUrl('names.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('@@names_error@@ '+r.status);return r.json();}),
    fetch(dataUrl('letter-relations.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('@@relation_fetch@@ '+r.status);return r.json();}).catch(error=>{state.relationsError = '@@relation_error@@ ' + error.message; console.warn(state.relationsError); return null;})
  ]).then(([rawAlphabets,rawLetters,names,relations])=>{
    if (!Array.isArray(rawAlphabets)||!Array.isArray(rawLetters)||!rawLetters.length) throw new Error('@@incomplete_data@@');
    if (!names || !names.alphabetNames || !names.letterNames) throw new Error('@@names_error@@');
    const alphabets = localizeNames(rawAlphabets, names.alphabetNames);
    const letters = localizeNames(rawLetters, names.letterNames);
    state.data={alphabets,letters,alphabetById:new Map(alphabets.map(a=>[a.id,a])),alphabetNames:new Map(alphabets.map(a=>[a.id,a.name])),letterById:new Map(letters.map(l=>[l.id,l])),quizAlphabetIds:new Set(letters.filter(l=>l.quizEligible!==false).map(l=>l.alphabetId))};
    try { state.relations=initializeRelations(relations); } catch(error) { state.relations=null; state.relationsError=state.relationsError || error.message; }
    if (!state.relations && !state.relationsError) state.relationsError = '@@invalid_relations@@';
    renderMenu();
    if (!state.storageOk) showNotice('@@private_mode@@');
  }).catch(error=>{
    screen('error',`<h2>@@data_error@@</h2><p class="decipher-lead">@@data_check1@@ <code>data/</code> @@data_check2@@ <code>alphabets.json</code>, <code>letters.json</code> @@data_check3@@ <code>names.json</code> @@data_check4@@</p><p class="decipher-empty">${esc(error.message)}</p>`);
  });
})();
