<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Forja de Almas</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #08080a;
            --bg-panel: #141418;
            
            --gold-primary: #cfb568;
            --gold-glow: rgba(207, 181, 104, 0.5);
            --gold-dim: #8a7331;
            
            --text-main: #f0f0f0;
            --text-muted: #666;
            
            --stat-fill-color: rgba(207, 181, 104, 0.3);
            --stat-stroke-color: #cfb568;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-deep);
            background-image: radial-gradient(circle at top, #1f2233 0%, #000000 90%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* --- Container Principal --- */
        .soul-forge {
            width: 100%; max-width: 1100px;
            display: grid;
            grid-template-columns: 1fr 1.2fr; /* Gráfico | Controles */
            gap: 40px;
            opacity: 0;
            animation: forgeReveal 1s ease-out forwards;
        }

        @keyframes forgeReveal { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }

        @media (max-width: 900px) {
            .soul-forge { grid-template-columns: 1fr; }
        }

        /* --- Coluna Esquerda: Visualizador --- */
        .visualizer-column {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: var(--bg-panel);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 30px;
            position: relative;
        }
        
        .visualizer-column::before {
            content: ''; position: absolute; inset: 0;
            border: 1px solid var(--gold-dim); opacity: 0.3; pointer-events: none;
            clip-path: polygon(0 0, 100% 0, 100% 80%, 80% 100%, 0 100%);
        }

        .essence-counter {
            text-align: center; margin-bottom: 30px;
        }
        .essence-label { font-family: 'Cinzel', serif; color: var(--text-muted); font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; }
        .essence-value { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--gold-primary); line-height: 1; text-shadow: 0 0 20px var(--gold-glow); transition: color 0.3s; }
        .essence-value.empty { color: #4caf50; text-shadow: 0 0 20px rgba(76, 175, 80, 0.5); }

        /* Canvas Container */
        .radar-container {
            width: 100%; max-width: 350px; aspect-ratio: 1/1;
            position: relative;
        }
        canvas { width: 100%; height: 100%; }

        /* --- Coluna Direita: Controles --- */
        .controls-column {
            padding: 20px;
        }

        h1 {
            font-family: 'Cinzel', serif; font-size: 2.5rem; color: var(--text-main);
            margin-bottom: 10px; border-bottom: 1px solid var(--gold-dim); display: inline-block;
        }
        .controls-intro { color: var(--text-muted); margin-bottom: 30px; font-style: italic; }

        /* Linha de Atributo */
        .stat-row {
            display: grid;
            grid-template-columns: 100px 1fr 80px; /* Label | Bar | Controls */
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .stat-label {
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 0.85rem; color: #ccc;
        }

        /* Barra de Progresso Customizada */
        .stat-track {
            height: 8px; background: rgba(255,255,255,0.1);
            position: relative; overflow: hidden; clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        }
        .stat-fill {
            height: 100%; width: 0%; background: var(--gold-primary);
            box-shadow: 0 0 10px var(--gold-primary);
            transition: width 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Botões + / - */
        .stat-actions {
            display: flex; gap: 5px; justify-content: flex-end;
        }

        .ctrl-btn {
            width: 30px; height: 30px;
            background: transparent; border: 1px solid var(--gold-dim);
            color: var(--gold-primary); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; font-family: 'Lato', sans-serif;
        }
        .ctrl-btn:hover:not(:disabled) { background: var(--gold-primary); color: #000; }
        .ctrl-btn:active:not(:disabled) { transform: scale(0.9); }
        .ctrl-btn:disabled { border-color: #333; color: #444; cursor: not-allowed; }
        
        .stat-number {
            position: absolute; right: 0; top: -18px; font-size: 0.75rem; color: var(--gold-primary); font-weight: bold;
        }
        
        /* Footer Actions */
        .forge-actions {
            margin-top: 40px; display: flex; gap: 20px;
        }

        .btn-main {
            flex: 2; padding: 18px; background: var(--gold-primary); color: #000;
            font-family: 'Cinzel', serif; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;
            border: none; cursor: pointer; transition: 0.3s;
            opacity: 0.5; pointer-events: none; /* Disabled state visual */
        }
        .btn-main.ready { opacity: 1; pointer-events: all; box-shadow: 0 0 20px rgba(207, 181, 104, 0.4); }
        .btn-main.ready:hover { background: #fff; box-shadow: 0 0 30px rgba(255, 255, 255, 0.6); }

        .btn-reset {
            flex: 1; background: transparent; border: 1px solid #444; color: #666;
            font-family: 'Lato', sans-serif; text-transform: uppercase; cursor: pointer; transition: 0.2s;
        }
        .btn-reset:hover { border-color: #888; color: #ccc; }

        @media (max-width: 600px) {
            .stat-row { grid-template-columns: 1fr; gap: 5px; margin-bottom: 25px; }
            .stat-actions { justify-content: space-between; width: 100%; }
            .stat-track { width: 100%; margin: 10px 0; }
        }
    </style>
</head>
<body>

    <main class="soul-forge">
        
        <aside class="visualizer-column">
            <div class="essence-counter">
                <div class="essence-label">Essência Restante</div>
                <div class="essence-value" id="pointsDisplay">75</div>
            </div>
            
            <div class="radar-container">
                <canvas id="statRadar"></canvas>
            </div>
        </aside>

        <section class="controls-column">
            <form method="POST" action="{{ route('character.allocate.store', $character->id) }}" id="allocateForm">
                @csrf
                
                <header>
                    <h1>Forja de Almas</h1>
                    <p class="controls-intro">Distribua a essência vital para moldar seu destino.</p>
                </header>

                <div id="attributesList">
                    @php
                        $stats = [
                            'hp' => 'Vitalidade',
                            'mp' => 'Mana',
                            'attack' => 'Força',
                            'defense' => 'Defesa',
                            'speed' => 'Agilidade',
                            'special_attack' => 'Poder Arcano',
                            'special_defense' => 'Resistência'
                        ];
                    @endphp

                    @foreach($stats as $key => $label)
                        <div class="stat-row" data-stat="{{ $key }}">
                            <label class="stat-label">{{ $label }}</label>
                            <div style="position: relative; width: 100%;">
                                <div class="stat-number">0</div>
                                <div class="stat-track">
                                    <div class="stat-fill" style="width: 0%"></div>
                                </div>
                            </div>
                            <div class="stat-actions">
                                <button type="button" class="ctrl-btn minus" disabled>-</button>
                                <button type="button" class="ctrl-btn plus">+</button>
                                <input type="hidden" name="{{ $key }}" value="0" class="stat-input">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="forge-actions">
                    <button type="button" id="resetBtn" class="btn-reset">Limpar</button>
                    <button type="submit" id="submitBtn" class="btn-main">Despertar</button>
                </div>
            </form>
        </section>

    </main>

    <script>
        document.documentElement.classList.remove('no-js');

        document.addEventListener('DOMContentLoaded', () => {
            // Configurações
            const MAX_POINTS = 75;
            const STAT_CAP = 50;
            const NUM_STATS = 7; // Hexagono+1 (Heptagono)

            // Estado
            let pointsLeft = MAX_POINTS;
            let stats = {
                hp: 0, mp: 0, attack: 0, defense: 0, speed: 0, special_attack: 0, special_defense: 0
            };

            // Elementos
            const elPoints = document.getElementById('pointsDisplay');
            const elSubmit = document.getElementById('submitBtn');
            const elReset = document.getElementById('resetBtn');
            const statRows = document.querySelectorAll('.stat-row');
            
            // Canvas Setup
            const canvas = document.getElementById('statRadar');
            const ctx = canvas.getContext('2d');
            
            // Ajustar resolução do Canvas
            function resizeCanvas() {
                const container = canvas.parentElement;
                canvas.width = container.offsetWidth;
                canvas.height = container.offsetHeight;
                drawRadar();
            }
            window.addEventListener('resize', resizeCanvas);
            
            // --- Lógica de UI ---

            function updateUI() {
                // Atualiza contador global
                elPoints.textContent = pointsLeft;
                if(pointsLeft === 0) elPoints.classList.add('empty');
                else elPoints.classList.remove('empty');

                // Atualiza botão submit
                if(pointsLeft === 0) {
                    elSubmit.classList.add('ready');
                    elSubmit.textContent = "DESPERTAR HERÓI";
                } else {
                    elSubmit.classList.remove('ready');
                    elSubmit.textContent = "DISTRIBUA OS PONTOS";
                }

                // Atualiza linhas individuais
                statRows.forEach(row => {
                    const key = row.dataset.stat;
                    const val = stats[key];
                    
                    // Barra e Texto
                    row.querySelector('.stat-fill').style.width = `${(val / STAT_CAP) * 100}%`;
                    row.querySelector('.stat-number').textContent = val;
                    row.querySelector('.stat-input').value = val;

                    // Estado dos botões
                    const btnPlus = row.querySelector('.plus');
                    const btnMinus = row.querySelector('.minus');

                    btnMinus.disabled = (val <= 0);
                    btnPlus.disabled = (val >= STAT_CAP || pointsLeft <= 0);
                });

                drawRadar();
            }

            // --- Manipuladores de Evento ---

            statRows.forEach(row => {
                const key = row.dataset.stat;
                
                row.querySelector('.plus').addEventListener('click', () => {
                    if(pointsLeft > 0 && stats[key] < STAT_CAP) {
                        stats[key]++;
                        pointsLeft--;
                        updateUI();
                    }
                });

                row.querySelector('.minus').addEventListener('click', () => {
                    if(stats[key] > 0) {
                        stats[key]--;
                        pointsLeft++;
                        updateUI();
                    }
                });
            });

            elReset.addEventListener('click', () => {
                Object.keys(stats).forEach(k => stats[k] = 0);
                pointsLeft = MAX_POINTS;
                updateUI();
            });

            // --- Lógica do Canvas (Radar Chart) ---

            function drawRadar() {
                const w = canvas.width;
                const h = canvas.height;
                const cx = w / 2;
                const cy = h / 2;
                const radius = (Math.min(w, h) / 2) - 20;
                
                ctx.clearRect(0, 0, w, h);

                // Configurações do gráfico
                const keys = Object.keys(stats);
                const angleStep = (Math.PI * 2) / keys.length;
                const startAngle = -Math.PI / 2; // Começa no topo (12h)

                // 1. Desenhar a "Teia" de fundo (Hexagono/Heptagono)
                ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
                ctx.lineWidth = 1;

                // Círculos concêntricos (grades de 20%, 40%... 100%)
                for (let level = 1; level <= 5; level++) {
                    const r = (radius / 5) * level;
                    ctx.beginPath();
                    for (let i = 0; i < keys.length; i++) {
                        const angle = startAngle + (i * angleStep);
                        const x = cx + Math.cos(angle) * r;
                        const y = cy + Math.sin(angle) * r;
                        if (i === 0) ctx.moveTo(x, y);
                        else ctx.lineTo(x, y);
                    }
                    ctx.closePath();
                    ctx.stroke();
                }

                // Linhas radiais (do centro para fora)
                ctx.beginPath();
                for (let i = 0; i < keys.length; i++) {
                    const angle = startAngle + (i * angleStep);
                    ctx.moveTo(cx, cy);
                    ctx.lineTo(cx + Math.cos(angle) * radius, cy + Math.sin(angle) * radius);
                }
                ctx.stroke();

                // 2. Desenhar a Forma dos Atributos (O "Polígono da Alma")
                ctx.beginPath();
                let firstPoint = null;

                keys.forEach((key, i) => {
                    const val = stats[key];
                    const percent = val / STAT_CAP; // 0.0 a 1.0
                    const r = radius * percent;
                    const angle = startAngle + (i * angleStep);
                    
                    const x = cx + Math.cos(angle) * r;
                    const y = cy + Math.sin(angle) * r;

                    if (i === 0) {
                        ctx.moveTo(x, y);
                        firstPoint = {x, y};
                    } else {
                        ctx.lineTo(x, y);
                    }
                });
                
                ctx.closePath();

                // Estilo do Polígono
                ctx.fillStyle = 'rgba(207, 181, 104, 0.4)'; // --stat-fill-color
                ctx.fill();
                ctx.strokeStyle = '#cfb568'; // --stat-stroke-color
                ctx.lineWidth = 2;
                ctx.stroke();
                
                // Pontos nos vértices
                keys.forEach((key, i) => {
                    const val = stats[key];
                    if(val > 0) {
                        const percent = val / STAT_CAP;
                        const r = radius * percent;
                        const angle = startAngle + (i * angleStep);
                        const x = cx + Math.cos(angle) * r;
                        const y = cy + Math.sin(angle) * r;
                        
                        ctx.beginPath();
                        ctx.arc(x, y, 3, 0, Math.PI * 2);
                        ctx.fillStyle = '#fff';
                        ctx.fill();
                    }
                });
            }

            // Inicialização
            resizeCanvas();
            updateUI();
        });
    </script>
</body>
</html>