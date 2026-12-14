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
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 16px;
      border-bottom: 1px solid var(--border-color);
    }
    .graph-toolbar label { font-weight: 600; }
    .graph-toolbar input {
      flex: 1;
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
    .graph-toolbar input:invalid { border-color: #b91c1c; }
    .graph-stats {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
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
    .graph-stats var, .graph-definitions var { font-style: italic; }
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
    .graph-definition dt { font-weight: 600; }
    .graph-definition dd { margin: 0; }
    .graph-definition-note { margin: 12px 0 0; color: var(--muted-color); font-size: .95rem; }
    @media (max-width: 820px) {
      .graph-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
      .graph-stat:last-child { grid-column: span 2; }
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
    .graph-controls {
      position: absolute;
      bottom: 16px;
      left: 16px;
      z-index: 1;
      display: flex;
      gap: 8px;
    }
    .graph-controls .ui-button { min-width: 44px; padding: 8px 12px; }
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
          spellcheck="false"
        >
      </div>
      <div class="graph-viewport" id="graph-viewport">
        <div class="graph-world" id="graph-world">
          <svg class="graph-edges" id="graph-edges" aria-hidden="true"></svg>
          <div class="graph-nodes" id="graph-nodes"></div>
        </div>
        <div class="graph-controls" id="graph-controls">
          <button type="button" class="ui-button" id="graph-zoom-out" aria-label="Oddal graf">−</button>
          <button type="button" class="ui-button" id="graph-zoom-in" aria-label="Przybliż graf">+</button>
        </div>
      </div>
      <dl class="graph-stats" aria-label="Statystyki grafu i reprezentacji słownej" aria-live="polite">
        <div class="graph-stat" title="Rząd grafu — liczba wierzchołków"><dt>|<var>G</var>|</dt><dd id="stat-order">—</dd></div>
        <div class="graph-stat" title="Rozmiar grafu — liczba krawędzi"><dt>‖<var>G</var>‖</dt><dd id="stat-size">—</dd></div>
        <div class="graph-stat" title="Minimalny stopień wierzchołka"><dt><var>δ</var>(<var>G</var>)</dt><dd id="stat-min-degree">—</dd></div>
        <div class="graph-stat" title="Maksymalny stopień wierzchołka"><dt><var>Δ</var>(<var>G</var>)</dt><dd id="stat-max-degree">—</dd></div>
        <div class="graph-stat" title="Długość słowa"><dt>|<var>w</var>|</dt><dd id="stat-word-length">—</dd></div>
        <div class="graph-stat" title="Krotność wystąpień każdego symbolu w słowie jednorodnym"><dt><var>k</var></dt><dd id="stat-uniformity">—</dd></div>
        <div class="graph-stat" title="Liczba reprezentacji grafu — wartość dokładna lub przedział ograniczeń"><dt><var>R</var>(<var>G</var>)</dt><dd id="stat-representation">—</dd></div>
      </dl>
    </section>
    <section class="graph-definitions" aria-labelledby="graph-definitions-heading">
      <h2 id="graph-definitions-heading">Oznaczenia i definicje</h2>
      <p>Niech <var>w</var> będzie słowem, a <var>G</var> = (<var>V</var>, <var>E</var>) grafem przez nie reprezentowanym.</p>
      <dl>
        <div class="graph-definition"><dt>|<var>G</var>|</dt><dd>Rząd grafu — liczba jego wierzchołków, czyli liczba różnych symboli występujących w słowie <var>w</var>.</dd></div>
        <div class="graph-definition"><dt>‖<var>G</var>‖</dt><dd>Rozmiar grafu — liczba jego krawędzi, czyli liczba nieuporządkowanych par różnych symboli alternujących w słowie <var>w</var>.</dd></div>
        <div class="graph-definition"><dt><var>δ</var>(<var>G</var>)</dt><dd>Minimalny stopień wierzchołka grafu <var>G</var>.</dd></div>
        <div class="graph-definition"><dt><var>Δ</var>(<var>G</var>)</dt><dd>Maksymalny stopień wierzchołka grafu <var>G</var>.</dd></div>
        <div class="graph-definition"><dt>|<var>w</var>|</dt><dd>Długość słowa <var>w</var> — liczba wszystkich wystąpień symboli, z uwzględnieniem powtórzeń.</dd></div>
        <div class="graph-definition"><dt><var>k</var></dt><dd>Wspólna krotność wystąpień symboli w słowie <var>w</var>. Słowo jest <var>k</var>-jednorodne, gdy każdy występujący w nim symbol pojawia się dokładnie <var>k</var> razy. Dla słowa niejednorodnego wartość nie jest określona.</dd></div>
        <div class="graph-definition"><dt><var>R</var>(<var>G</var>)</dt><dd>Liczba reprezentacji grafu — najmniejsza dodatnia liczba całkowita <var>k</var>, dla której istnieje <var>k</var>-jednorodne słowo reprezentujące <var>G</var>. Jeżeli aplikacja nie wyznacza wartości dokładnej, podaje przedział zawierający <var>R</var>(<var>G</var>). Dla niepełnego, niepustego grafu jego dolną granicą jest 2, a górną — maksymalna krotność wystąpień symbolu w słowie <var>w</var>.</dd></div>
      </dl>
      <p class="graph-definition-note">Symbol „—” oznacza, że dany parametr nie jest określony lub nie jest wyświetlany dla pustego albo niepoprawnego słowa. W przypadku pustego słowa aplikacja przyjmuje |<var>G</var>| = ‖<var>G</var>‖ = |<var>w</var>| = 0.</p>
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
    const zoomOut = document.getElementById('graph-zoom-out');
    const zoomIn = document.getElementById('graph-zoom-in');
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

    let nodes = [];

    let edges = [];
    const nodeElements = new Map();
    const edgeElements = new Map();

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

      const complete = m === n * (n - 1) / 2;
      const representation = n === 0 ? '—' : complete ? '1' :
        maxCount === 2 ? '2' : `[2, ${maxCount}]`;

      return {
        'order': n,
        'size': m,
        'min-degree': n ? minDegree : '—',
        'max-degree': n ? maxDegree : '—',
        'word-length': length,
        'uniformity': n && minCount === maxCount ? maxCount : '—',
        'representation': representation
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
      if (drag) finishDrag(drag.pointerId);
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

    viewport.addEventListener('pointerdown', event => {
      if (event.button !== 0 || drag || controls.contains(event.target)) return;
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
      if (!drag || drag.pointerId !== event.pointerId ||
          !viewport.hasPointerCapture(event.pointerId)) return;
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

    function finishDrag(pointerId) {
      if (!drag || drag.pointerId !== pointerId) return;
      drag = null;
      viewport.classList.remove('is-dragging');
      if (viewport.hasPointerCapture(pointerId)) viewport.releasePointerCapture(pointerId);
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
    }
    zoomOut.addEventListener('click', () => zoomAtCenter(-1));
    zoomIn.addEventListener('click', () => zoomAtCenter(1));

    const wordInput = document.getElementById('graph-word');
    const WORD_STORAGE_KEY = 'adamdrazyk.grafy.word';

    function generateGraph(word, valid = true) {
      const graph = wordToGraph(word);
      const n = graph.vertices.length;
      const width = viewport.clientWidth;
      const height = viewport.clientHeight;

      const availableRadius = Math.max(
        1,
        Math.min(width, height) / 2 - VIEW_PADDING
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
      generateGraph(valid ? wordInput.value : '', valid);
    }

    try {
      wordInput.value = localStorage.getItem(WORD_STORAGE_KEY) ?? '';
    } catch {
      wordInput.value = '';
    }

    wordInput.addEventListener('input', () => {
      try {
        localStorage.setItem(WORD_STORAGE_KEY, wordInput.value);
      } catch {
      }
      refreshGraph();
    });

    refreshGraph();
  })();
  </script>
</body>
</html>
