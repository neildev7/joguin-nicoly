<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | Arena de Sangue</title>
    <link rel="icon" href="{{ asset('img/logo.jpg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* --- Estilo Dark Fantasy Moderno --- */
            --bg-deep: #050505;
            --glass-panel: rgba(10, 12, 16, 0.85);
            --glass-border: rgba(255, 255, 255, 0.1);
            
            --gold-primary: #d4af37;
            --gold-glow: rgba(212, 175, 55, 0.4);
            
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --danger-glow: rgba(231, 76, 60, 0.5);
            
            --mana: #3498db;
            --mana-dark: #2980b9;
            
            --text-main: #ecf0f1;
            --text-muted: #bdc3c7;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-deep);
            background: url("{{ asset('img/background.gif') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            overflow: hidden;
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            user-select: none; /* Evita seleção de texto durante cliques rápidos */
        }

        body::after {
            content: ''; position: fixed; inset: 0;
            background: rgba(0,0,0,0.6); z-index: -1;
        }

        /* --- Indicador de Onda --- */
        .wave-indicator {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            background: var(--glass-panel); border: 1px solid var(--gold-primary);
            padding: 10px 30px; border-radius: 30px;
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.2rem;
            color: var(--gold-primary); box-shadow: 0 0 20px var(--gold-glow);
            z-index: 20;
            pointer-events: none;
        }

        /* --- Palco da Batalha --- */
        .battle-stage {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            perspective: 1000px;
        }

        .enemy-container {
            position: relative;
            text-align: center;
            transition: transform 0.2s ease, opacity 0.3s ease;
        }

        .enemy-sprite {
            width: 300px; height: 300px;
            object-fit: contain;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.8));
            animation: hoverEnemy 3s ease-in-out infinite;
            transition: filter 0.2s;
        }
        /* Classe para piscar vermelho ao levar dano */
        .hit-flash .enemy-sprite {
            filter: brightness(10) sepia(1) hue-rotate(-50deg) saturate(5);
        }

        @keyframes hoverEnemy { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        .enemy-info {
            position: absolute; top: -80px; left: 50%; transform: translateX(-50%);
            width: 350px; text-align: center;
        }

        .enemy-name {
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.5rem; color: var(--danger);
            text-shadow: 0 0 10px rgba(0,0,0,1); letter-spacing: 2px; margin-bottom: 8px;
        }

        .bar-track-enemy {
            height: 12px; background: rgba(0,0,0,0.8); border-radius: 6px; overflow: hidden;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .bar-fill-enemy {
            height: 100%; background: linear-gradient(90deg, var(--danger-dark), var(--danger));
            width: 100%; transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 10px var(--danger);
        }

        /* --- HUD do Jogador --- */
        .player-hud {
            height: 280px;
            background: var(--glass-panel);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--glass-border);
            display: grid;
            grid-template-columns: 250px 1fr 300px;
            padding: 20px 40px;
            gap: 40px;
            box-shadow: 0 -10px 50px rgba(0,0,0,0.8);
            position: relative; z-index: 10;
        }

        .char-panel {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            border-right: 1px solid var(--glass-border); padding-right: 20px;
        }
        .char-avatar-frame {
            width: 100px; height: 100px;
            border-radius: 50%;
            border: 3px solid var(--gold-primary);
            overflow: hidden; margin-bottom: 10px;
            box-shadow: 0 0 15px var(--gold-glow);
        }
        .char-avatar { width: 100%; height: 100%; object-fit: cover; }
        .char-name { font-family: 'Cinzel', serif; font-size: 1.1rem; color: var(--gold-primary); }

        .combat-center { display: flex; flex-direction: column; justify-content: space-between; }

        .stat-row { margin-bottom: 15px; }
        .stat-header { display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 5px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; }
        .stat-track { height: 8px; background: rgba(0,0,0,0.6); border-radius: 4px; overflow: hidden; }
        .stat-fill { height: 100%; width: 100%; transition: width 0.4s; }
        .hp-fill { background: linear-gradient(90deg, #c0392b, #e74c3c); }
        .mp-fill { background: linear-gradient(90deg, #2980b9, #3498db); }

        .skills-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .skill-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            padding: 15px;
            font-family: 'Cinzel', serif; font-weight: bold;
            cursor: pointer; transition: 0.2s;
            display: flex; justify-content: space-between; align-items: center;
            position: relative; overflow: hidden;
        }
        .skill-btn:hover:not(:disabled) {
            background: var(--gold-primary); color: #000; border-color: var(--gold-primary);
            transform: translateY(-2px); box-shadow: 0 5px 15px var(--gold-glow);
        }
        .skill-btn:disabled { opacity: 0.4; cursor: not-allowed; filter: grayscale(1); }
        
        /* Estado de Cooldown/Travado visual */
        .skill-btn.locked { opacity: 0.6; cursor: wait; }

        .skill-cost { font-size: 0.7rem; opacity: 0.7; font-family: 'Lato', sans-serif; }

        .log-panel {
            background: rgba(0,0,0,0.4);
            border-radius: 8px;
            padding: 15px;
            overflow-y: auto;
            font-size: 0.85rem;
            font-family: monospace;
            display: flex; flex-direction: column; justify-content: flex-end;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .log-entry { margin-bottom: 6px; opacity: 0; animation: slideIn 0.3s forwards; }
        .log-p { color: #a8e6cf; }
        .log-e { color: #ff8b94; }
        .log-s { color: #ffd3b6; font-style: italic; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-5px); } to { opacity: 1; transform: translateX(0); } }

        /* Efeitos de Dano */
        .dmg-float {
            position: absolute; pointer-events: none;
            font-family: 'Cinzel', serif; font-weight: 900; font-size: 3rem;
            animation: floatUp 0.8s ease-out forwards; z-index: 100;
            text-shadow: 0 0 5px #000;
            white-space: nowrap;
        }
        .dmg-player { color: #fff; }
        .dmg-enemy { color: var(--danger); font-size: 4rem; }
        .dmg-crit { color: var(--gold-primary); font-size: 5rem; text-shadow: 0 0 20px var(--gold-primary); }
        
        @keyframes floatUp { 
            0% { transform: translate(-50%, 0) scale(0.5); opacity: 0; } 
            20% { transform: translate(-50%, -40px) scale(1.2); opacity: 1; } 
            100% { transform: translate(-50%, -100px) scale(1); opacity: 0; } 
        }

        .shake { animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both; }
        @keyframes shake { 10%, 90% { transform: translate3d(-2px, 0, 0); } 20%, 80% { transform: translate3d(4px, 0, 0); } 30%, 50%, 70% { transform: translate3d(-6px, 0, 0); } 40%, 60% { transform: translate3d(6px, 0, 0); } }

        /* --- Modais --- */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 100;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: 0.5s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        
        .victory-box { text-align: center; transform: scale(0.8); transition: 0.5s; }
        .modal-overlay.active .victory-box { transform: scale(1); }
        
        .victory-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--gold-primary); text-shadow: 0 0 30px var(--gold-primary); margin-bottom: 20px; }
        .death-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--danger); text-shadow: 0 0 30px var(--danger-dark); margin-bottom: 20px; }
        
        .modal-btn {
            background: transparent; border: 2px solid; 
            padding: 15px 40px; font-size: 1.2rem; font-family: 'Cinzel', serif; font-weight: bold;
            cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block;
            margin-top: 20px;
        }
        .btn-win { color: var(--gold-primary); border-color: var(--gold-primary); }
        .btn-win:hover { background: var(--gold-primary); color: #000; box-shadow: 0 0 30px var(--gold-glow); }
        
        .btn-die { color: var(--danger); border-color: var(--danger); }
        .btn-die:hover { background: var(--danger); color: #fff; box-shadow: 0 0 30px var(--danger-glow); }

        @media (max-width: 900px) {
            .player-hud { grid-template-columns: 1fr; height: auto; padding: 15px; gap: 15px; }
            .char-panel, .log-panel { display: none; }
            .enemy-sprite { width: 200px; height: 200px; }
            .enemy-info { top: -60px; width: 280px; }
            .battle-stage { align-items: flex-end; padding-bottom: 20px; }
        }
    </style>
</head>
<body>

    <div class="wave-indicator" id="waveIndicator">Onda 1 / 3</div>

    <section class="battle-stage">
        <div class="enemy-container" id="enemyContainer">
            <div class="enemy-info">
                <div class="enemy-name" id="enemyName">...</div>
                <div class="bar-track-enemy">
                    <div class="bar-fill-enemy" id="enemyHpFill"></div>
                </div>
            </div>
            <img src="" class="enemy-sprite" id="enemySprite">
        </div>
    </section>

    <section class="player-hud">
        <div class="char-panel">
            <div class="char-avatar-frame">
                <img src="{{ asset($character->avatar) }}" class="char-avatar">
            </div>
            <div class="char-name">{{ $character->name }}</div>
            <div style="font-size: 0.8rem; color: #888; margin-top: 5px;">Nível {{ $character->level }}</div>
        </div>

        <div class="combat-center">
            <div>
                <div class="stat-row">
                    <div class="stat-header"><span>Vitalidade</span> <span id="hpText">--</span></div>
                    <div class="stat-track"><div class="stat-fill hp-fill" id="hpFill"></div></div>
                </div>
                <div class="stat-row">
                    <div class="stat-header"><span>Mana</span> <span id="mpText">--</span></div>
                    <div class="stat-track"><div class="stat-fill mp-fill" id="mpFill"></div></div>
                </div>
            </div>
            <div class="skills-grid" id="skillsGrid"></div>
        </div>

        <div class="log-panel" id="battleLog">
            <div class="log-entry log-s">A arena aguarda o sangue...</div>
        </div>
    </section>

    <!-- Modal Vitória -->
    <div class="modal-overlay" id="endModal">
        <div class="victory-box">
            <div class="victory-title">VITÓRIA</div>
            <p style="color: #ccc; margin-bottom: 30px; font-size: 1.1rem;">O sangue dos seus inimigos mancha o chão.</p>
            <!-- Botão corrigido para levar ao Shop -->
            <a href="{{ route('character.shop', $character->id) }}" class="modal-btn btn-win">Ir para o Mercado</a>
        </div>
    </div>

    <!-- Modal Derrota -->
    <div class="modal-overlay" id="deathModal">
        <div class="victory-box">
            <div class="death-title">VOCÊ MORREU</div>
            <p style="color: #ccc; margin-bottom: 30px; font-size: 1.1rem;">Sua lenda termina aqui... por enquanto.</p>
            <button onclick="window.location.reload()" class="modal-btn btn-die">Tentar Novamente</button>
        </div>
    </div>

    <script>
        // --- Configuração Inicial ---
        const HERO = {
            hp: {{ $character->hp }},
            maxHp: {{ $character->hp }},
            mp: {{ $character->mp }},
            maxMp: {{ $character->mp }},
            atk: {{ $character->attack }},
            def: {{ $character->defense }},
            potions: {{ $character->potions ?? 3 }}
        };

        // --- Lista de Inimigos (Ondas) ---
        const WAVES = [
            { name: "Lobo Faminto", hp: 100, maxHp: 100, atk: 12, img: "{{ asset('img/vilain2.jpg') }}" },
            { name: "Draugr Putrefato", hp: 180, maxHp: 180, atk: 18, img: "{{ asset('img/vilain1.jpg') }}" },
            { name: "Troll da Caverna", hp: 350, maxHp: 350, atk: 30, img: "{{ asset('img/vilain3.jpg') }}" }
        ];

        class BattleEngine {
            constructor() {
                this.currentWave = 0;
                this.enemy = null;
                this.turnLocked = false; // Trava para impedir cliques múltiplos
                
                this.ui = {
                    enemyName: document.getElementById('enemyName'),
                    enemySprite: document.getElementById('enemySprite'),
                    enemyFill: document.getElementById('enemyHpFill'),
                    hpFill: document.getElementById('hpFill'),
                    hpText: document.getElementById('hpText'),
                    mpFill: document.getElementById('mpFill'),
                    mpText: document.getElementById('mpText'),
                    waveInd: document.getElementById('waveIndicator'),
                    skills: document.getElementById('skillsGrid'),
                    log: document.getElementById('battleLog'),
                    container: document.getElementById('enemyContainer')
                };

                this.startWave();
                this.updateHeroUI();
                this.renderSkills();
            }

            startWave() {
                if (this.currentWave >= WAVES.length) {
                    this.victory();
                    return;
                }

                // Spawn Enemy
                const template = WAVES[this.currentWave];
                this.enemy = { ...template }; // Clone para não alterar o original
                
                // UI Updates
                this.ui.waveInd.textContent = `Onda ${this.currentWave + 1} / ${WAVES.length}`;
                this.ui.enemyName.textContent = this.enemy.name;
                this.ui.enemySprite.src = this.enemy.img;
                
                // Fallback imagem
                this.ui.enemySprite.onerror = () => this.ui.enemySprite.src = 'https://via.placeholder.com/300?text=Monstro';

                this.updateEnemyUI();
                this.log(`Um <strong>${this.enemy.name}</strong> avança!`, 's');
                
                // Animação de entrada
                this.ui.container.style.opacity = 0;
                this.ui.container.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    this.ui.container.style.opacity = 1;
                    this.ui.container.style.transform = 'scale(1)';
                }, 100);
            }

            renderSkills() {
                const skills = [
                    { id: 'hit', name: 'Ataque', cost: 0, mult: 1 },
                    { id: 'bash', name: 'Golpe Pesado', cost: 10, mult: 1.5 },
                    { id: 'ult', name: 'Executar', cost: 25, mult: 2.5 },
                    { id: 'heal', name: `Poção (${HERO.potions})`, cost: 0, type: 'heal' }
                ];

                this.ui.skills.innerHTML = '';
                skills.forEach(s => {
                    const btn = document.createElement('button'); // Mudei para button para melhor acessibilidade
                    btn.className = 'skill-btn';
                    
                    // Estado bloqueado (turno do inimigo)
                    if(this.turnLocked) btn.classList.add('locked');

                    // Desabilita lógica (sem MP/Poções)
                    if ((s.cost > HERO.mp) || (s.type === 'heal' && HERO.potions <= 0)) {
                        btn.disabled = true;
                    }
                    
                    btn.innerHTML = `<span>${s.name}</span> <span class="skill-cost">${s.cost > 0 ? s.cost + ' MP' : ''}</span>`;
                    
                    btn.onclick = () => {
                        if(!this.turnLocked && !btn.disabled) this.playerTurn(s);
                    };
                    
                    this.ui.skills.appendChild(btn);
                });
            }

            async playerTurn(skill) {
                // Proteção extra contra clique duplo
                if (this.turnLocked) return;
                this.turnLocked = true;
                this.renderSkills(); // Atualiza visual dos botões para "travado"

                // Consumo
                if (skill.cost > 0) HERO.mp -= skill.cost;
                
                if (skill.type === 'heal') {
                    HERO.potions--;
                    const heal = 50;
                    HERO.hp = Math.min(HERO.maxHp, HERO.hp + heal);
                    this.spawnText(heal, 'player', false, true); // Heal text
                    this.log(`Você usou uma poção.`, 'p');
                } else {
                    // Dano
                    const base = HERO.atk * skill.mult;
                    const dmg = Math.floor(base * (Math.random() * 0.4 + 0.8));
                    const crit = Math.random() < 0.15;
                    const finalDmg = crit ? Math.floor(dmg * 1.5) : dmg;

                    this.log(`Você usou ${skill.name}!`, 'p');
                    
                    // Impacto Visual
                    await this.wait(200);
                    this.enemy.hp = Math.max(0, this.enemy.hp - finalDmg);
                    this.spawnText(finalDmg, 'enemy', crit);
                    
                    // FX de Hit
                    this.ui.container.classList.add('shake', 'hit-flash');
                    setTimeout(() => this.ui.container.classList.remove('shake', 'hit-flash'), 400);
                }

                this.updateHeroUI();
                this.updateEnemyUI();
                
                // Verifica Morte do Inimigo
                if (this.enemy.hp <= 0) {
                    this.log(`${this.enemy.name} foi derrotado!`, 's');
                    await this.wait(1000);
                    this.currentWave++;
                    this.turnLocked = false; // Libera para proxima onda
                    this.startWave();
                } else {
                    // Turno do Inimigo
                    setTimeout(() => this.enemyTurn(), 1000);
                }
            }

            async enemyTurn() {
                // Se o jogador já morreu (bug prevent), não faz nada
                if(HERO.hp <= 0) return;

                const dmg = Math.floor(this.enemy.atk * (Math.random() * 0.4 + 0.8));
                const actualDmg = Math.max(1, dmg - Math.floor(HERO.def * 0.2));

                // Animação de ataque inimigo
                this.ui.container.style.transform = 'scale(1.1) translateY(10px)';
                setTimeout(() => this.ui.container.style.transform = 'scale(1)', 200);

                await this.wait(300);
                HERO.hp = Math.max(0, HERO.hp - actualDmg);
                this.spawnText(actualDmg, 'player');
                this.log(`${this.enemy.name} causou ${actualDmg} de dano!`, 'e');

                // Screen Shake no jogador
                document.body.classList.add('shake');
                setTimeout(() => document.body.classList.remove('shake'), 400);

                this.updateHeroUI();

                if (HERO.hp <= 0) {
                    this.log("Você caiu em batalha...", 'e');
                    await this.wait(1000);
                    this.defeat();
                } else {
                    // MP Regen
                    HERO.mp = Math.min(HERO.maxMp, HERO.mp + 5);
                    this.updateHeroUI();
                    this.turnLocked = false; // Devolve o turno
                    this.renderSkills(); // Destrava botões
                }
            }

            spawnText(val, target, crit, heal) {
                const el = document.createElement('div');
                el.textContent = val;
                
                // Classes base
                let classes = `dmg-float`;
                
                // Lógica de cores
                if (heal) {
                    el.style.color = '#2ecc71';
                    el.textContent = "+" + val;
                } else if (target === 'player') {
                    classes += ' dmg-player';
                    el.style.color = '#e74c3c'; // Vermelho player hit
                } else {
                    classes += ' dmg-enemy';
                    if(crit) classes += ' dmg-crit';
                }
                
                el.className = classes;

                // Posicionamento Robusto
                const elementToTarget = target === 'enemy' ? this.ui.container : this.ui.hpFill;
                const rect = elementToTarget.getBoundingClientRect();
                const randX = (Math.random() - 0.5) * 50;
                
                // Se o rect estiver zerado (elemento escondido), usa centro da tela como fallback
                const top = rect.height > 0 ? rect.top : window.innerHeight / 2;
                const left = rect.width > 0 ? rect.left + rect.width/2 : window.innerWidth / 2;

                el.style.left = (left + randX) + 'px';
                el.style.top = (top) + 'px';
                
                document.body.appendChild(el);
                setTimeout(() => el.remove(), 800);
            }

            updateHeroUI() {
                const hpPct = (HERO.hp / HERO.maxHp) * 100;
                const mpPct = (HERO.mp / HERO.maxMp) * 100;
                
                this.ui.hpFill.style.width = `${Math.max(0, hpPct)}%`;
                this.ui.hpText.textContent = `${Math.floor(HERO.hp)}/${HERO.maxHp}`;
                
                this.ui.mpFill.style.width = `${Math.max(0, mpPct)}%`;
                this.ui.mpText.textContent = `${Math.floor(HERO.mp)}/${HERO.maxMp}`;
            }

            updateEnemyUI() {
                const pct = (this.enemy.hp / this.enemy.maxHp * 100);
                this.ui.enemyFill.style.width = `${Math.max(0, pct)}%`;
            }

            log(msg, type) {
                const d = document.createElement('div');
                d.className = `log-entry log-${type}`;
                d.innerHTML = msg;
                this.ui.log.appendChild(d);
                this.ui.log.scrollTop = this.ui.log.scrollHeight;
            }

            victory() {
                document.getElementById('endModal').classList.add('active');
                
                // Redireciona automaticamente após 3 segundos
                setTimeout(() => {
                    // CORREÇÃO AQUI: character.shop
                    window.location.href = "{{ route('character.shop', $character->id) }}";
                }, 3000);
            }
            
            defeat() {
                document.getElementById('deathModal').classList.add('active');
            }

            wait(ms) { return new Promise(r => setTimeout(r, ms)); }
        }

        document.addEventListener('DOMContentLoaded', () => new BattleEngine());
    </script>
</body>
</html>