<?php $activePage = 'laboratorium'; ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>Grafy reprezentowalne przez słowa | Adam Drażyk</title>
  <link rel="icon" type="image/png" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <style>
    .graph-board { overflow: hidden; }
    .graph-toolbar {
      display: grid;
      grid-template-columns: auto minmax(0, 1fr) auto;
      align-items: center;
      gap: 16px;
      padding: 16px;
      border-bottom: 1px solid var(--border-color);
    }
    .graph-toolbar label { font-weight: 600; }
    .graph-toolbar #graph-word {
      width: 100%;
      min-width: 0;
      padding: 10px 12px;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      background: var(--surface-color);
      color: var(--text-color);
      font: inherit;
      font-size: 1.15rem;
      box-sizing: border-box;
    }
    .graph-toolbar #graph-word:invalid { border-color: #b91c1c; }
    .graph-toolbar .graph-case-toggle {
      display: flex;
      align-items: center;
      gap: 13px;
      cursor: pointer;
      font-size: inherit;
      font-weight: 600;
    }
    .graph-case-toggle input {
      flex: 0 0 20px;
      width: 20px;
      height: 20px;
      margin: 0;
      accent-color: var(--accent-color);
      cursor: pointer;
    }
    @media (max-width: 740px) {
      .graph-toolbar { grid-template-columns: auto minmax(0, 1fr); gap: 12px; }
      .graph-toolbar .graph-case-toggle { grid-column: 1 / -1; }
    }
    .graph-stats {
      display: grid;
      grid-template-columns: repeat(6, minmax(0, 1fr));
      gap: 1px;
      margin: 0;
      padding: 0;
      border-top: 1px solid var(--border-color);
      background: var(--border-color);
    }
    .graph-stat {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      min-width: 0;
      padding: 12px 8px;
      background: var(--surface-color);
      text-align: center;
      line-height: 1.35;
    }
    .graph-stat dt { color: var(--muted-color); font-size: .95rem; }
    .graph-stat dd {
      margin: 0;
      font-size: 1.3rem;
      font-weight: 600;
      font-variant-numeric: tabular-nums;
      overflow-wrap: anywhere;
    }
    .graph-definitions var { font-style: italic; }
    .graph-stat dt math, .graph-definition dt math {
      font-family: "Latin Modern Math", "STIX Two Math", "Cambria Math", "DejaVu Math TeX Gyre", "Asana Math", math;
      font-size: 1em;
      font-weight: 400;
      font-style: normal;
      font-synthesis: none;
    }
    .graph-definitions { margin-top: 28px; }
    .graph-definitions h2 { margin: 0 0 12px; font-size: 1.35rem; }
    .graph-definitions dl { margin: 0; }
    .graph-definition {
      display: grid;
      grid-template-columns: 5.5rem minmax(0, 1fr);
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--border-color);
      line-height: 1.55;
    }
    .graph-definition:first-child { border-top: 1px solid var(--border-color); }
    .graph-definition dt { font-weight: 400; }
    .graph-definition dd { margin: 0; }
    @media (max-width: 820px) {
      .graph-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
      .graph-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .graph-definition { grid-template-columns: 4rem minmax(0, 1fr); gap: 8px; }
    }
    .graph-viewport {
      position: relative;
      width: 100%;
      height: clamp(460px, 75vh, 900px);
      overflow: hidden;
      cursor: grab;
      user-select: none;
      touch-action: none;
      background-color: var(--surface-color);
      background-image: radial-gradient(circle, #d1d5db 1px, transparent 1px);
      background-size: 20px 20px;
    }
    .graph-world, .graph-edges, .graph-nodes {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }
    .graph-world { transform-origin: 0 0; }
    .graph-edges { width: 100%; height: 100%; overflow: visible; }
    .graph-edge { stroke: #94a3b8; stroke-width: 2; }
    .graph-node {
      position: absolute;
      display: grid;
      place-items: center;
      width: 64px;
      height: 64px;
      box-sizing: border-box;
      transform: translate(-50%, -50%);
      border: 1px solid var(--border-color);
      border-radius: 50%;
      background: var(--surface-color);
      color: var(--text-color);
      font-size: 1.35rem;
      box-shadow: var(--shadow-soft);
      pointer-events: auto;
      cursor: grab;
      touch-action: none;
    }
    .graph-viewport.is-dragging, .graph-viewport.is-dragging .graph-node {
      cursor: grabbing;
    }
    .graph-name {
      position: absolute;
      top: 16px;
      right: 16px;
      z-index: 2;
      display: flex;
      flex-wrap: wrap;
      align-items: stretch;
      justify-content: flex-end;
      gap: .15em 0;
      max-width: calc(100% - 32px);
      max-height: 28%;
      box-sizing: border-box;
      padding: 0px 12px;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      background: var(--surface-color);
      color: var(--accent-color);
      font-size: 1.25rem;
      line-height: 1.35;
      overflow: auto;
      cursor: default;
    }
    .graph-name[hidden] { display: none; }
    .graph-unclassified { font-style: italic; color: var(--muted-color); }
    .graph-name-part > math { align-self: center; }
    .graph-unclassified { padding: 8px 0; }
    .graph-name-part { display: inline-flex; align-items: stretch; }
    .graph-name-token {
      display: inline-flex;
      align-items: center;
      padding: 8px 0;
      border: 0;
      border-radius: 0;
      background: transparent;
      color: inherit;
      font: inherit;
      cursor: pointer;
    }
    .graph-name-token[aria-pressed="true"] { background: #fee2e2; color: #991b1b; }
    @media (hover: hover) {
      .graph-name-token:hover { background: #fff1f2; }
      .graph-name-token[aria-pressed="true"]:hover { background: #fee2e2; }
    }
    .graph-name-token:focus-visible { outline: 2px solid #b91c1c; outline-offset: 2px; }
    .graph-name-operator { margin-inline: .18em; }
    .graph-node.is-highlighted { background: #fee2e2; border-color: #e6a3a3; }
    .graph-name math {
      font-family: "Latin Modern Math", "STIX Two Math", "Cambria Math", "DejaVu Math TeX Gyre", "Asana Math", math;
      font-size: 1em;
      font-weight: 400;
      font-style: normal;
      font-synthesis: none;
    }
    @media (max-width: 740px) {
      .graph-name {
        right: auto;
        left: 50%;
        transform: translateX(-50%);
        width: max-content;
        justify-content: center;
        font-size: 1.1rem;
      }
    }
    .graph-controls {
      position: absolute;
      bottom: 16px;
      left: 16px;
      z-index: 1;
      display: flex;
      gap: 8px;
    }
    .graph-controls .ui-button { min-width: 44px; padding: 8px 12px; }
    .graph-viewport .graph-fullscreen-button {
        position: absolute;
        right: 14px;
        bottom: 14px;
        z-index: 2;
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        padding: 0;
        border: 1px solid #b6c5cb;
        border-radius: 5px;
        color: var(--accent-color);
        background: rgba(255, 255, 255, .95);
        box-shadow: 0 2px 10px rgba(22, 42, 51, .12);
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease;
    }
    .graph-viewport .graph-fullscreen-button:hover {
        background: #eaf2f4;
        border-color: var(--accent-color);
    }
    .graph-viewport .graph-fullscreen-button:focus-visible {
        outline: 2px solid var(--accent-color);
        outline-offset: 3px;
    }
    .graph-viewport .graph-fullscreen-button svg {
        width: 20px;
        height: 20px;
        pointer-events: none;
    }
    .graph-viewport .graph-fullscreen-button .graph-icon-exit { display: none; }
    .graph-viewport .graph-fullscreen-button.is-fullscreen .graph-icon-enter { display: none; }
    .graph-viewport .graph-fullscreen-button.is-fullscreen .graph-icon-exit { display: block; }


    .graph-viewport:fullscreen {
        width: 100vw;
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        max-height: none;
        margin: 0;
        border: 0;
        border-radius: 0;
        background-color: var(--surface-color);
    }
    @media (max-width: 510px) {
        .graph-viewport .graph-fullscreen-button { right: 10px; bottom: 10px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .graph-viewport .graph-fullscreen-button { transition: none; }
    }
  </style>
</head>
<body>
  <?php require dirname(__DIR__, 2) . '/header.php'; ?>
  <main class="site-page site-page--wide">
    <div class="page-heading">
      <div>
        <p class="page-eyebrow">KOMBINATORYKA NA SŁOWACH</p>
        <h1>Grafy reprezentowalne przez słowa</h1>
        <p class="page-intro">Interaktywna wizualizacja grafów reprezentowalnych przez słowa.</p>
      </div>
    </div>
    <section class="graph-board surface-card" aria-label="Wizualizacja grafu">
      <div class="graph-toolbar">
        <label for="graph-word">Słowo:</label>
        <input
          type="text"
          id="graph-word"
          placeholder="Wprowadź słowo"
          pattern="\S*"
          title="Wprowadź słowo bez białych znaków"
          autocomplete="off"
          autocapitalize="none"
          autocorrect="off"
          spellcheck="false"
        >
        <label class="graph-case-toggle" for="graph-case-sensitive">
          <input type="checkbox" id="graph-case-sensitive">
          <span>Rozróżniaj wielkość liter</span>
        </label>
      </div>
      <div class="graph-viewport" id="graph-viewport">
        <div class="graph-world" id="graph-world">
          <svg class="graph-edges" id="graph-edges" aria-hidden="true"></svg>
          <div class="graph-nodes" id="graph-nodes"></div>
        </div>
        <div class="graph-name" id="graph-name" role="group" aria-label="Rozpoznana postać grafu" hidden></div>
        <div class="graph-controls" id="graph-controls">
          <button type="button" class="ui-button" id="graph-zoom-out" aria-label="Oddal graf">−</button>
          <button type="button" class="ui-button" id="graph-zoom-in" aria-label="Przybliż graf">+</button>
        </div>
        <button type="button" id="graph-fullscreen" class="graph-fullscreen-button"
                title="Pełny ekran planszy" aria-label="Włącz pełny ekran planszy" aria-pressed="false">
          <svg class="graph-icon-enter" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M8 3H3v5M16 3h5v5M3 16v5h5M21 16v5h-5"/>
          </svg>
          <svg class="graph-icon-exit" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 9h6V3M21 9h-6V3M3 15h6v6M21 15h-6v6"/>
          </svg>
        </button>
      </div>
      <dl class="graph-stats" aria-label="Statystyki grafu i reprezentacji słownej" aria-live="polite">
        <div class="graph-stat" title="Rząd grafu – liczba wierzchołków"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo></math></dt><dd id="stat-order">—</dd></div>
        <div class="graph-stat" title="Rozmiar grafu – liczba krawędzi"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">‖</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">‖</mo></math></dt><dd id="stat-size">—</dd></div>
        <div class="graph-stat" title="Minimalny stopień wierzchołka"><dt><math><mi>δ</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">(</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">)</mo></math></dt><dd id="stat-min-degree">—</dd></div>
        <div class="graph-stat" title="Maksymalny stopień wierzchołka"><dt><math><mi mathvariant="normal">Δ</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">(</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">)</mo></math></dt><dd id="stat-max-degree">—</dd></div>
        <div class="graph-stat" title="Długość słowa"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo><mi>w</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo></math></dt><dd id="stat-word-length">—</dd></div>
        <div class="graph-stat" title="Krotność wystąpień każdego symbolu w słowie jednorodnym"><dt><math><mi>k</mi></math></dt><dd id="stat-uniformity">—</dd></div>
      </dl>
    </section>
    <section class="graph-definitions" aria-label="Oznaczenia i definicje">
      <dl>
        <div class="graph-definition"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo></math></dt><dd>Rząd grafu – liczba jego wierzchołków.</dd></div>
        <div class="graph-definition"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">‖</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">‖</mo></math></dt><dd>Rozmiar grafu – liczba jego krawędzi.</dd></div>
        <div class="graph-definition"><dt><math><mi>δ</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">(</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">)</mo></math></dt><dd>Minimalny stopień wierzchołka grafu <var>G</var>.</dd></div>
        <div class="graph-definition"><dt><math><mi mathvariant="normal">Δ</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">(</mo><mi>G</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">)</mo></math></dt><dd>Maksymalny stopień wierzchołka grafu <var>G</var>.</dd></div>
        <div class="graph-definition"><dt><math><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo><mi>w</mi><mo fence="true" stretchy="false" lspace="0em" rspace="0em">|</mo></math></dt><dd>Długość słowa <var>w</var>.</dd></div>
        <div class="graph-definition"><dt><math><mi>k</mi></math></dt><dd>Wspólna krotność wystąpień symboli w niepustym słowie <var>w</var>.</dd></div>
      </dl>
    </section>
  </main>
  <script>
  (() => {
    'use strict';

    const viewport = document.getElementById('graph-viewport');
    const world = document.getElementById('graph-world');
    const edgeLayer = document.getElementById('graph-edges');
    const nodeLayer = document.getElementById('graph-nodes');
    const controls = document.getElementById('graph-controls');
    const graphName = document.getElementById('graph-name');
    const zoomOut = document.getElementById('graph-zoom-out');
    const zoomIn = document.getElementById('graph-zoom-in');
    const fullscreenButton = document.getElementById('graph-fullscreen');
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const MIN_ZOOM = 0.5;
    const MAX_ZOOM = 3;
    const GRID_SIZE = 20;
    const NODE_DIAMETER = 64;
    const NODE_GAP = 16;
    const VIEW_PADDING = 16;

    let offset = { x: 0, y: 0 };
    let zoom = 1;
    let minZoom = MIN_ZOOM;
    let drag = null;
    const touches = new Map();
    let pinch = null;
    let layoutSaveTimer = null;
    let viewportWidth = viewport.clientWidth;
    let viewportHeight = viewport.clientHeight;

    let nodes = [];

    let edges = [];
    const nodeElements = new Map();
    const edgeElements = new Map();
    let selectedClassification = null;

    function alternates(word, x, y) {
      let previous = null;
      for (const symbol of word) {
        if (symbol !== x && symbol !== y) continue;
        if (symbol === previous) return false;
        previous = symbol;
      }
      return true;
    }

    function wordToGraph(word) {
      const vertices = [...new Set(word)];
      const graphEdges = [];
      for (let i = 0; i < vertices.length; i++) {
        for (let j = i + 1; j < vertices.length; j++) {
          const x = vertices[i];
          const y = vertices[j];
          if (alternates(word, x, y)) {
            graphEdges.push({
              id: `e-${i}-${j}`,
              sourceId: x,
              targetId: y
            });
          }
        }
      }
      return { vertices, edges: graphEdges };
    }

    function classifyGraph(graph) {
      if (!graph.vertices.length) return null;
      const limit = Symbol('classification-limit');
      const deadline = performance.now() + 80;
      let steps = 0;
      const tick = () => {
        if (++steps > 400000 || (steps % 256 === 0 && performance.now() > deadline)) throw limit;
      };
      const adj = new Map(graph.vertices.map(v => [v, new Set()]));
      for (const { sourceId, targetId } of graph.edges) {
        adj.get(sourceId).add(targetId);
        adj.get(targetId).add(sourceId);
      }
      const atom = (name, indices, vertices) => ({ type: 'atom', name, indices, vertices });

      function components(vertices, complement = false) {
        const remaining = new Set(vertices);
        const result = [];
        while (remaining.size) {
          const first = remaining.values().next().value;
          remaining.delete(first);
          const queue = [first];
          for (let i = 0; i < queue.length; i++) {
            const neighbors = adj.get(queue[i]);
            for (const v of complement ? remaining : neighbors) {
              tick();
              if (complement ? neighbors.has(v) : !remaining.has(v)) continue;
              remaining.delete(v);
              queue.push(v);
            }
          }
          result.push(queue);
        }
        return result;
      }

      function degrees(vertices) {
        const allowed = new Set(vertices);
        return vertices.map(v => {
          let degree = 0;
          for (const u of adj.get(v)) {
            tick();
            if (allowed.has(u)) degree++;
          }
          return degree;
        });
      }

      function isPetersen(vertices, ds) {
        if (vertices.length !== 10 || !ds.every(d => d === 3)) return false;
        const allowed = new Set(vertices);
        for (let i = 0; i < vertices.length; i++) {
          const neighbors = adj.get(vertices[i]);
          for (let j = i + 1; j < vertices.length; j++) {
            const other = adj.get(vertices[j]);
            let common = 0;
            for (const v of neighbors) {
              tick();
              if (allowed.has(v) && other.has(v)) common++;
            }
            if (common !== (neighbors.has(vertices[j]) ? 0 : 1)) return false;
          }
        }
        return true;
      }

      function cubeDimension(vertices, ds) {
        const k = Math.log2(vertices.length);
        if (!Number.isInteger(k) || k < 3 || !ds.every(d => d === k)) return null;
        const allowed = new Set(vertices);
        const local = new Map(vertices.map(v => {
          const neighbors = [];
          for (const u of adj.get(v)) {
            tick();
            if (allowed.has(u)) neighbors.push(u);
          }
          return [v, neighbors];
        }));
        function distances(start) {
          const dist = new Map([[start, 0]]);
          const queue = [start];
          for (let i = 0; i < queue.length; i++) {
            const v = queue[i];
            for (const u of local.get(v)) {
              tick();
              if (dist.has(u)) continue;
              dist.set(u, dist.get(v) + 1);
              queue.push(u);
            }
          }
          return dist;
        }
        const root = vertices[0];
        const base = distances(root);
        const labels = new Map(vertices.map(v => [v, '']));
        for (const neighbor of local.get(root)) {
          const dist = distances(neighbor);
          for (const v of vertices) {
            tick();
            const difference = dist.get(v) - base.get(v);
            if (difference !== -1 && difference !== 1) return null;
            labels.set(v, labels.get(v) + (difference === -1 ? '1' : '0'));
          }
        }
        if (new Set(labels.values()).size !== vertices.length) return null;
        for (const v of vertices) {
          const a = labels.get(v);
          for (const u of local.get(v)) {
            tick();
            const b = labels.get(u);
            let difference = 0;
            for (let i = 0; i < k; i++) {
              if (a[i] !== b[i] && ++difference > 1) return null;
            }
            if (difference !== 1) return null;
          }
        }
        return k;
      }

      function articulation(vertices) {
        const allowed = new Set(vertices);
        const discovered = new Map();
        const low = new Map();
        let time = 0;
        const root = vertices[0];
        const stack = [];
        function push(v, parent) {
          discovered.set(v, ++time);
          low.set(v, time);
          stack.push({ v, parent, next: adj.get(v).values(), children: 0 });
        }
        push(root, null);
        while (stack.length) {
          tick();
          const frame = stack[stack.length - 1];
          const next = frame.next.next();
          if (!next.done) {
            const u = next.value;
            if (!allowed.has(u) || u === frame.parent) continue;
            if (!discovered.has(u)) {
              frame.children++;
              push(u, frame.v);
            } else {
              low.set(frame.v, Math.min(low.get(frame.v), discovered.get(u)));
            }
          } else {
            stack.pop();
            if (frame.parent === null) {
              if (frame.children > 1) return frame.v;
            } else {
              const parent = stack[stack.length - 1];
              if (parent.parent !== null && low.get(frame.v) >= discovered.get(parent.v)) return parent.v;
              low.set(parent.v, Math.min(low.get(parent.v), low.get(frame.v)));
            }
          }
        }
        return null;
      }

      function glued(vertices, separator, groups, depth) {
        const parts = groups.map(group => classify([...separator, ...group], depth + 1));
        if (parts.some(part => !part)) return null;
        return { type: 'glue', separator, parts, vertices };
      }

      function classify(vertices, depth = 0) {
        if (depth > 32) throw limit;
        const n = vertices.length;
        const ds = degrees(vertices);
        if (ds.every(d => d === n - 1)) return atom('K', [n], vertices);
        const groups = components(vertices);
        if (groups.length > 1) {
          const parts = groups.map(group => classify(group, depth + 1));
          return parts.every(Boolean) ? { type: 'union', parts, vertices } : null;
        }
        if (ds.every(d => d === 2)) return atom('C', [n], vertices);
        if (ds.filter(d => d === 1).length === 2 && ds.every(d => d === 1 || d === 2)) return atom('P', [n], vertices);

        if (isPetersen(vertices, ds)) return atom('P', [], vertices);
        const dimension = cubeDimension(vertices, ds);
        if (dimension !== null) return atom('Q', [dimension], vertices);

        const co = components(vertices, true);
        if (co.length > 1 && co.every(group => degrees(group).every(d => d === 0))) {
          return atom('K', co.map(group => group.length).sort((a, b) => a - b), vertices);
        }

        const universal = vertices.filter((v, i) => ds[i] === n - 1);
        if (universal.length >= 2 && universal.length < n) {
          const common = new Set(universal);
          const rest = components(vertices.filter(v => !common.has(v)));
          if (rest.length > 1 && rest.every(group => degrees(group).every(d => d === group.length - 1))) {
            return glued(vertices, universal, rest, depth);
          }
        }

        const cut = articulation(vertices);
        if (cut !== null) {
          const separated = components(vertices.filter(v => v !== cut));
          const result = glued(vertices, [cut], separated, depth);
          if (result) return result;
        }

        if (co.length > 1) {
          const singles = co.filter(group => group.length === 1).flat();
          const groups = co.filter(group => group.length > 1);
          if (singles.length) groups.push(singles);
          const parts = groups.map(group => classify(group, depth + 1));
          if (parts.every(Boolean)) return { type: 'join', parts, vertices };
        }

        if (n <= 40) {
          function search(separator, start, target) {
            if (separator.length === target) {
              const common = new Set(separator);
              const rest = components(vertices.filter(v => !common.has(v)));
              return rest.length > 1 ? glued(vertices, separator, rest, depth) : null;
            }
            for (let i = start; i <= n - (target - separator.length); i++) {
              tick();
              const v = vertices[i];
              if (!separator.every(u => adj.get(u).has(v))) continue;
              const result = search([...separator, v], i + 1, target);
              if (result) return result;
            }
            return null;
          }
          for (let size = 2; size <= Math.min(4, n - 2); size++) {
            const result = search([], 0, size);
            if (result) return result;
          }
        }
        return null;
      }
      try {
        return classify(graph.vertices);
      } catch (error) {
        if (error === limit) return null;
        throw error;
      }
    }

    function classificationTokens(tree) {
      const tokens = [];
      const atomKey = part => part.type === 'atom' ? `${part.name}:${part.indices.join(',')}` : null;
      function emit(part, nested = false, groupedVertices = part.vertices) {
        if (part.type === 'atom') {
          tokens.push({ type: 'atom', name: part.name, indices: part.indices, vertices: groupedVertices });
          return;
        }
        if (nested) tokens.push({ type: 'operator', text: '(' });
        let parts = part.parts.map(item => ({ item, count: 1, vertices: item.vertices }));
        if (part.type === 'union') {
          const grouped = new Map();
          parts = [];
          for (const item of part.parts) {
            const key = atomKey(item);
            if (key && grouped.has(key)) {
              const entry = grouped.get(key);
              entry.count++;
              entry.vertices.push(...item.vertices);
            }
            else {
              const entry = { item, count: 1, vertices: [...item.vertices] };
              parts.push(entry);
              if (key) grouped.set(key, entry);
            }
          }
        }
        parts.sort((a, b) => b.item.vertices.length - a.item.vertices.length);
        parts.forEach(({ item, count, vertices }, i) => {
          if (i) tokens.push(part.type === 'glue'
            ? { type: 'glue', size: part.separator.length, separator: part.separator }
            : { type: 'operator', text: part.type === 'join' ? '∨' : '⊔' });
          if (count > 1) tokens.push({ type: 'number', text: String(count) });
          emit(item, true, vertices);
        });
        if (nested) tokens.push({ type: 'operator', text: ')' });
      }
      emit(tree);
      return tokens;
    }

    function highlightClassification(button, vertices) {
      const next = selectedClassification === button ? null : button;
      if (selectedClassification) selectedClassification.setAttribute('aria-pressed', 'false');
      selectedClassification = next;
      if (next) next.setAttribute('aria-pressed', 'true');
      const highlighted = new Set(next ? vertices : []);
      for (const [id, node] of nodeElements) {
        node.classList.toggle('is-highlighted', highlighted.has(id));
      }
    }

    function updateClassification(graph, valid) {
      highlightClassification(null, []);
      graphName.replaceChildren();
      graphName.hidden = !valid || !graph.vertices.length;
      graphName.removeAttribute('title');
      graphName.removeAttribute('aria-label');
      if (graphName.hidden) return;
      const tree = classifyGraph(graph);
      const tokens = tree ? classificationTokens(tree) : [];
      if (!tree || tokens.length > 48 || tokens.some(token => token.indices?.length > 20)) {
        const label = document.createElement('span');
        label.className = 'graph-unclassified';
        label.textContent = 'rosochaty';
        graphName.append(label);
        graphName.title = 'Nie rozpoznano prostego opisu grafu w przyjętym zakresie obliczeń.';
        return;
      }
      const ns = 'http://www.w3.org/1998/Math/MathML';
      function element(tag, text, ...children) {
        const node = document.createElementNS(ns, tag);
        if (text !== null) node.textContent = text;
        node.append(...children);
        return node;
      }
      function subscript(name, indices) {
        if (!indices.length) return element('mi', name);
        const sub = element('mrow', null);
        indices.forEach((value, i) => {
          if (i) sub.append(element('mo', ','));
          sub.append(element('mn', String(value)));
        });
        return element('msub', null, element('mi', name), sub);
      }
      const accessible = [];
      const separators = [];
      let pending = [];
      let coefficient = null;
      function flush() {
        if (!pending.length) return;
        const part = document.createElement('span');
        part.className = 'graph-name-part';
        part.append(...pending);
        graphName.append(part);
        pending = [];
      }
      function clickable(math, label, vertices) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'graph-name-token';
        button.setAttribute('aria-label', label);
        button.setAttribute('aria-pressed', 'false');
        button.title = `${label}: ${vertices.map(v => JSON.stringify(v)).join(', ')}`;
        button.append(math);
        button.addEventListener('click', () => highlightClassification(button, vertices));
        return button;
      }
      for (const token of tokens) {
        if (token.type === 'number') {
          coefficient = token.text;
          accessible.push(token.text);
          continue;
        }
        if (token.type === 'atom') {
          const name = token.indices.length ? `${token.name}_${token.indices.join(',')}` : token.name;
          const math = element('math', null);
          if (coefficient !== null) math.append(element('mn', coefficient));
          math.append(subscript(token.name, token.indices));
          const label = coefficient === null ? name : `${coefficient} ${name}`;
          pending.push(clickable(math, label, token.vertices));
          coefficient = null;
          accessible.push(name);
        } else if (token.type === 'glue') {
          flush();
          const math = element('math', null, element('msub', null, element('mo', '⊕'), subscript('K', [token.size])));
          const button = clickable(math, `Wspólna klika K_${token.size}`, token.separator);
          button.classList.add('graph-name-operator');
          pending.push(button);
          accessible.push(`⊕_(K_${token.size})`);
          separators.push(token.separator.map(v => JSON.stringify(v)).join(', '));
        } else {
          const isBreak = ['∨', '⊔'].includes(token.text);
          if (isBreak) flush();
          const math = element('math', null, element('mo', token.text));
          if (isBreak) math.classList.add('graph-name-operator');
          pending.push(math);
          accessible.push(token.text);
        }
      }
      flush();
      graphName.setAttribute('aria-label', accessible.join(' '));
      graphName.title = separators.length
        ? `Opis dekompozycji; kolejno wspólne kliki: ${separators.join(' / ')}. Sam zapis nie zawsze określa graf jednoznacznie.`
        : 'Rozpoznana postać grafu';
    }

    function graphStatistics(word, graph) {
      const n = graph.vertices.length;
      const m = graph.edges.length;
      const degrees = new Map(graph.vertices.map(symbol => [symbol, 0]));
      const counts = new Map(graph.vertices.map(symbol => [symbol, 0]));

      for (const edge of graph.edges) {
        degrees.set(edge.sourceId, degrees.get(edge.sourceId) + 1);
        degrees.set(edge.targetId, degrees.get(edge.targetId) + 1);
      }

      let length = 0;
      for (const symbol of word) {
        counts.set(symbol, counts.get(symbol) + 1);
        length++;
      }

      let minDegree = Infinity;
      let maxDegree = 0;
      let minCount = Infinity;
      let maxCount = 0;

      for (const degree of degrees.values()) {
        minDegree = Math.min(minDegree, degree);
        maxDegree = Math.max(maxDegree, degree);
      }

      for (const count of counts.values()) {
        minCount = Math.min(minCount, count);
        maxCount = Math.max(maxCount, count);
      }

      return {
        'order': n,
        'size': m,
        'min-degree': n ? minDegree : '—',
        'max-degree': n ? maxDegree : '—',
        'word-length': length,
        'uniformity': n && minCount === maxCount ? maxCount : '—'
      };
    }

    function updateStatistics(word, graph, valid) {
      const statistics = graphStatistics(word, graph);
      for (const [key, value] of Object.entries(statistics)) {
        document.getElementById(`stat-${key}`).textContent = valid ? value : '—';
      }
    }

    function circularLayout(vertices, radius) {
      const n = vertices.length;
      return vertices.map((symbol, i) => {
        const angle = 2 * Math.PI * i / n - Math.PI / 2;
        return {
          id: symbol,
          label: symbol,
          x: n === 1 ? 0 : radius * Math.cos(angle),
          y: n === 1 ? 0 : radius * Math.sin(angle)
        };
      });
    }

    function minimumRadius(n) {
      if (n < 2) return 0;
      return (NODE_DIAMETER + NODE_GAP) / (2 * Math.sin(Math.PI / n));
    }

    function updateView() {
      world.style.transform = `translate(${offset.x}px, ${offset.y}px) scale(${zoom})`;
      viewport.style.backgroundPosition = `${offset.x}px ${offset.y}px`;
      viewport.style.backgroundSize = `${GRID_SIZE * zoom}px ${GRID_SIZE * zoom}px`;
      zoomOut.disabled = zoom <= minZoom;
      zoomIn.disabled = zoom >= MAX_ZOOM;
    }

    function updateGeometry() {
      for (const node of nodes) {
        const element = nodeElements.get(node.id);
        element.style.left = `${node.x}px`;
        element.style.top = `${node.y}px`;
      }
      for (const edge of edges) {
        const source = nodes.find(node => node.id === edge.sourceId);
        const target = nodes.find(node => node.id === edge.targetId);
        const line = edgeElements.get(edge.id);
        if (!source || !target || !line) continue;
        line.setAttribute('x1', source.x);
        line.setAttribute('y1', source.y);
        line.setAttribute('x2', target.x);
        line.setAttribute('y2', target.y);
      }
    }

    function setGraph(newNodes, newEdges) {
      cancelGesture();
      nodes = newNodes.map(node => ({ ...node }));
      edges = newEdges.map(edge => ({ ...edge }));
      nodeLayer.replaceChildren();
      edgeLayer.replaceChildren();
      nodeElements.clear();
      edgeElements.clear();

      for (const edge of edges) {
        if (!nodes.some(node => node.id === edge.sourceId) ||
            !nodes.some(node => node.id === edge.targetId)) continue;
        const line = document.createElementNS(SVG_NS, 'line');
        line.setAttribute('class', 'graph-edge');
        edgeLayer.append(line);
        edgeElements.set(edge.id, line);
      }
      for (const node of nodes) {
        const element = document.createElement('div');
        element.className = 'graph-node';
        element.dataset.nodeId = node.id;
        element.textContent = node.label;
        nodeLayer.append(element);
        nodeElements.set(node.id, element);
      }
      updateGeometry();
    }

    function isFullscreen() {
      return document.fullscreenElement === viewport;
    }

    function pinchGeometry() {
      const [a, b] = touches.values();
      const rect = viewport.getBoundingClientRect();
      return {
        x: (a.x + b.x) / 2 - rect.left,
        y: (a.y + b.y) / 2 - rect.top,
        distance: Math.hypot(a.x - b.x, a.y - b.y)
      };
    }

    viewport.addEventListener('pointerdown', event => {
      if (event.button !== 0 || controls.contains(event.target) ||
          fullscreenButton.contains(event.target) || graphName.contains(event.target)) return;
      if (event.pointerType === 'touch' && isFullscreen()) {
        if (drag && !touches.has(drag.pointerId)) return;
        if (touches.size >= 2) return;
        touches.set(event.pointerId, { x: event.clientX, y: event.clientY });
        viewport.setPointerCapture(event.pointerId);
        if (touches.size === 2) {
          drag = null;
          pinch = pinchGeometry();
          viewport.classList.add('is-dragging');
          return;
        }
      } else if (drag || touches.size) return;
      const nodeElement = event.target.closest('.graph-node');
      drag = {
        pointerId: event.pointerId,
        nodeId: nodeElement ? nodeElement.dataset.nodeId : null,
        x: event.clientX,
        y: event.clientY
      };
      viewport.setPointerCapture(event.pointerId);
      viewport.classList.add('is-dragging');
    });

    viewport.addEventListener('pointermove', event => {
      if (!viewport.hasPointerCapture(event.pointerId)) return;
      if (touches.has(event.pointerId)) {
        touches.set(event.pointerId, { x: event.clientX, y: event.clientY });
        if (pinch && touches.size === 2) {
          const next = pinchGeometry();
          const factor = pinch.distance > 0 && next.distance > 0
            ? next.distance / pinch.distance : 1;
          offset.x += next.x - pinch.x;
          offset.y += next.y - pinch.y;
          zoomAt(next.x, next.y, zoom * factor);
          pinch = next;
          return;
        }
      }
      if (!drag || drag.pointerId !== event.pointerId) return;
      const dx = event.clientX - drag.x;
      const dy = event.clientY - drag.y;
      drag.x = event.clientX;
      drag.y = event.clientY;

      if (drag.nodeId === null) {
        offset.x += dx;
        offset.y += dy;
        updateView();
      } else {
        const node = nodes.find(node => node.id === drag.nodeId);
        if (!node) return;
        node.x += dx / zoom;
        node.y += dy / zoom;
        updateGeometry();
      }
    });

    function cancelGesture() {
      const ids = new Set(touches.keys());
      if (drag) ids.add(drag.pointerId);
      touches.clear();
      pinch = null;
      drag = null;
      viewport.classList.remove('is-dragging');
      for (const id of ids) {
        if (viewport.hasPointerCapture(id)) viewport.releasePointerCapture(id);
      }
    }

    function finishDrag(pointerId) {
      if (touches.has(pointerId)) {
        touches.delete(pointerId);
        if (pinch) {
          pinch = null;
          const remaining = touches.entries().next().value;
          drag = remaining ? {
            pointerId: remaining[0], nodeId: null,
            x: remaining[1].x, y: remaining[1].y
          } : null;
        } else if (drag?.pointerId === pointerId) drag = null;
      } else if (drag?.pointerId === pointerId) {
        drag = null;
      } else return;
      if (!drag && !pinch) viewport.classList.remove('is-dragging');
      if (viewport.hasPointerCapture(pointerId)) viewport.releasePointerCapture(pointerId);
      saveLayout();
    }
    for (const type of ['pointerup', 'pointercancel', 'lostpointercapture']) {
      viewport.addEventListener(type, event => finishDrag(event.pointerId));
    }

    function zoomAt(x, y, requestedZoom) {
      const nextZoom = Math.min(MAX_ZOOM, Math.max(minZoom, requestedZoom));
      const ratio = nextZoom / zoom;
      offset = {
        x: x - (x - offset.x) * ratio,
        y: y - (y - offset.y) * ratio
      };
      zoom = nextZoom;
      updateView();
    }

    function zoomAtCenter(direction) {
      const rect = viewport.getBoundingClientRect();
      zoomAt(rect.width / 2, rect.height / 2, zoom + direction * 0.25);
      saveLayout();
    }
    zoomOut.addEventListener('click', () => zoomAtCenter(-1));
    zoomIn.addEventListener('click', () => zoomAtCenter(1));

    viewport.addEventListener('wheel', event => {
      if (!isFullscreen() || graphName.contains(event.target)) return;
      event.preventDefault();
      if (pinch) return;
      const rect = viewport.getBoundingClientRect();
      const unit = event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? rect.height : 1;
      const factor = Math.exp(-event.deltaY * unit * 0.005);
      zoomAt(event.clientX - rect.left, event.clientY - rect.top, zoom * factor);
      clearTimeout(layoutSaveTimer);
      layoutSaveTimer = setTimeout(saveLayout, 150);
    }, { passive: false });

    function resizeViewport() {
      const width = viewport.clientWidth;
      const height = viewport.clientHeight;
      if (width <= 0 || height <= 0) return;
      if (width === viewportWidth && height === viewportHeight) return;

      cancelGesture();
      offset.x += (width - viewportWidth) / 2;
      offset.y += (height - viewportHeight) / 2;
      viewportWidth = width;
      viewportHeight = height;
      updateView();
    }

    fullscreenButton.addEventListener('click', async () => {
      try {
        if (document.fullscreenElement === viewport) {
          await document.exitFullscreen();
        } else if (viewport.requestFullscreen) {
          await viewport.requestFullscreen();
        } else {
          window.alert('Ta przeglądarka nie obsługuje pełnego ekranu dla planszy.');
        }
      } catch (error) {
        console.error('Nie udało się przełączyć pełnego ekranu:', error);
        window.alert('Nie udało się włączyć pełnego ekranu. Sprawdź uprawnienia przeglądarki.');
      }
    });

    document.addEventListener('fullscreenchange', () => {
      cancelGesture();
      const fullscreen = isFullscreen();
      const label = fullscreen ? 'Wyłącz pełny ekran planszy' : 'Włącz pełny ekran planszy';
      fullscreenButton.classList.toggle('is-fullscreen', fullscreen);
      fullscreenButton.setAttribute('aria-pressed', String(fullscreen));
      fullscreenButton.setAttribute('aria-label', label);
      fullscreenButton.title = label;
      requestAnimationFrame(resizeViewport);
    });

    window.addEventListener('resize', resizeViewport);
    if ('ResizeObserver' in window) {
      new ResizeObserver(resizeViewport).observe(viewport);
    }

    const wordInput = document.getElementById('graph-word');
    const caseSensitive = document.getElementById('graph-case-sensitive');
    const WORD_STORAGE_KEY = 'adamdrazyk.grafy.word';
    const CASE_STORAGE_KEY = 'adamdrazyk.grafy.caseSensitive';
    const LAYOUT_STORAGE_KEY = 'adamdrazyk.grafy.layout';

    function saveLayout() {
      clearTimeout(layoutSaveTimer);
      layoutSaveTimer = null;
      if (!wordInput.validity.valid || !nodes.length) return;
      try {
        localStorage.setItem(LAYOUT_STORAGE_KEY, JSON.stringify({
          word: wordInput.value,
          caseSensitive: caseSensitive.checked,
          positions: nodes.map(({ id, x, y }) => ({ id, x, y })),
          zoom,
          offset: {
            x: offset.x - viewportWidth / 2,
            y: offset.y - viewportHeight / 2
          }
        }));
      } catch {
      }
    }

    function restoreLayout() {
      try {
        const saved = JSON.parse(localStorage.getItem(LAYOUT_STORAGE_KEY));
        if (!saved || saved.word !== wordInput.value ||
            saved.caseSensitive !== caseSensitive.checked ||
            !Array.isArray(saved.positions) || saved.positions.length !== nodes.length ||
            !Number.isFinite(saved.zoom) || saved.zoom <= 0 || saved.zoom > MAX_ZOOM ||
            !Number.isFinite(saved.offset?.x) || !Number.isFinite(saved.offset?.y)) return;
        const positions = new Map(saved.positions.map(p => [p.id, p]));
        if (positions.size !== nodes.length || nodes.some(node => {
          const p = positions.get(node.id);
          return !p || !Number.isFinite(p.x) || !Number.isFinite(p.y);
        })) return;
        for (const node of nodes) {
          const { x, y } = positions.get(node.id);
          node.x = x;
          node.y = y;
        }
        zoom = saved.zoom;
        minZoom = Math.min(minZoom, zoom);
        offset = {
          x: viewportWidth / 2 + saved.offset.x,
          y: viewportHeight / 2 + saved.offset.y
        };
        updateGeometry();
        updateView();
      } catch {
      }
    }

    function discardLayout() {
      clearTimeout(layoutSaveTimer);
      layoutSaveTimer = null;
      try {
        localStorage.removeItem(LAYOUT_STORAGE_KEY);
      } catch {
      }
    }

    function generateGraph(word, valid = true) {
      const graph = wordToGraph(word);
      const n = graph.vertices.length;
      updateClassification(graph, valid);
      const width = viewport.clientWidth;
      const height = viewport.clientHeight;
      viewportWidth = width;
      viewportHeight = height;

      const availableRadius = Math.max(
        1,
        Math.min(width / 2 - VIEW_PADDING, height / 2 - Math.max(VIEW_PADDING, graphName.hidden ? 0 : graphName.offsetHeight + 24))
      );

      const radius = n < 2 ? 0 : Math.max(
        availableRadius - NODE_DIAMETER / 2,
        minimumRadius(n)
      );

      const graphNodes = circularLayout(graph.vertices, radius);

      offset = {
        x: width / 2,
        y: height / 2
      };

      zoom = Math.min(1, availableRadius / (radius + NODE_DIAMETER / 2));
      minZoom = Math.min(MIN_ZOOM, zoom);

      setGraph(graphNodes, graph.edges);
      updateView();
      updateStatistics(word, graph, valid);
    }

    function refreshGraph() {
      const valid = wordInput.validity.valid;
      const word = caseSensitive.checked ? wordInput.value : wordInput.value.toUpperCase();
      generateGraph(valid ? word : '', valid);
    }

    try {
      wordInput.value = localStorage.getItem(WORD_STORAGE_KEY) ?? '';
      caseSensitive.checked = localStorage.getItem(CASE_STORAGE_KEY) === 'true';
    } catch {
      wordInput.value = '';
      caseSensitive.checked = false;
    }

    wordInput.addEventListener('input', () => {
      discardLayout();
      try {
        localStorage.setItem(WORD_STORAGE_KEY, wordInput.value);
      } catch {
      }
      refreshGraph();
    });

    caseSensitive.addEventListener('change', () => {
      discardLayout();
      try {
        localStorage.setItem(CASE_STORAGE_KEY, String(caseSensitive.checked));
      } catch {
      }
      refreshGraph();
    });

    refreshGraph();
    restoreLayout();
    window.addEventListener('pagehide', saveLayout);
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'hidden') saveLayout();
    });
  })();
  </script>
</body>
</html>
