
(() => {
  'use strict';

  const assetVersion = document.currentScript?.dataset.version || '';
  const dataUrl = name => '/lab/decipher/data/' + name + (assetVersion ? '?v=' + encodeURIComponent(assetVersion) : '');
  const CATALOG_BATCH_SIZE = 120;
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
    selectedIds: new Set(), pendingTimer: null, storageOk: true,
    catalogAlphabet: '1', catalogQuery: '', catalogLoaded: 0, catalogScroll: 0, catalogLetter: null, profileTrail: [], relations: null, relationsError: ''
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
  function screen(name, html) {
    stopCatalogObserver();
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
    const groups = new Map(ALPHABET_CATEGORIES.map(([id]) => [id, []]));
    for (const alphabet of quizAlphabets()) {
      const group = groups.get(alphabet.category) ?? groups.get('other');
      group.push(alphabet);
    }
    const selections = ALPHABET_CATEGORIES.map(([id, title]) => {
      const alphabets = groups.get(id);
      if (!alphabets.length) return '';
      const tiles = alphabets
        .sort((a, b) => a.name.localeCompare(b.name, 'en'))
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
  function startQuiz(mode, selectedIds = []) {
    cancelPending();
    const scripts = new Set(state.data.alphabets.filter(a => a.name !== 'IPA').map(a => a.id));
    const chosen = state.data.letters.filter(l => l.quizEligible !== false && (mode === 'Script' ? scripts.has(l.alphabetId) : selectedIds.includes(l.alphabetId)));
    if (!chosen.length) { showNotice('@@choose_at_least_one@@'); return; }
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
    const shown = new Set(glyphVariants(q.current).map(v => v.normalize('NFC')));
    const sameGlyph = new Set(q.letters.filter(l => glyphVariants(l).some(v => shown.has(v.normalize('NFC')))).map(l => q.mode === 'Script' ? map.get(l.alphabetId) : l.name));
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
        <div class="quiz-glyph" id="quiz-glyph">${esc(q.current.glyph)}</div>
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
    store.games.push({score:q.score, alphabetIds:keyIds, playedAt:new Date().toISOString()});
    persist();
    const map = alphabetMap();
    const nameFromIds = ids => ids.includes(-1) ? 'Script' : ids.map(id=>map.get(id)).filter(Boolean).sort((a,b)=>a.localeCompare(b)).join(' + ');
    const key = nameFromIds(keyIds);
    const best = Math.max(q.score, ...store.games.filter(g=>nameFromIds(g.alphabetIds||[])===key).map(g=>Number(g.score)||0));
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
      <h2>@@your_stats@@</h2>
      <p class="decipher-lead">@@stats_info@@</p>
      <div class="stats-grid">
        <section aria-label="@@best_scores@@">
          <h3>@@best_alphabets@@</h3>
          ${best.length?`<table class="stats-table"><thead><tr><th>@@alphabet@@</th><th>@@points@@</th></tr></thead><tbody>${best.map(([name,score])=>`<tr><td>${esc(name)}</td><td><strong>${score}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">@@no_quizzes@@</p>'}
        </section>
        <section aria-label="@@most_errors@@">
          <h3>@@hardest_characters@@</h3>
          ${weak.length?`<table class="stats-table"><thead><tr><th>@@character_name@@</th><th>@@errors@@</th></tr></thead><tbody>${weak.map(({letter,count})=>`<tr><td><span class="stats-glyph">${esc(letter.glyph)}</span> <span style="color:var(--d-muted)">· ${esc(letter.name)}</span></td><td><strong>${count}</strong></td></tr>`).join('')}</tbody></table>`:'<p class="decipher-empty">@@no_errors@@</p>'}
        </section>
      </div>
      <div class="decipher-toolbar"><button type="button" class="decipher-btn secondary" data-action="back-menu">@@back_menu@@</button></div>
    `);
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
    }
    state.profileTrail = [];
    const options = state.data.alphabets.map(a => `<option value="${esc(a.id)}" ${String(a.id) === state.catalogAlphabet ? 'selected' : ''}>${esc(a.name)}</option>`).join('');
    screen('catalog', `
      <h2>@@character_catalog@@</h2>
      <p class="decipher-lead">@@catalog_info@@</p>
      <div class="catalog-controls">
        <label for="catalog-alphabet">@@writing_system@@
          <select id="catalog-alphabet">
            <option value="" ${state.catalogAlphabet === '' ? 'selected' : ''}>@@all_scripts@@</option>
            ${options}
          </select>
        </label>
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
  function updateCatalog(limit = CATALOG_BATCH_SIZE, observe = true) {
    stopCatalogObserver();
    const normalize = value => String(value ?? '').normalize('NFC').toLowerCase();
    const query = normalize(state.catalogQuery.trim());
    const groups = new Map(state.data.alphabets
      .filter(a => !state.catalogAlphabet || String(a.id) === state.catalogAlphabet)
      .map(a => [a.id, {alphabet:a, letters:[]}]));
    for (const letter of state.data.letters) {
      const group = groups.get(letter.alphabetId);
      if (!group || (query && ![letter.name, letter.glyph, letter.catalogCode, letter.transliteration, ...glyphVariants(letter).flatMap(v => [...v].map(unicodeCode))].some(value => normalize(value).includes(query)))) continue;
      group.letters.push(letter);
    }
    catalogGroups = [...groups.values()].filter(group => group.letters.length);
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
      grid.insertAdjacentHTML('beforeend', batch.map(letter => `<li><button type="button" class="catalog-card catalog-link" data-action="open-profile" data-letter="${esc(letter.id)}" aria-label="${esc(letter.name)} – profil znaku"><span class="catalog-glyph" dir="auto">${esc(letter.glyph)}</span><span class="catalog-name" dir="auto">${esc(letter.name)}</span>${letter.transliteration ? `<span class="catalog-reading" dir="auto">${esc(letter.transliteration)}</span>` : ''}${letter.catalogCode && letter.catalogCode !== letter.name ? `<span class="catalog-code">${esc(letter.catalogCode)}</span>` : ''}</button></li>`).join(''));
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
      <span class="catalog-glyph" dir="auto">${esc(letter.glyph)}</span><strong dir="auto">${esc(letter.name)}</strong><small>${esc(name)}</small></button>`;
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
  function renderProfile(id) {
    const letter = profileLetter(id);
    if (!letter) return;
    cancelPending();
    const alphabet = alphabetMap().get(letter.alphabetId) || '';
    const variants = glyphVariants(letter);
    screen('profile', `
      <div class="profile-nav"><button type="button" class="decipher-btn secondary" data-action="back-catalog">@@back_catalog_arrow@@</button>${state.profileTrail.length ? '<button type="button" class="decipher-btn tertiary" data-action="back-profile">@@previous_char@@</button>' : ''}</div>
      <div class="profile-hero">
        <div class="profile-glyph catalog-glyph" dir="auto">${esc(letter.glyph)}</div>
        <div class="profile-info"><p class="profile-eyebrow">@@character_profile@@</p><h2 id="profile-heading" tabindex="-1" dir="auto">${esc(letter.name)}</h2>
          <dl><dt>@@writing_notation@@</dt><dd><button type="button" class="profile-alphabet-link" data-action="catalog-alphabet" data-alpha-id="${esc(letter.alphabetId)}">${esc(alphabet)}</button></dd><dt>Unicode</dt><dd class="profile-unicode">${variants.map(v => `<div><span class="catalog-glyph" dir="auto">${esc(v)}</span><code>${[...v].map(unicodeCode).join(' ')}</code></div>`).join('')}</dd>
          ${letter.catalogCode ? `<dt>@@catalog_code@@</dt><dd>${esc(letter.catalogCode)}</dd>` : ''}${letter.transliteration ? `<dt>@@transliteration@@</dt><dd dir="auto">${esc(letter.transliteration)}</dd>` : ''}</dl>
          ${letter.alphabetId === 24 ? '<p class="decipher-footnote">@@morse_note@@</p>' : ''}
        </div>
      </div>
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
    renderCatalog(true);
    requestAnimationFrame(() => {
      if (state.screen !== 'catalog') return;
      const button = view.querySelector(`.catalog-link[data-letter="${id}"]`);
      if (button) button.focus({preventScroll:true});
      window.scrollTo(0,scroll);
      observeCatalogEnd();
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
      saveCatalogAlphabet(e.target.value);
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
    else if (action==='catalog-alphabet') {
      saveCatalogAlphabet(target.dataset.alphaId);
      state.catalogQuery = '';
      state.catalogScroll = 0;
      state.catalogLetter = null;
      renderCatalog();
      byId('catalog-alphabet').focus({preventScroll:true});
      window.scrollTo(0, view.getBoundingClientRect().top + window.scrollY - 12);
    }
    else if (action==='back-catalog') backToCatalog();
    else if (action==='back-profile') { if (state.profileTrail.length) renderProfile(state.profileTrail.pop()); }
    else if (action==='mode-script') startQuiz('Script');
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
    if (state.screen === 'catalog') return;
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
    fetch(dataUrl('letter-relations.json'), {cache:'no-cache'}).then(r=>{if(!r.ok) throw new Error('@@relation_fetch@@ '+r.status);return r.json();}).catch(error=>{state.relationsError = '@@relation_error@@ ' + error.message; console.warn(state.relationsError); return null;})
  ]).then(([alphabets,letters,relations])=>{
    if (!Array.isArray(alphabets)||!Array.isArray(letters)||!letters.length) throw new Error('@@incomplete_data@@');
    state.data={alphabets,letters,alphabetNames:new Map(alphabets.map(a=>[a.id,a.name])),letterById:new Map(letters.map(l=>[l.id,l])),quizAlphabetIds:new Set(letters.filter(l=>l.quizEligible!==false).map(l=>l.alphabetId))};
    try { state.relations=initializeRelations(relations); } catch(error) { state.relations=null; state.relationsError=state.relationsError || error.message; }
    if (!state.relations && !state.relationsError) state.relationsError = '@@invalid_relations@@';
    renderMenu();
    if (!state.storageOk) showNotice('@@private_mode@@');
  }).catch(error=>{
    screen('error',`<h2>@@data_error@@</h2><p class="decipher-lead">@@data_check1@@ <code>data/</code> @@data_check2@@ <code>alphabets.json</code> @@data_check3@@ <code>letters.json</code> @@data_check4@@</p><p class="decipher-empty">${esc(error.message)}</p>`);
  });
})();
