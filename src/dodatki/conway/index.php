<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>Gra w życie Conwaya | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="conway.css">
</head>
<body>
  <?php
    $activePage = 'programy';
    require dirname(__DIR__, 2) . '/header.php';
  ?>

  <main class="conway-app site-page site-page--wide">
    <div class="conway-page-head page-heading">
      <div class="conway-head-copy">
        <p class="conway-eyebrow page-eyebrow">AUTOMAT KOMÓRKOWY</p>
        <h1>Gra w życie Conwaya</h1>
        <p class="conway-subtitle page-intro">Twórz układy komórek, zmieniaj reguły i obserwuj kolejne generacje.</p>
      </div>
    </div>

    <section class="conway-board surface-card" aria-label="Interaktywna plansza symulacji">
      <div class="conway-board-head">
        <span class="conway-board-label"><span class="conway-legend-dot" aria-hidden="true"></span> Komórka</span>
          <div><span class="conway-stat-label">Populacja: </span>
          <strong id="populationCount">0</strong></div>
          <div><span class="conway-stat-label">Generacja: </span>
          <strong id="generationCount">0</strong></div>
        <span class="conway-board-help">LPM: rysuj · PPM: wymazuj · ŚPM lub Ctrl + LPM: przesuń</span>
      </div>
      <div class="conway-canvas-container" id="canvasWrapper">
        <canvas id="gameCanvas" aria-label="Plansza gry w życie Conwaya"></canvas>
        <button type="button" id="btnFullscreen" class="conway-fullscreen-button"
                title="Pełny ekran planszy" aria-label="Włącz pełny ekran planszy" aria-pressed="false">
          <svg class="conway-icon-enter" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M8 3H3v5M16 3h5v5M3 16v5h5M21 16v5h-5"/>
          </svg>
          <svg class="conway-icon-exit" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 9h6V3M21 9h-6V3M3 15h6v6M21 15h-6v6"/>
          </svg>
        </button>
      </div>
    </section>

    <section class="conway-panel surface-card" aria-labelledby="conway-control-title">
      <div class="conway-panel-heading">
        <h2 id="conway-control-title">Sterowanie</h2>
        <span class="conway-helper">Klikaj na planszy, aby dodawać komórki</span>
      </div>
      <div class="conway-controls">
        <button type="button" id="btnStart" class="conway-button conway-button-primary ui-button ui-button--primary" aria-pressed="false">Start</button>
        <button type="button" id="btnStep" class="conway-button ui-button">Krok w przód</button>
        <button type="button" id="btnClear" class="conway-button ui-button">Wyczyść</button>
        <button type="button" id="btnCenter" class="conway-button ui-button">Wyśrodkuj</button>
        <button type="button" id="btnRandom" class="conway-button ui-button">Wypełnij losowo</button>
        <button type="button" id="btnPan" class="conway-button ui-button" aria-pressed="false" title="Przełącz między rysowaniem i przesuwaniem planszy (także na dotyku)">Przesuwanie</button>
      </div>
      <div class="conway-toolbar-lower">
        <div class="conway-insert-group">
          <label for="patternSelect">Wzorzec</label>
          <select id="patternSelect">
            <option value="glider">Glider</option>
            <option value="lwss">Lekki statek (LWSS)</option>
            <option value="blinker">Mrugacz (Blinker)</option>
            <option value="toad">Ropucha (Toad)</option>
            <option value="beacon">Latarnia (Beacon)</option>
            <option value="pulsar">Pulsar</option>
            <option value="pentadecathlon">Pentadekatlon</option>
            <option value="rpentomino">R-pentomino</option>
            <option value="gosper">Działo Gospera</option>
          </select>
          <button type="button" id="btnInsert" class="conway-button conway-button-outline ui-button">Wstaw</button>
        </div>
        <div class="conway-speed-control">
          <label for="speedRange">Szybkość</label>
          <input type="range" id="speedRange" min="10" max="500" value="100" dir="rtl">
          <span class="conway-speed-caption">Wolniej — szybciej</span>
        </div>
      </div>
    </section>

    <section class="conway-panel conway-rules-panel surface-card" aria-labelledby="conway-rules-title">
      <div class="conway-panel-heading">
        <h2 id="conway-rules-title">Reguły automatu</h2>
        <span class="conway-helper">Możesz wybrać gotowy zestaw lub zmienić parametry</span>
      </div>
      <div class="conway-settings">
        <div class="conway-setting conway-setting-preset">
          <label for="presetSelect">Tryb</label>
          <select id="presetSelect">
            <option value="conway">Conway's Game of Life (B3/S23)</option>
            <option value="seeds">Seeds (B2/S)</option>
            <option value="life_no_death">Life without Death (B3/S0–8)</option>
            <option value="custom">Własne zasady</option>
          </select>
        </div>
        <div class="conway-setting">
          <label for="inputRange">Zasięg</label>
          <input type="number" id="inputRange" value="1" min="1" max="5">
        </div>
        <div class="conway-setting">
          <label for="inputBirth">Narodziny</label>
          <input type="number" id="inputBirth" value="3" min="1" max="24">
        </div>
        <div class="conway-setting conway-setting-survival">
          <label for="inputSurvival">Przetrwanie</label>
          <input type="text" id="inputSurvival" value="2,3" placeholder="np. 2,3,4">
        </div>
      </div>
    </section>
  </main>

  <script>
        const canvas = document.getElementById('gameCanvas');
        const canvasWrapper = document.getElementById('canvasWrapper');
        const ctx = canvas.getContext('2d');
        const cellSize = 12; 
        
        let aliveCells = new Set();
        let cameraX = 0;
        let cameraY = 0;
        
        let isPlaying = false;
        let animationId;
        
        let population = 0;
        let generation = 0;
        let range = 1;
        let birth = 3;
        let survival = [2, 3]; 
        
        let updateInterval = 100;
        let lastUpdateTime = 0;

        const patterns = {
            glider: [
                [0, -1], [1, 0], [-1, 1], [0, 1], [1, 1]
            ],
            lwss: [
                [-2, -1], [1, -1], [2, 0], [-2, 1], [2, 1], [-1, 2], [0, 2], [1, 2], [2, 2]
            ],
            blinker: [
                [-1, 0], [0, 0], [1, 0]
            ],
            toad: [
                [0, 0], [1, 0], [2, 0], [-1, 1], [0, 1], [1, 1]
            ],
            beacon: [
                [-2, -2], [-1, -2], [-2, -1], [-1, -1],
                [0, 0], [1, 0], [0, 1], [1, 1]
            ],
            pulsar: [
                [-2, -6], [-3, -6], [-4, -6], [2, -6], [3, -6], [4, -6],
                [-2, 6], [-3, 6], [-4, 6], [2, 6], [3, 6], [4, 6],
                [-6, -2], [-6, -3], [-6, -4], [-6, 2], [-6, 3], [-6, 4],
                [6, -2], [6, -3], [6, -4], [6, 2], [6, 3], [6, 4],
                [-1, -2], [-1, -3], [-1, -4], [-1, 2], [-1, 3], [-1, 4],
                [1, -2], [1, -3], [1, -4], [1, 2], [1, 3], [1, 4],
                [-2, -1], [-3, -1], [-4, -1], [2, -1], [3, -1], [4, -1],
                [-2, 1], [-3, 1], [-4, 1], [2, 1], [3, 1], [4, 1]
            ],
            pentadecathlon: [
                [0, -4], [0, -3], [-1, -2], [1, -2], [0, -1], [0, 0], 
                [0, 1], [0, 2], [-1, 3], [1, 3], [0, 4], [0, 5]
            ],
            rpentomino: [
                [0, -1], [1, -1], [-1, 0], [0, 0], [0, 1]
            ],
            gosper: [
                [-17, 1], [-17, 2], [-16, 1], [-16, 2], 
                [-7, 1], [-7, 2], [-7, 3], [-6, 0], [-6, 4], 
                [-5, -1], [-4, -1], [-5, 5], [-4, 5], [-3, 2], 
                [-2, 0], [-2, 4], [-1, 1], [-1, 2], [-1, 3], [0, 2], 
                [3, -1], [3, 0], [3, 1], [4, -1], [4, 0], [4, 1], 
                [5, -2], [5, 2], [7, -3], [7, -2], [7, 2], [7, 3], 
                [17, -1], [17, 0], [18, -1], [18, 0]
            ]
        };

        function resizeCanvas() {
            const width = Math.max(1, Math.floor(canvasWrapper.clientWidth));
            const height = Math.max(1, Math.floor(canvasWrapper.clientHeight));
            if (canvas.width !== width || canvas.height !== height) {
                const previousWidth = canvas.width;
                const previousHeight = canvas.height;
                canvas.width = width;
                canvas.height = height;
                if (previousWidth > 0 && previousHeight > 0) {
                    cameraX += (width - previousWidth) / 2;
                    cameraY += (height - previousHeight) / 2;
                }
            }
            drawGrid();
        }

        const fullscreenButton = document.getElementById('btnFullscreen');
        fullscreenButton.addEventListener('click', async () => {
            try {
                if (document.fullscreenElement === canvasWrapper) {
                    await document.exitFullscreen();
                } else if (canvasWrapper.requestFullscreen) {
                    await canvasWrapper.requestFullscreen();
                } else {
                    window.alert('Ta przeglądarka nie obsługuje pełnego ekranu dla planszy.');
                }
            } catch (error) {
                console.error('Nie udało się przełączyć pełnego ekranu:', error);
                window.alert('Nie udało się włączyć pełnego ekranu. Sprawdź uprawnienia przeglądarki.');
            }
        });

        document.addEventListener('fullscreenchange', () => {
            const fullscreen = document.fullscreenElement === canvasWrapper;
            const label = fullscreen ? 'Wyłącz pełny ekran planszy' : 'Włącz pełny ekran planszy';
            fullscreenButton.classList.toggle('is-fullscreen', fullscreen);
            fullscreenButton.setAttribute('aria-pressed', String(fullscreen));
            fullscreenButton.setAttribute('aria-label', label);
            fullscreenButton.title = label;
            requestAnimationFrame(resizeCanvas);
        });

        window.addEventListener('resize', resizeCanvas);
        if ('ResizeObserver' in window) {
            new ResizeObserver(resizeCanvas).observe(canvasWrapper);
        }
        resizeCanvas();
        cameraX = canvas.width / 2;
        cameraY = canvas.height / 2;

        updateStats();
        setupEvents();

        function reproduce() {
            let neighborCounts = new Map();
            let nextAlive = new Set();

            aliveCells.forEach(key => {
                let [x, y] = key.split(',').map(Number);
                
                for(let i = -range; i <= range; i++) {
                    for(let j = -range; j <= range; j++) {
                        if(i === 0 && j === 0) continue; 
                        
                        let nx = x + i;
                        let ny = y + j;
                        let nKey = `${nx},${ny}`;
                        
                        neighborCounts.set(nKey, (neighborCounts.get(nKey) || 0) + 1);
                    }
                }
            });

            neighborCounts.forEach((count, key) => {
                let isAlive = aliveCells.has(key);
                
                if (!isAlive && count === birth) {
                    nextAlive.add(key); 
                } else if (isAlive && survival.includes(count)) {
                    nextAlive.add(key); 
                }
            });

            if (survival.includes(0)) {
                aliveCells.forEach(key => {
                    if (!neighborCounts.has(key)) {
                        nextAlive.add(key);
                    }
                });
            }

            aliveCells = nextAlive;
            population = aliveCells.size;
            generation++;
            updateStats();
            drawGrid();
        }

        function drawGrid() {
            ctx.fillStyle = '#f8faf9';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.beginPath();
            ctx.strokeStyle = '#e6ecec';
            ctx.lineWidth = 1;
            const gridStartX = ((cameraX % cellSize) + cellSize) % cellSize;
            const gridStartY = ((cameraY % cellSize) + cellSize) % cellSize;
            for (let x = gridStartX + 0.5; x < canvas.width; x += cellSize) {
                ctx.moveTo(x, 0);
                ctx.lineTo(x, canvas.height);
            }
            for (let y = gridStartY + 0.5; y < canvas.height; y += cellSize) {
                ctx.moveTo(0, y);
                ctx.lineTo(canvas.width, y);
            }
            ctx.stroke();

            ctx.fillStyle = '#285467';

            aliveCells.forEach(key => {
                let [x, y] = key.split(',').map(Number);
                
                let pixelX = (x * cellSize) + cameraX;
                let pixelY = (y * cellSize) + cameraY;
                
                if(pixelX >= -cellSize && pixelX <= canvas.width && 
                   pixelY >= -cellSize && pixelY <= canvas.height) {
                    ctx.beginPath();
                    ctx.roundRect(pixelX, pixelY, cellSize - 1, cellSize - 1, 2);
                    ctx.fill();
                }
            });
        }

        function updateStats() {
            document.getElementById('populationCount').innerText = population;
            document.getElementById('generationCount').innerText = generation;
        }

        function gameLoop(timestamp) {
            if (!isPlaying) return;

            if (timestamp - lastUpdateTime >= updateInterval) {
                reproduce();
                lastUpdateTime = timestamp;
            }

            animationId = requestAnimationFrame(gameLoop);
        }

        function setupEvents() {
            const btnStart = document.getElementById('btnStart');
            const btnStep = document.getElementById('btnStep');
            const btnClear = document.getElementById('btnClear');
            const btnCenter = document.getElementById('btnCenter');
            const btnRandom = document.getElementById('btnRandom');
            const btnInsert = document.getElementById('btnInsert');
            
            btnStart.addEventListener('click', () => {
                isPlaying = !isPlaying;
                btnStart.classList.toggle('active', isPlaying);
                btnStart.textContent = isPlaying ? 'Pauza' : 'Start';
                btnStart.setAttribute('aria-pressed', String(isPlaying));
                if (isPlaying) {
                    lastUpdateTime = performance.now();
                    animationId = requestAnimationFrame(gameLoop);
                } else {
                    cancelAnimationFrame(animationId);
                }
            });

            btnStep.addEventListener('click', () => {
                if (!isPlaying) reproduce();
            });

            btnClear.addEventListener('click', () => {
                aliveCells.clear();
                population = 0;
                generation = 0;
                if(isPlaying) btnStart.click(); 
                updateStats();
                drawGrid();
            });
            
            btnCenter.addEventListener('click', () => {
                cameraX = canvas.width / 2;
                cameraY = canvas.height / 2;
                drawGrid();
            });

            btnRandom.addEventListener('click', () => {
                aliveCells.clear();
                for (let i = -20; i < 20; i++) {
                    for (let j = -10; j < 10; j++) {
                        if(Math.random() > 0.8) {
                            aliveCells.add(`${i},${j}`);
                        }
                    }
                }
                population = aliveCells.size;
                generation = 0;
                updateStats();
                drawGrid();
            });
            
            btnInsert.addEventListener('click', () => {
                const patternName = document.getElementById('patternSelect').value;
                const pattern = patterns[patternName];
                
                const centerX = Math.floor((canvas.width / 2 - cameraX) / cellSize);
                const centerY = Math.floor((canvas.height / 2 - cameraY) / cellSize);
                
                pattern.forEach(([dx, dy]) => {
                    const key = `${centerX + dx},${centerY + dy}`;
                    if (!aliveCells.has(key)) {
                        aliveCells.add(key);
                        population++;
                    }
                });
                
                updateStats();
                drawGrid();
            });

            document.getElementById('speedRange').addEventListener('input', (e) => {
                updateInterval = e.target.value;
            });

            let isDrawing = false;
            let isPanning = false;
            let drawMode = true; 
            let panStartX, panStartY, cameraStartX, cameraStartY;

            const panButton = document.getElementById('btnPan');
            let panMode = false;
            panButton.addEventListener('click', () => {
                panMode = !panMode;
                panButton.setAttribute('aria-pressed', String(panMode));
                panButton.classList.toggle('active', panMode);
                canvasWrapper.classList.toggle('pan-mode', panMode);
            });

            canvas.addEventListener('pointerdown', (e) => {
                if (e.button !== 0 && e.button !== 1 && e.button !== 2) return;
                e.preventDefault();
                canvas.setPointerCapture(e.pointerId);
                if (panMode || e.button === 1 || (e.button === 0 && e.ctrlKey)) {
                    isPanning = true;
                    panStartX = e.clientX;
                    panStartY = e.clientY;
                    cameraStartX = cameraX;
                    cameraStartY = cameraY;
                } else {
                    isDrawing = true;
                    drawMode = e.button !== 2;
                    toggleCell(e, drawMode);
                }
            });

            canvas.addEventListener('pointermove', (e) => {
                if (isPanning) {
                    cameraX = cameraStartX + e.clientX - panStartX;
                    cameraY = cameraStartY + e.clientY - panStartY;
                    drawGrid();
                } else if (isDrawing) {
                    toggleCell(e, drawMode);
                }
            });

            function endPointerInteraction() {
                isDrawing = false;
                isPanning = false;
            }
            canvas.addEventListener('pointerup', endPointerInteraction);
            canvas.addEventListener('pointercancel', endPointerInteraction);
            window.addEventListener('blur', endPointerInteraction);
            canvas.addEventListener('contextmenu', e => e.preventDefault());

            const presetSelect = document.getElementById('presetSelect');
            const inRange = document.getElementById('inputRange');
            const inBirth = document.getElementById('inputBirth');
            const inSurvival = document.getElementById('inputSurvival');

            function applyRules() {
                range = parseInt(inRange.value) || 1;
                birth = parseInt(inBirth.value) || 3;
                let survStr = inSurvival.value.split(',');
                survival = survStr.map(s => parseInt(s.trim())).filter(n => !isNaN(n));
            }

            presetSelect.addEventListener('change', (e) => {
                let val = e.target.value;
                if (val === 'conway') {
                    inRange.value = 1; inBirth.value = 3; inSurvival.value = "2,3";
                } else if (val === 'seeds') {
                    inRange.value = 1; inBirth.value = 2; inSurvival.value = "";
                } else if (val === 'life_no_death') {
                    inRange.value = 1; inBirth.value = 3; inSurvival.value = "0,1,2,3,4,5,6,7,8";
                }
                applyRules();
            });

            inRange.addEventListener('change', applyRules);
            inBirth.addEventListener('change', applyRules);
            inSurvival.addEventListener('change', () => {
                presetSelect.value = 'custom';
                applyRules();
            });
        }

        function toggleCell(event, state) {
            const rect = canvas.getBoundingClientRect();
            const x = event.clientX - rect.left - cameraX;
            const y = event.clientY - rect.top - cameraY;
            
            const i = Math.floor(x / cellSize);
            const j = Math.floor(y / cellSize);
            const key = `${i},${j}`;

            if (state) {
                if(!aliveCells.has(key)) {
                    aliveCells.add(key);
                    population++;
                }
            } else {
                if(aliveCells.has(key)) {
                    aliveCells.delete(key);
                    population--;
                }
            }
            
            updateStats();
            drawGrid();
        }
    
  </script>
</body>
</html>
