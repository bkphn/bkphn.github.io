<?php require_once dirname(__DIR__, 2) . '/lang/bootstrap.php'; site_set_route('/lab/turing/'); ?>
<!DOCTYPE html>
<html lang="<?= site_language() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('turing') ?> | Adam Drażyk</title>
  <link rel="icon" type="image/x-icon" href="/images/icon.png">
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/lab/turing/turing.css">
  <?php site_head(); ?>
</head>
<body>
    <?php
    $activePage = 'laboratorium';
    require dirname(__DIR__, 2) . '/header.php';
    ?>
<main class="turing-page site-page site-page--wide">
    <div class="turing-heading page-heading">
        <div>
            <p class="eyebrow page-eyebrow"><?= t('turing_eyebrow') ?></p>
            <h1><?= t('turing') ?></h1>
            <p class="lede page-intro"><?= t('turing_intro') ?></p>
        </div>
        <div class="turing-notation" aria-label="<?= t('transition_turing') ?>">
            <span><?= t('transition') ?></span>
            <strong>δ : Q × Γ → Q × Γ × {L, R}</strong>
        </div>
    </div>

    <div id="game-container">
        <div id="top-section">
            <div class="controls-row">
                <input type="text" id="init-tape" class="tape-input" value="10101" placeholder="<?= t('tape_state') ?>">
                <button type="button" id="btn-start" class="btn-action ui-button ui-button--primary"><?= t('start') ?></button>
                <button type="button" id="btn-step" class="btn-action ui-button"><?= t('step') ?></button>
                <button type="button" id="btn-reset" class="btn-action ui-button"><?= t('reset') ?></button>
            </div>

            <div class="tape-display-container" aria-label="<?= t('tape') ?>">
                <span id="tape-string">##################################################</span>
                <span id="head-pointer"></span>
            </div>

            <div class="status-row">
                <div><?= t('step_label') ?> <span id="val-step">0</span></div>
                <div><?= t('state_label') ?> <span id="val-state">0</span></div>
            </div>
        </div>

        <div id="bottom-section">
            <div class="edit-controls">
                <div class="edit-controls-group">
                    <label><?= t('row_count') ?> 
                        <input type="number" id="num-rows" class="small-input" value="5" min="1" max="100">
                    </label>
                    <label><?= t('alphabet_label') ?> 
                        <input type="text" id="alphabet" value="#01" >
                    </label>
                    <div class="info-text">
                        <?= t('input_format') ?><br>
                        <?= t('transition_format') ?><br>
                        <?= t('transition_example') ?>
                    </div>
                </div>
            </div>

            <div id="table-container" aria-label="<?= t('transition_table') ?>">
            </div>
        </div>
    </div>
