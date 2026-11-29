(() => {
  'use strict';
  const byId = (id) => document.getElementById(id);
  const inlineMathPattern = /\\\(([\s\S]*?)\\\)|\\\[([\s\S]*?)\\\]/g;

  function mathText(element, value) {
    const text = String(value ?? '');
    const pieces = [];
    let position = 0;
    inlineMathPattern.lastIndex = 0;
    for (const match of text.matchAll(inlineMathPattern)) {
      if (match.index > position) pieces.push(document.createTextNode(text.slice(position, match.index)));
      try {
        const tex = match[1] === undefined ? match[2] : match[1];
        const rendered = window.MathJax && typeof MathJax.tex2svg === 'function' ? MathJax.tex2svg(tex, { display: match[1] === undefined }) : document.createTextNode(match[0]);
        pieces.push(rendered);
      } catch (error) {
        pieces.push(document.createTextNode(match[0]));
      }
      position = match.index + match[0].length;
    }
    if (position < text.length || pieces.length === 0) pieces.push(document.createTextNode(text.slice(position)));
    element.replaceChildren(...pieces);
  }
  const fieldList = byId('mscFields');
  const groupList = byId('mscGroups');
  const classList = byId('mscClasses');
  const detail = byId('mscDetail');
  const search = byId('mscSearch');
  const searchResults = byId('mscSearchResults');
  const searchArea = byId('searchArea');

  const nodes = new Map();
  const children = new Map();
  const descendants = new Map();
  let searchIndex = [];
  let selectedId = null;
  let searchMatches = [];
  let keyboardIndex = -1;

  function normalize(value) {
    return String(value ?? '').normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/\\[()\[\]]/g, '')
      .replace(/\\([A-Za-z]+)/g, '$1')
      .replace(/ł/g, 'l').replace(/Ł/g, 'L')
      .toLocaleLowerCase('pl');
  }

  function nodeChildren(id) { return children.get(id) || []; }
  function leafCount(id) {
    if (descendants.has(id)) return descendants.get(id);
    const kids = nodeChildren(id);
    const count = kids.length ? kids.reduce((sum, id) => sum + leafCount(id), 0) : 1;
    descendants.set(id, count);
    return count;
  }

  function nodePath(id) {
    const path = [];
    const visited = new Set();
    while (id && nodes.has(id) && id !== 'ROOT' && !visited.has(id)) {
      path.unshift(id);
      visited.add(id);
      id = nodes.get(id).parent;
    }
    return path;
  }

  function chooseNode(id, { updateHash = true } = {}) {
    if (id !== null && !nodes.has(id)) return;
    selectedId = id;
    render();
    hideSearch();
    if (updateHash) {
      const newUrl = `${location.pathname}${location.search}${id ? '#' + encodeURIComponent(id) : ''}`;
      history.replaceState(null, '', newUrl);
    }
  }

  function button(className, text, onClick) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = className;
    if (text !== undefined) b.textContent = text;
    if (onClick) b.addEventListener('click', onClick);
    return b;
  }

  function renderList(container, ids, activeId, { explain = '', showCount = true } = {}) {
    const prevScroll = container.scrollTop;
    container.replaceChildren();
    if (!ids.length) {
      const placeholder = document.createElement('div');
      placeholder.className = 'msc-placeholder';
      const line = document.createElement('span');
      line.className = 'msc-placeholder-line';
      placeholder.append(line, document.createTextNode(explain));
      container.append(placeholder);
      return;
    }
    for (const id of ids) {
      const n = nodes.get(id);
      const el = button('msc-entry' + (id === activeId ? ' selected' : ''), undefined, () => chooseNode(id));
      el.setAttribute('role', 'listitem');
      el.setAttribute('aria-label', `${n.id} — ${n.label}`);
      if (id === activeId) el.setAttribute('aria-current', 'true');
      const code = document.createElement('span');
      code.className = 'msc-entry-code';
      code.textContent = n.id;
      const content = document.createElement('span');
      content.className = 'msc-entry-content';
      const title = document.createElement('span');
      title.className = 'msc-entry-title';
      mathText(title, n.label);
      content.append(title);
      const count = nodeChildren(id).length;
      if (count && showCount) {
        const meta = document.createElement('span');
        meta.className = 'msc-entry-meta';
        const total = leafCount(id);
        meta.textContent = `${total} klas ${total === 1 ? 'szczegółowa' : 'szczegółowych'}`;
        content.append(meta);
      }
      el.append(code, content);
      if (count) {
        const arrow = document.createElement('span');
        arrow.className = 'msc-entry-arrow';
        arrow.textContent = '›';
        arrow.setAttribute('aria-hidden', 'true');
        el.append(arrow);
      }
      container.append(el);
    }
    container.scrollTop = prevScroll;
    if (activeId && container.querySelector('.selected')) {
      const active = container.querySelector('.selected');
      const r = active.getBoundingClientRect();
      const parentR = container.getBoundingClientRect();
      if (r.top < parentR.top || r.bottom > parentR.bottom) {
        container.scrollTop += r.top - parentR.top - container.clientHeight * .25;
      }
    }
  }

  function renderBreadcrumbs(path) {
    const el = byId('mscBreadcrumbs');
    el.replaceChildren();
    const root = button(path.length ? '' : 'current', 'MSC2020', () => chooseNode(null));
    el.append(root);
    for (const id of path) {
      const sep = document.createElement('span');
      sep.className = 'msc-crumb-sep';
      sep.textContent = '/';
      const b = button(id === selectedId ? 'current' : '', id, () => chooseNode(id));
      b.title = nodes.get(id).label;
      el.append(sep, b);
    }
  }

  function renderDetail(path) {
    detail.replaceChildren();
    if (!selectedId) {
      const blank = document.createElement('div');
      blank.className = 'msc-empty';
      blank.textContent = 'Wybierz dziedzinę, a następnie poddział lub klasę szczegółową.';
      detail.append(blank);
      return;
    }
    const n = nodes.get(selectedId);
    const left = document.createElement('div');
    left.className = 'msc-detail-main';
    const eyebrow = document.createElement('p');
    eyebrow.className = 'msc-detail-eyebrow';
    const kind = n.level === 1 ? 'Dziedzina' : n.level === 2 ? 'Poddział' : 'Klasa szczegółowa';
    eyebrow.textContent = `${kind} · ${n.id}`;
    const heading = document.createElement('h3');
    mathText(heading, n.label);
    left.append(eyebrow, heading);
    const full = String(n.full || '').trim();
    const prefix = `${n.label} — `;
    const additional = (full.startsWith(prefix) ? full.slice(prefix.length) : full);
    if (additional && additional !== n.label) {
      const p = document.createElement('p');
      p.className = 'msc-detail-desc';
      mathText(p, additional);
      left.append(p);
    }
    detail.append(left);
    const refs = [...new Set(n.refs || [])].filter(Boolean);
    if (refs.length) {
      const right = document.createElement('div');
      right.className = 'msc-detail-references';
      const label = document.createElement('span');
      label.className = 'msc-references-label';
      label.textContent = 'Zobacz także';
      right.append(label);
      for (const id of refs) {
        if (nodes.has(id)) {
          const b = button('msc-ref', id, () => chooseNode(id));
          b.title = nodes.get(id).label;
          right.append(b);
        } else {
          const span = document.createElement('span');
          span.className = 'msc-ref';
          span.textContent = id;
          span.title = 'Odsyłacz poza dostępną bazą';
          right.append(span);
        }
      }
      detail.append(right);
    }
  }

  function render() {
    const path = selectedId ? nodePath(selectedId) : [];
    let field = path.find(id => nodes.get(id).level === 1) || null;
    let group = path.find(id => nodes.get(id).level === 2) || null;
    let leaf = path.find(id => nodes.get(id).level === 3) || null;
    const direct = leaf && !group;

    renderBreadcrumbs(path);
    const fields = nodeChildren('ROOT');
    renderList(fieldList, fields, field);
    byId('mscFieldsCount').textContent = fields.length;
    const groups = field ? nodeChildren(field) : [];
    renderList(groupList, groups, direct ? leaf : group, { explain: 'Najpierw wybierz dziedzinę z lewej strony.' });
    byId('mscGroupsCount').textContent = field ? groups.length : '—';
    const classes = group ? nodeChildren(group) : [];
    const explanation = direct ? 'Ta pozycja jest już klasą szczegółową — jej opis znajdziesz poniżej.'
      : group ? 'Ten poddział nie ma dalszych klas.' : 'Wybierz poddział, aby zobaczyć klasy szczegółowe.';
    renderList(classList, classes, leaf, { explain: explanation, showCount: false });
    byId('mscClassesCount').textContent = group ? classes.length : '—';
    renderDetail(path);
  }

  function hideSearch() {
    searchResults.hidden = true;
    search.setAttribute('aria-expanded', 'false');
    keyboardIndex = -1;
  }

  function updateKeyboardHighlight() {
    const options = searchResults.querySelectorAll('.msc-result');
    options.forEach((option, index) => {
      option.classList.toggle('is-keyboard-selected', index === keyboardIndex);
      option.setAttribute('aria-selected', String(index === keyboardIndex));
      if (index === keyboardIndex) option.scrollIntoView({ block:'nearest' });
    });
  }

  function openSearch() {
    const q = normalize(search.value.trim()).slice(0, 120);
    if (!q || !searchIndex.length) { hideSearch(); return; }
    const found = [];
    for (const entry of searchIndex) {
      let score = Infinity;
      if (entry.code === q) score = 0;
      else if (entry.code.startsWith(q)) score = 1;
      else if (entry.label.startsWith(q)) score = 2;
      else if (entry.label.includes(q)) score = 3;
      else if (entry.code.includes(q)) score = 4;
      if (score !== Infinity) found.push({ id:entry.id, score });
    }
    found.sort((a,b) => a.score - b.score || nodes.get(a.id).level - nodes.get(b.id).level || a.id.localeCompare(b.id));
    searchMatches = found.slice(0, 18).map(x => x.id);
    searchResults.replaceChildren();
    keyboardIndex = -1;
    if (!searchMatches.length) {
      const msg = document.createElement('p');
      msg.className = 'msc-no-results';
      msg.textContent = 'Brak wyników. Spróbuj wpisać kod MSC lub angielską nazwę.';
      searchResults.append(msg);
    } else {
      for (const id of searchMatches) {
        const n = nodes.get(id);
        const row = button('msc-result', undefined, () => { search.value = ''; chooseNode(id); });
        row.setAttribute('role','option');
        row.setAttribute('aria-selected','false');
        const code = document.createElement('span');
        code.className = 'msc-result-code';
        code.textContent = id;
        const text = document.createElement('span');
        text.className = 'msc-result-text';
        mathText(text, n.label);
        const crumb = document.createElement('span');
        crumb.className = 'msc-result-small';
        crumb.textContent = n.level === 1 ? 'Dziedzina' : n.level === 2 ? 'Poddział' : 'Klasa szczegółowa';
        text.append(crumb);
        row.append(code, text);
        searchResults.append(row);
      }
    }
    searchResults.hidden = false;
    search.setAttribute('aria-expanded', 'true');
  }

  search.addEventListener('input', openSearch);
  search.addEventListener('focus', () => { if (search.value.trim()) openSearch(); });
  search.addEventListener('keydown', e => {
    if (e.key === 'Escape') { hideSearch(); search.blur(); }
    else if (e.key === 'ArrowDown' && !searchResults.hidden && searchMatches.length) {
      e.preventDefault(); keyboardIndex = (keyboardIndex + 1) % searchMatches.length; updateKeyboardHighlight();
    } else if (e.key === 'ArrowUp' && !searchResults.hidden && searchMatches.length) {
      e.preventDefault(); keyboardIndex = (keyboardIndex + searchMatches.length - 1) % searchMatches.length; updateKeyboardHighlight();
    } else if (e.key === 'Enter' && searchMatches.length && !searchResults.hidden) {
      e.preventDefault(); const id = searchMatches[keyboardIndex >= 0 ? keyboardIndex : 0]; search.value = ''; chooseNode(id);
    }
  });
  document.addEventListener('pointerdown', e => { if (!searchArea.contains(e.target)) hideSearch(); });
  document.addEventListener('keydown', e => {
    if (e.key === '/' && document.activeElement !== search && !['INPUT','TEXTAREA'].includes(document.activeElement.tagName)) {
      e.preventDefault(); search.focus();
    }
  });
  window.addEventListener('hashchange', () => {
    const id = decodeURIComponent(location.hash.slice(1));
    chooseNode(nodes.has(id) ? id : null, { updateHash: false });
  });

  async function init() {
    try {
      const response = await fetch('./data/msc2020.json', { cache:'force-cache' });
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const data = await response.json();
      if (!Array.isArray(data)) throw new Error('Niepoprawny format danych');
      nodes.set('ROOT', { id:'ROOT',label:'Matematyka',level:0,parent:null,refs:[] });
      for (const n of data) nodes.set(n.id, n);
      for (const id of nodes.keys()) children.set(id, []);
      for (const n of data) if (children.has(n.parent)) children.get(n.parent).push(n.id);
      for (const arr of children.values()) arr.sort((a,b)=>a.localeCompare(b, 'en'));
      searchIndex = data.map(n => ({ id:n.id, code:normalize(n.id),label:normalize(n.label) }));
      byId('mscTotal').textContent = `· ${data.length.toLocaleString('pl-PL')} pozycji`;
      const fragment = decodeURIComponent(location.hash.slice(1));
      selectedId = nodes.has(fragment) ? fragment : '05Cxx';
      render();
    } catch (error) {
      detail.replaceChildren();
      const p = document.createElement('p');
      p.className = 'msc-empty';
      p.textContent = 'Nie udało się wczytać klasyfikacji MSC2020. Sprawdź, czy folder data i plik msc2020.json znajdują się obok atlas.js oraz czy strona działa przez serwer HTTP/PHP.';
      detail.append(p);
      console.error('Atlas MSC2020:', error);
    }
  }
  MathJax.startup.promise.then(init).catch(error => {
    console.error('MathJax:', error);
    init();
  });
})();
