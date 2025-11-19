<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Forja de Almas</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* --- PALETA VINLAND (Nórdica / Crua) --- */
            --bg-deep: #0b0c10;
            --bg-panel: #141418;
            
            --blood-red: #8a1c1c;
            --blood-glow: rgba(138, 28, 28, 0.4);
            --cold-steel: #a8b2ba;
            --parchment: #dcd6c8;
            --leather-brown: #5d4037;
            --wood-dark: #241b18;
            
            --text-main: #dcd6c8;
            --text-muted: #8899a6;
            
            /* Cores do Gráfico */
            --stat-fill-color: rgba(138, 28, 28, 0.5); /* Sangue translúcido */
            --stat-stroke-color: #a8b2ba; /* Aço */
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Crimson Text', serif;
            background-color: var(--bg-deep);
            /* Mesmo fundo da outra página para consistência */
            background: linear-gradient(to bottom, rgba(11, 12, 16, 0.9), rgba(11, 12, 16, 0.95)), url("{{ asset('img/background.gif') }}") no-repeat center center fixed;
            background-size: cover;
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
            gap: 50px;
            opacity: 0;
            animation: forgeReveal 1s ease-out forwards;
        }

        @keyframes forgeReveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 900px) {
            .soul-forge { grid-template-columns: 1fr; }
        }

        /* --- Coluna Esquerda: Visualizador --- */
        .visualizer-column {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: var(--wood-dark); /* Madeira escura */
            border: 1px solid #3d3d3d;
            padding: 40px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        }
        
        /* Textura de Papel/Ruído no fundo do gráfico */
        .visualizer-column::before {
            content: ''; position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
            opacity: 0.2; pointer-events: none;
            border: 1px solid rgba(255,255,255,0.05);
        }

        /* Moldura decorativa nos cantos */
        .visualizer-column::after {
            content: ''; position: absolute; inset: 5px;
            border: 1px solid var(--blood-red); opacity: 0.3; pointer-events: none;
        }

        .essence-counter {
            text-align: center; margin-bottom: 30px; position: relative; z-index: 2;
        }
        .essence-label { 
            font-family: 'Cinzel', serif; color: var(--text-muted); font-size: 0.9rem; 
            letter-spacing: 3px; text-transform: uppercase; 
        }
        .essence-value { 
            font-family: 'Cinzel', serif; font-size: 4.5rem; color: var(--parchment); 
            line-height: 1; text-shadow: 2px 2px 0px #000; transition: color 0.3s; 
            font-weight: 700;
        }
        .essence-value.empty { color: var(--blood-red); text-shadow: 0 0 15px var(--blood-red); }

        /* Canvas Container */
        .radar-container {
            width: 100%; max-width: 350px; aspect-ratio: 1/1;
            position: relative; z-index: 2;
        }
        canvas { width: 100%; height: 100%; }

        /* --- Coluna Direita: Controles --- */
        .controls-column { padding: 20px; }

        h1 {
            font-family: 'Cinzel', serif; font-size: 2.5rem; color: var(--cold-steel);
            margin-bottom: 10px; border-bottom: 2px solid var(--blood-red); display: inline-block;
            text-transform: uppercase; letter-spacing: 2px;
        }
        .controls-intro { 
            color: var(--text-muted); margin-bottom: 40px; font-style: italic; 
            font-family: 'Crimson Text', serif; font-size: 1.1rem;
        }

        /* Linha de Atributo */
        .stat-row {
            display: grid;
            grid-template-columns: 110px 1fr 90px; /* Label | Bar | Controls */
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-label {
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 0.8rem; color: var(--parchment);
            text-transform: uppercase; letter-spacing: 1px;
        }

        /* Barra de Progresso Rústica */
        .stat-track {
            height: 6px; background: #000;
            position: relative; border: 1px solid #333;
        }
        .stat-fill {
            height: 100%; width: 0%; background: var(--blood-red);
            box-shadow: 0 0 5px rgba(138, 28, 28, 0.5);
            transition: width 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            position: relative;
        }
        /* Ponta brilhante da barra */
        .stat-fill::after {
            content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 2px; background: #fff; opacity: 0.5;
        }

        /* Botões + / - (Estilo Ferro) */
        .stat-actions {
            display: flex; gap: 8px; justify-content: flex-end; position: relative;
        }

        .ctrl-btn {
            width: 32px; height: 32px;
            background: #1a1a1a; border: 1px solid #444;
            color: var(--parchment); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; font-family: 'Cinzel', serif; font-weight: bold;
        }
        .ctrl-btn:hover:not(:disabled) { 
            background: var(--blood-red); color: #fff; border-color: var(--blood-red);
        }
        .ctrl-btn:active:not(:disabled) { transform: translateY(1px); }
        .ctrl-btn:disabled { 
            background: transparent; border-color: #222; color: #333; cursor: not-allowed; 
        }
        
        .stat-number {
            position: absolute; right: 0; top: -22px; 
            font-size: 0.9rem; color: var(--cold-steel); font-family: 'Cinzel', serif;
        }
        
        /* Footer Actions */
        .forge-actions {
            margin-top: 50px; display: flex; gap: 20px;
        }

        .btn-main {
            flex: 2; padding: 18px; background: #241b18; color: #666;
            font-family: 'Cinzel', serif; font-weight: 700; text-transform: uppercase; letter-spacing: 3px;
            border: 1px solid #333; cursor: not-allowed; transition: 0.3s;
        }
        .btn-main.ready { 
            background: var(--blood-red); color: #fff; cursor: pointer; border-color: var(--blood-red);
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }
        .btn-main.ready:hover { 
            background: #a32121; transform: translateY(-2px); 
        }

        .btn-reset {
            flex: 1; background: transparent; border: 1px solid #444; color: #666;
            font-family: 'Cinzel', serif; text-transform: uppercase; letter-spacing: 1px;
            cursor: pointer; transition: 0.2s;
        }
        .btn-reset:hover { border-color: var(--cold-steel); color: var(--parchment); }

        @media (max-width: 600px) {
            .stat-row { grid-template-columns: 1fr; gap: 8px; margin-bottom: 30px; border-bottom: 1px solid #222; padding-bottom: 15px; }
            .stat-actions { justify-content: space-between; width: 100%; margin-top: 10px;}
            .stat-track { width: 100%; margin: 10px 0; }
            .stat-number { top: 0; position: relative; text-align: right; margin-bottom: 5px; display: block;}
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
                    <p class="controls-intro">Distribua a essência vital para moldar seu destino no Valhalla.</p>
                </header>

                <div id="attributesList">
                    @php
                        $stats = [
                            'hp' => 'Vitalidade',
                            'mp' => 'Vontade',
                            'attack' => 'Força',
                            'defense' => 'Resistência',
                            'speed' => 'Agilidade',
                            'special_attack' => 'Astúcia',
                            'special_defense' => 'Fé'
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
            const NUM_STATS = 7;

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
                    elSubmit.textContent = "GRAVAR DESTINO";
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

            // --- Lógica do Canvas (Radar Chart Estilo Nórdico) ---

            function drawRadar() {
                const w = canvas.width;
                const h = canvas.height;
                const cx = w / 2;
                const cy = h / 2;
                const radius = (Math.min(w, h) / 2) - 20;
                
                ctx.clearRect(0, 0, w, h);

                const keys = Object.keys(stats);
                const angleStep = (Math.PI * 2) / keys.length;
                const startAngle = -Math.PI / 2;

                // 1. Desenhar a Teia (Estilo Mapa/Runa)
                ctx.strokeStyle = 'rgba(220, 214, 200, 0.15)'; // Pergaminho suave
                ctx.lineWidth = 1;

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

                // Linhas radiais
                ctx.beginPath();
                for (let i = 0; i < keys.length; i++) {
                    const angle = startAngle + (i * angleStep);
                    ctx.moveTo(cx, cy);
                    ctx.lineTo(cx + Math.cos(angle) * radius, cy + Math.sin(angle) * radius);
                }
                ctx.stroke();

                // 2. O Polígono da Alma (Sangue)
                ctx.beginPath();
                keys.forEach((key, i) => {
                    const val = stats[key];
                    const percent = val / STAT_CAP;
                    const r = radius * percent;
                    const angle = startAngle + (i * angleStep);
                    
                    const x = cx + Math.cos(angle) * r;
                    const y = cy + Math.sin(angle) * r;

                    if (i === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                });
                ctx.closePath();

                // Estilo do Polígono (Sangue seco e Aço)
                ctx.fillStyle = 'rgba(138, 28, 28, 0.5)'; // --stat-fill-color
                ctx.fill();
                ctx.strokeStyle = '#a8b2ba'; // --stat-stroke-color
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
                        ctx.fillStyle = '#fff'; // Ponto branco brilhante
                        ctx.fill();
                    }
                });
            }

            resizeCanvas();
            updateUI();
        });
    </script>
</body>
</html>