</main>
    <script>
        let isRunning = false;
        let runTimeoutId = null;
        
        let tape = [];
        let headPos = 0;
        let currentState = 0;
        let currentStep = 0;
        
        let transitions = {}; 

        const elInitTape = document.getElementById('init-tape');
        const elBtnStep = document.getElementById('btn-step');
        const elBtnStart = document.getElementById('btn-start');
        const elBtnReset = document.getElementById('btn-reset');
        
        const elTapeString = document.getElementById('tape-string');
        const elHeadPointer = document.getElementById('head-pointer');
        const elTapeContainer = document.querySelector('.tape-display-container');
        const elValStep = document.getElementById('val-step');
        const elValState = document.getElementById('val-state');
        
        const elNumRows = document.getElementById('num-rows');
        const elAlphabet = document.getElementById('alphabet');
        const elTableContainer = document.getElementById('table-container');
        

        function init() {
            elNumRows.value = 2;
            elInitTape.value = '0110100110010110';
            
            generateTable();
            
            setTimeout(() => {
                const s0_hash = document.getElementById('cell-0-0');
                const s0_0 = document.getElementById('cell-0-1');
                const s0_1 = document.getElementById('cell-0-2');
                
                const s1_hash = document.getElementById('cell-1-0');
                const s1_0 = document.getElementById('cell-1-1');
                const s1_1 = document.getElementById('cell-1-2');
                
                if(s0_hash) s0_hash.value = '01 # -';
                if(s0_0) s0_0.value = '00 1 +';
                if(s0_1) s0_1.value = '00 0 +';
                
                if(s1_hash) s1_hash.value = '00 # +';
                if(s1_0) s1_0.value = '01 1 -';
                if(s1_1) s1_1.value = '01 0 -';
                
                parseTransitions();
                resetMachine();
            }, 100);
        }

        function handleCellInput(e) {
            let input = e.target;
            let val = input.value;
            
            val = val.replace(/\s{2,}/g, ' ');
            let tokens = val.trimStart().split(' ');
            
            if (tokens[0] !== undefined && tokens[0] !== '') {
                let stateMatch = tokens[0].match(/^\d{1,2}/);
                if (stateMatch) {
                    let state = stateMatch[0];
                    let leftover = tokens[0].substring(state.length);
                    tokens[0] = state;
                    if (leftover) tokens.splice(1, 0, leftover);
                } else {
                    tokens[0] = '';
                }
            }
            
            if (tokens[1] !== undefined && tokens[1] !== '') {
                let symbol = tokens[1].charAt(0);
                let leftover = tokens[1].substring(1);
                tokens[1] = symbol;
                if (leftover) tokens.splice(2, 0, leftover);
            }
            
            if (tokens[2] !== undefined && tokens[2] !== '') {
                let dirMatch = tokens[2].match(/^[+-]/);
                if (dirMatch) {
                    tokens[2] = dirMatch[0];
                } else {
                    tokens[2] = ''; 
                }
            }
            
            tokens = tokens.slice(0, 3).filter(t => t !== '');
            let result = tokens.join(' ');
            
            if (val.endsWith(' ') && tokens.length > 0 && tokens.length < 3) {
                result += ' ';
            }
            
            input.value = result;

            parseTransitions();
            
            if (isRunning || currentStep > 0) {
                stopMachine();
                resetMachine();
            }
        }

        function handleCellNavigation(e) {
            const input = e.target;
            const idParts = input.id.split('-');
            if (idParts.length !== 3) return;
            
            let r = parseInt(idParts[1]);
            let c = parseInt(idParts[2]);
            let moved = false;

            if (e.key === 'ArrowUp') {
                r--;
                moved = true;
            } else if (e.key === 'ArrowDown') {
                r++;
                moved = true;
            } else if (e.key === 'ArrowLeft') {
                if (input.selectionStart === 0 && input.selectionEnd === 0) {
                    c--;
                    moved = true;
                }
            } else if (e.key === 'ArrowRight') {
                if (input.selectionStart === input.value.length && input.selectionEnd === input.value.length) {
                    c++;
                    moved = true;
                }
            }

            if (moved) {
                const nextCell = document.getElementById(`cell-${r}-${c}`);
                if (nextCell) {
                    e.preventDefault();
                    nextCell.focus();
                }
            }
        }

        let renderedAlphabet = null;

        function uniqueSymbols(value) {
            return [...new Set(Array.from(value))].join('');
        }

        function handleAlphabetInput() {
            const typed = elAlphabet.value;
            let normalized = uniqueSymbols(typed);

            if (renderedAlphabet !== null && typed.length > renderedAlphabet.length) {
                const original = Array.from(renderedAlphabet);
                const originals = new Set(original);
                let matched = 0;
                let duplicates = 0;
                let onlyInsertedDuplicates = true;

                for (const symbol of Array.from(typed)) {
                    if (matched < original.length && symbol === original[matched]) {
                        matched++;
                    } else if (originals.has(symbol)) {
                        duplicates++;
                    } else {
                        onlyInsertedDuplicates = false;
                        break;
                    }
                }

                if (onlyInsertedDuplicates && matched === original.length && duplicates > 0) {
                    normalized = renderedAlphabet;
                }
            }

            if (typed !== normalized) {
                const position = elAlphabet.selectionStart ?? typed.length;
                const newPosition = Math.min(
                    normalized.length,
                    Array.from(uniqueSymbols(typed.slice(0, position))).length
                );
                elAlphabet.value = normalized;
                elAlphabet.setSelectionRange(newPosition, newPosition);
            }

            if (normalized !== renderedAlphabet) generateTable();
        }

        function escapeHTML(text) {
            return String(text).replace(/[&<>"']/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;',
                '"': '&quot;', "'": '&#39;'
            })[char]);
        }

        function generateTable() {
            let rows = parseInt(elNumRows.value) || 1;
            if (rows > 100) {
                rows = 100;
                elNumRows.value = 100;
            }

            const normalized = uniqueSymbols(elAlphabet.value);
            elAlphabet.value = normalized;
            const alphabet = Array.from(normalized);

            const previousValues = new Map();
            document.querySelectorAll('.cell-input').forEach(input => {
                const key = JSON.stringify([input.dataset.state, input.dataset.symbol]);
                previousValues.set(key, input.value);
            });

            let html = '<table><thead><tr><th></th>';
            alphabet.forEach(symbol => {
                html += `<th>${escapeHTML(symbol === ' ' ? '@@space@@' : symbol)}</th>`;
            });
            html += '</tr></thead><tbody>';

            for (let i = 0; i < rows; i++) {
                const rowLabel = String(i).padStart(2, '0');
                html += `<tr><td class="state-index">${rowLabel}</td>`;
                alphabet.forEach((symbol, colIdx) => {
                    const key = JSON.stringify([String(i), symbol]);
                    const oldValue = previousValues.get(key) ?? '';
                    html += `<td><input type="text" id="cell-${i}-${colIdx}" class="cell-input" value="${escapeHTML(oldValue)}" data-state="${i}" data-symbol="${escapeHTML(symbol)}"></td>`;
                });
                html += '</tr>';
            }
            html += '</tbody></table>';

            elTableContainer.innerHTML = html;
            renderedAlphabet = normalized;

            document.querySelectorAll('.cell-input').forEach(input => {
                input.addEventListener('input', handleCellInput);
                input.addEventListener('keydown', handleCellNavigation);
            });

            parseTransitions();

            if (isRunning || currentStep > 0) {
                stopMachine();
                resetMachine();
            }
        }

        function parseTransitions() {
            transitions = {};
            const inputs = document.querySelectorAll('.cell-input');
            
            inputs.forEach(input => {
                const val = input.value.trim();
                if (!val) return; 
                
                const parts = val.split(/\s+/);
                if (parts.length >= 3) {
                    const state = parseInt(input.getAttribute('data-state'));
                    const symbol = input.getAttribute('data-symbol');
                    
                    if (!transitions[state]) transitions[state] = {};
                    
                    transitions[state][symbol] = {
                        nextState: parseInt(parts[0]),
                        writeSymbol: parts[1],
                        direction: parts[2]
                    };
                }
            });
        }

        function resetMachine() {
            const blankTape = "#".repeat(1000).split('');
            const inputStr = elInitTape.value;
            let startP = 500;
            
            tape = [...blankTape];
            for(let i=0; i < inputStr.length; i++) {
                if(startP + i < tape.length) {
                    tape[startP + i] = inputStr[i];
                }
            }
            
            headPos = startP;
            currentState = 0;
            currentStep = 0;

            elTapeContainer.style.scrollBehavior = 'auto';
            updateUI();
            
            setTimeout(() => {
                elTapeContainer.style.scrollBehavior = 'smooth';
            }, 50);
        }

        function stepMachine() {
            if (headPos >= tape.length - 200) {
                for (let i = 0; i < 500; i++) tape.push('#');
            }
            if (headPos <= 200) {
                for (let i = 0; i < 500; i++) {
                    tape.unshift('#');
                    headPos++;
                }
            }

            const currentSymbol = tape[headPos];
            
            if (!transitions[currentState] || !transitions[currentState][currentSymbol]) {
                stopMachine(); 
                return false;
            }

            const rule = transitions[currentState][currentSymbol];
            
            tape[headPos] = rule.writeSymbol;
            currentState = rule.nextState;
            
            if (rule.direction === '+') headPos++;
            else if (rule.direction === '-') headPos--;
            
            currentStep++;
            updateUI();
            return true;
        }

        function runMachineLoop() {
            if (!isRunning) return;
            
            let success = stepMachine();
            if (success && isRunning) {
                runTimeoutId = setTimeout(runMachineLoop, 500);
            }
        }

        function updateUI() {
            elTapeString.innerText = tape.join('');
            
            let pointerStr = ' '.repeat(Math.max(0, headPos)) + '⇧';
            elHeadPointer.innerText = pointerStr;
            
            elValStep.innerText = currentStep;
            elValState.innerText = String(currentState).padStart(2, '0');

            const charWidth = 19.8; 
            const headX = headPos * charWidth;
            const halfContainer = elTapeContainer.clientWidth / 2;
            
            elTapeContainer.scrollLeft = headX - halfContainer + charWidth;

            document.querySelectorAll('.cell-input.active-transition').forEach(input => {
                input.classList.remove('active-transition');
            });

            const currentSymbol = tape[headPos] || '#';
            const activeCell = document.querySelector(`.cell-input[data-state="${currentState}"][data-symbol="${currentSymbol}"]`);
            
            if (activeCell) {
                activeCell.classList.add('active-transition');
            }
        }

        function stopMachine() {
            isRunning = false;
            elBtnStart.innerText = '@@start@@';
            elBtnStart.classList.remove('active');
            if (runTimeoutId) clearTimeout(runTimeoutId);
        }

        elBtnStart.addEventListener('click', (e) => {
            e.preventDefault();
            if (isRunning) {
                stopMachine();
            } else {
                if (currentStep === 0) resetMachine(); 
                
                isRunning = true;
                elBtnStart.innerText = '@@pause@@';
                elBtnStart.classList.add('active');
                
                runMachineLoop();
            }
        });

        elBtnReset.addEventListener('click', (e) => {
            e.preventDefault();
            stopMachine();
            resetMachine();
        });

        elNumRows.addEventListener('change', generateTable);
        elAlphabet.addEventListener('input', handleAlphabetInput);
        
        elInitTape.addEventListener('input', resetMachine);
        elBtnStep.addEventListener('click', (e) => {
            e.preventDefault();
            if (!isRunning) {
                if (currentStep === 0) resetMachine(); 
                
                stepMachine();
            }
        });
        init();
    </script>
</body>
</html>
