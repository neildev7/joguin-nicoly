<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | Terras Sombrias</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* --- Estilo Vinland Dark --- */
            --bg-deep: #050505;
            --glass-panel: rgba(15, 12, 10, 0.9); /* Mais opaco/madeira */
            --glass-border: rgba(168, 178, 186, 0.2); /* Aço */
            
            --gold-primary: #c5a059;
            --gold-glow: rgba(197, 160, 89, 0.3);
            
            --danger: #8a1c1c; /* Sangue */
            --danger-bright: #ff4d4d;
            
            --mana: #4a6fa5;
            --mana-dark: #2c3e50;
            
            --text-main: #dcd6c8; /* Pergaminho */
            --text-muted: #8899a6;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-deep);
            /* Background da Fase 2 - Pode ser diferente da Fase 1 se quiser */
            background: url("{{ asset('img/background.gif') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            overflow: hidden;
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        body::after {
            content: ''; position: fixed; inset: 0;
            background: rgba(0,0,0,0.7); z-index: -1; /* Mais escuro para a Fase 2 */
        }

        /* --- Tela de Introdução --- */
        #intro-layer {
            position: fixed; inset: 0; z-index: 200;
            background: #000;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 40px; text-align: center;
            transition: opacity 1.5s ease-out;
        }
        
        .intro-text {
            font-family: 'Cinzel', serif; font-size: 1.5rem; color: var(--text-main);
            max-width: 800px; line-height: 1.6; margin-bottom: 40px;
            opacity: 0; animation: fadeUp 1s forwards 0.5s;
        }
        
        .intro-title {
            font-family: 'Cinzel', serif; font-size: 4rem; color: var(--danger);
            text-transform: uppercase; letter-spacing: 10px;
            opacity: 0; transform: scale(0.8);
            text-shadow: 0 0 20px var(--danger);
        }
        .intro-title.show { animation: titleReveal 2s forwards; }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes titleReveal { 0% { opacity: 0; transform: scale(0.8); } 50% { opacity: 1; transform: scale(1.1); } 100% { opacity: 1; transform: scale(1); } }


        /* --- Indicador de Onda --- */
        .wave-indicator {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            background: var(--glass-panel); border: 1px solid var(--gold-primary);
            padding: 10px 30px; border-radius: 2px;
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.2rem;
            color: var(--gold-primary); box-shadow: 0 0 15px rgba(0,0,0,0.5);
            z-index: 20;
            opacity: 0; transition: opacity 1s;
        }

        /* --- Palco da Batalha --- */
        .battle-stage {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            perspective: 1000px;
            opacity: 0; transition: opacity 1s;
        }

        .enemy-container {
            position: relative;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .enemy-sprite {
            width: 320px; height: 320px;
            object-fit: contain;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.9));
            animation: hoverEnemy 4s ease-in-out infinite;
        }
        .hit-flash .enemy-sprite { filter: brightness(5) sepia(1) hue-rotate(-50deg) saturate(5); }

        @keyframes hoverEnemy { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

        .enemy-info {
            position: absolute; top: -70px; left: 50%; transform: translateX(-50%);
            width: 350px; text-align: center;
        }

        .enemy-name {
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.6rem; color: var(--danger-bright);
            text-shadow: 0 2px 5px #000; letter-spacing: 2px; margin-bottom: 8px;
        }

        .bar-track-enemy {
            height: 10px; background: #111; border: 1px solid #444;
        }
        .bar-fill-enemy {
            height: 100%; background: var(--danger);
            width: 100%; transition: width 0.3s ease;
            box-shadow: 0 0 10px var(--danger);
        }

        /* --- HUD do Jogador --- */
        .player-hud {
            height: 280px;
            background: var(--glass-panel);
            border-top: 2px solid var(--glass-border);
            display: grid;
            grid-template-columns: 250px 1fr 300px;
            padding: 20px 40px;
            gap: 40px;
            box-shadow: 0 -10px 50px rgba(0,0,0,0.9);
            position: relative; z-index: 10;
            opacity: 0; transition: opacity 1s;
        }

        .char-panel {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            border-right: 1px solid rgba(255,255,255,0.05); padding-right: 20px;
        }
        .char-avatar-frame {
            width: 100px; height: 100px;
            border: 3px double var(--gold-primary);
            overflow: hidden; margin-bottom: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            background: #000;
        }
        .char-avatar { width: 100%; height: 100%; object-fit: cover; filter: sepia(0.2); }
        .char-name { font-family: 'Cinzel', serif; font-size: 1.1rem; color: var(--gold-primary); text-transform: uppercase; }

        .combat-center { display: flex; flex-direction: column; justify-content: space-between; }

        .stat-row { margin-bottom: 15px; }
        .stat-header { display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 5px; color: #aaa; text-transform: uppercase; letter-spacing: 1px; font-family: 'Cinzel', serif; }
        .stat-track { height: 8px; background: #000; border: 1px solid #333; overflow: hidden; }
        .stat-fill { height: 100%; width: 100%; transition: width 0.4s; }
        .hp-fill { background: linear-gradient(90deg, #8a1c1c, #b71c1c); }
        .mp-fill { background: linear-gradient(90deg, #2c3e50, #4a6fa5); }
        .xp-fill { background: var(--gold-primary); height: 4px; margin-top: 5px; }

        .skills-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .skill-btn {
            background: linear-gradient(to bottom, #222, #151515);
            border: 1px solid #444;
            color: var(--text-main);
            padding: 15px;
            font-family: 'Cinzel', serif; font-weight: bold;
            cursor: pointer; transition: 0.2s;
            display: flex; justify-content: space-between; align-items: center;
            text-shadow: 1px 1px 0 #000;
        }
        .skill-btn:hover:not(:disabled) {
            background: #333; border-color: var(--gold-primary); color: #fff;
            transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .skill-btn:disabled { opacity: 0.4; cursor: not-allowed; filter: grayscale(1); }
        
        .skill-btn.locked { opacity: 0.7; cursor: wait; }
        .skill-cost { font-size: 0.7rem; color: var(--mana); font-family: 'Lato', sans-serif; }

        .log-panel {
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 15px;
            overflow-y: auto;
            font-size: 0.85rem;
            font-family: 'Lato', sans-serif;
            display: flex; flex-direction: column; justify-content: flex-end;
        }
        .log-entry { margin-bottom: 6px; opacity: 0; animation: slideIn 0.3s forwards; border-left: 2px solid transparent; padding-left: 8px; }
        .log-p { border-color: var(--gold-primary); color: #e0e0e0; }
        .log-e { border-color: var(--danger); color: #ff9999; }
        .log-s { border-color: #666; color: #aaa; font-style: italic; }
        .log-crit { border-color: #ffeb3b; color: #ffeb3b; font-weight: bold; }
        .log-lvlup { border-color: #fff; color: #fff; text-transform: uppercase; font-weight: bold; background: rgba(255,255,255,0.1); }
        
        @keyframes slideIn { from { opacity: 0; transform: translateX(-5px); } to { opacity: 1; transform: translateX(0); } }

        /* Efeitos */
        .dmg-float {
            position: absolute; pointer-events: none;
            font-family: 'Cinzel', serif; font-weight: 900; font-size: 3rem;
            animation: floatUp 0.8s ease-out forwards; z-index: 100;
            text-shadow: 2px 2px 0 #000;
        }
        .dmg-p { color: #fff; }
        .dmg-e { color: var(--danger-bright); font-size: 4rem; }
        .dmg-c { color: var(--gold-primary); font-size: 5rem; }
        .dmg-h { color: #4ade80; }
        
        @keyframes floatUp { 0% { transform: translate(-50%, 0) scale(0.5); opacity: 0; } 20% { transform: translate(-50%, -40px) scale(1.2); opacity: 1; } 100% { transform: translate(-50%, -100px) scale(1); opacity: 0; } }

        .shake { animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both; }
        @keyframes shake { 10%, 90% { transform: translateX(-2px); } 20%, 80% { transform: translateX(4px); } 30%, 50%, 70% { transform: translateX(-6px); } 40%, 60% { transform: translateX(6px); } }

        /* Modais */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 300;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: 0.5s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        
        .victory-box { text-align: center; transform: scale(0.8); transition: 0.5s; }
        .modal-overlay.active .victory-box { transform: scale(1); }
        
        .victory-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--gold-primary); text-shadow: 0 0 30px var(--gold-primary); margin-bottom: 20px; }
        .death-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--danger); text-shadow: 0 0 30px var(--danger); margin-bottom: 20px; }
        
        .modal-btn {
            background: transparent; border: 2px solid; 
            padding: 15px 40px; font-size: 1.2rem; font-family: 'Cinzel', serif; font-weight: bold;
            cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; margin-top: 20px;
        }
        .btn-win { color: var(--gold-primary); border-color: var(--gold-primary); }
        .btn-win:hover { background: var(--gold-primary); color: #000; box-shadow: 0 0 30px var(--gold-glow); }
        .btn-die { color: var(--danger); border-color: var(--danger); }
        .btn-die:hover { background: var(--danger); color: #fff; box-shadow: 0 0 30px var(--danger); }

        @media (max-width: 900px) {
            .player-hud { grid-template-columns: 1fr; height: auto; padding: 15px; gap: 15px; }
            .char-panel, .log-panel { display: none; }
            .enemy-sprite { width: 220px; height: 220px; }
            .enemy-info { top: -60px; width: 280px; }
            .battle-stage { align-items: flex-end; padding-bottom: 20px; }
        }
    </style>
</head>
<body>

    <!-- Tela de Intro -->
    <div id="intro-layer">
        <p class="intro-text" id="introText"></p>
        <h1 class="intro-title" id="introTitle">FASE 2: AS SOMBRAS</h1>
    </div>

    <div class="wave-indicator" id="waveIndicator">Onda 1 / 3</div>

    <section class="battle-stage" id="battleStage">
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

    <section class="player-hud" id="playerHud">
        <div class="char-panel">
            <div class="char-avatar-frame">
                <img src="{{ asset($character->avatar) }}" class="char-avatar">
            </div>
            <div class="char-name">{{ $character->name }}</div>
            <div style="font-size: 0.8rem; color: #888; margin-top: 5px;">Nível <span id="lvlDisplay">{{ $character->level }}</span></div>
            <div style="color: #c5a059; margin-top: 5px;">💰 <span id="goldDisplay">{{ $character->gold ?? 0 }}</span></div>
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
                <div class="stat-track xp-fill" style="height: 4px; background: #333; border:none;">
                    <div class="stat-fill" id="xpFill" style="background: var(--gold-primary);"></div>
                </div>
            </div>
            <div class="skills-grid" id="skillsGrid"></div>
        </div>

        <div class="log-panel" id="battleLog">
            <div class="log-entry log-s">O ar está pesado. Algo se aproxima...</div>
        </div>
    </section>

    <div class="modal-overlay" id="endModal">
        <div class="victory-box">
            <div class="victory-title">FASE CONCLUÍDA</div>
            <p style="color: #ccc; margin-bottom: 30px; font-size: 1.1rem;">As sombras recuam. O mercador aguarda.</p>
            <a href="{{ route('character.shop', ['id' => $character->id, 'next_stage' => 'play3']) }}" class="modal-btn btn-win">Visitar Mercador</a>
        </div>
    </div>

    <div class="modal-overlay" id="deathModal">
        <div class="victory-box">
            <div class="death-title">VOCÊ MORREU</div>
            <p style="color: #ccc; margin-bottom: 30px; font-size: 1.1rem;">Sua jornada termina na escuridão.</p>
            <button onclick="window.location.reload()" class="modal-btn btn-die">Tentar Novamente</button>
        </div>
    </div>

    <script>
        // --- Dados e Config ---
        const HERO = {
            id: {{ $character->id }},
            name: "{{ $character->name }}",
            level: {{ $character->level }},
            hp: {{ $character->hp }},
            maxHp: {{ $character->hp }},
            mp: {{ $character->mp }},
            maxMp: {{ $character->mp }},
            xp: {{ $character->exp ?? 0 }},
            nextXp: {{ 100 * $character->level }}, // Exemplo simplificado
            atk: {{ $character->attack }},
            def: {{ $character->defense }},
            spAtk: {{ $character->special_attack }},
            gold: {{ $character->gold ?? 0 }},
            potions: {{ $character->potions ?? 3 }}
        };

        const ENEMIES = [
            { name: "Cavaleiro Caído", hp: 200, maxHp: 200, atk: 25, xp: 150, gold: 50, img: "{{ asset('img/knight.png') }}" },
            { name: "Mago Sombrio", hp: 180, maxHp: 180, atk: 35, xp: 200, gold: 75, img: "{{ asset('img/wizard.png') }}" },
            { name: "Lorde Demônio", hp: 450, maxHp: 450, atk: 45, xp: 500, gold: 200, img: "{{ asset('img/demon.png') }}" }
        ];

        const STORY_TEXT = `Após a vitória inicial, ${HERO.name} viaja para as Terras Sombrias do Norte. Um mal antigo despertou, e novos desafios o aguardam...`;

        // --- Sistema de Jogo ---
        class Game {
            constructor() {
                this.wave = 0;
                this.enemy = null;
                this.turnLocked = false;
                
                this.ui = {
                    introLayer: document.getElementById('intro-layer'),
                    introText: document.getElementById('introText'),
                    introTitle: document.getElementById('introTitle'),
                    battleStage: document.getElementById('battleStage'),
                    playerHud: document.getElementById('playerHud'),
                    waveInd: document.getElementById('waveIndicator'),
                    
                    // Battle Elements
                    enemyName: document.getElementById('enemyName'),
                    enemySprite: document.getElementById('enemySprite'),
                    enemyFill: document.getElementById('enemyHpFill'),
                    hpFill: document.getElementById('hpFill'),
                    hpText: document.getElementById('hpText'),
                    mpFill: document.getElementById('mpFill'),
                    mpText: document.getElementById('mpText'),
                    xpFill: document.getElementById('xpFill'),
                    gold: document.getElementById('goldDisplay'),
                    lvl: document.getElementById('lvlDisplay'),
                    
                    container: document.getElementById('enemyContainer'),
                    skills: document.getElementById('skillsGrid'),
                    log: document.getElementById('battleLog')
                };

                this.runIntro();
            }

            // --- Intro Sequencer ---
            runIntro() {
                let i = 0;
                const typeWriter = () => {
                    if (i < STORY_TEXT.length) {
                        this.ui.introText.innerHTML += STORY_TEXT.charAt(i);
                        i++;
                        setTimeout(typeWriter, 30);
                    } else {
                        setTimeout(() => {
                            this.ui.introTitle.classList.add('show');
                            setTimeout(() => this.startBattle(), 2500);
                        }, 500);
                    }
                };
                typeWriter();
            }

            startBattle() {
                // Fade Out Intro
                this.ui.introLayer.style.opacity = 0;
                setTimeout(() => {
                    this.ui.introLayer.remove();
                    this.ui.battleStage.style.opacity = 1;
                    this.ui.playerHud.style.opacity = 1;
                    this.ui.waveInd.style.opacity = 1;
                    this.loadWave();
                }, 1500);
            }

            // --- Battle Logic ---
            loadWave() {
                if (this.wave >= ENEMIES.length) {
                    this.victory();
                    return;
                }

                const template = ENEMIES[this.wave];
                this.enemy = { ...template };
                
                this.ui.waveInd.textContent = `Onda ${this.wave + 1} / ${ENEMIES.length}`;
                this.ui.enemyName.textContent = this.enemy.name;
                this.ui.enemySprite.src = this.enemy.img;
                this.ui.enemySprite.onerror = () => this.ui.enemySprite.src = 'https://via.placeholder.com/300?text=Chefe';
                
                this.updateUI();
                this.renderSkills();
                this.log(`<strong>${this.enemy.name}</strong> bloqueia o caminho!`, 's');
                
                // Animation Entry
                this.ui.container.style.opacity = 0;
                this.ui.container.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    this.ui.container.style.opacity = 1;
                    this.ui.container.style.transform = 'scale(1)';
                }, 100);
            }

            renderSkills() {
                const skills = [
                    { id: 'atk', name: 'Ataque', cost: 0, mult: 1, stat: 'atk' },
                    { id: 'skill', name: 'Magia', cost: 15, mult: 1.5, stat: 'spAtk' },
                    { id: 'ult', name: 'Ultimate', cost: 40, mult: 2.5, stat: 'spAtk' },
                    { id: 'heal', name: `Poção (${HERO.potions})`, cost: 0, type: 'heal' }
                ];

                this.ui.skills.innerHTML = '';
                skills.forEach(s => {
                    const btn = document.createElement('button');
                    btn.className = 'skill-btn';
                    
                    // Check locked status
                    if (this.turnLocked) btn.classList.add('locked');
                    
                    // Check resources
                    if (s.cost > HERO.mp || (s.type === 'heal' && HERO.potions <= 0)) {
                        btn.disabled = true;
                    }

                    btn.innerHTML = `<span>${s.name}</span> <span class="skill-cost">${s.cost > 0 ? s.cost + ' MP' : ''}</span>`;
                    
                    btn.onclick = () => {
                        if (!this.turnLocked && !btn.disabled) this.playerTurn(s);
                    };
                    this.ui.skills.appendChild(btn);
                });
            }

            async playerTurn(skill) {
                this.turnLocked = true;
                this.renderSkills(); // Update UI lock

                if (skill.cost > 0) HERO.mp -= skill.cost;

                if (skill.type === 'heal') {
                    HERO.potions--;
                    const heal = 80;
                    HERO.hp = Math.min(HERO.maxHp, HERO.hp + heal);
                    this.spawnText(heal, 'p', false, true);
                    this.log(`${HERO.name} usa uma poção.`, 'p');
                } else {
                    // Dano
                    const power = skill.stat === 'atk' ? HERO.atk : HERO.spAtk;
                    const base = power * skill.mult;
                    const dmg = Math.floor(base * (Math.random() * 0.4 + 0.8));
                    const crit = Math.random() < 0.2;
                    const finalDmg = crit ? Math.floor(dmg * 1.5) : dmg;

                    this.log(`${HERO.name} usa <strong>${skill.name}</strong>!`, 'p');
                    
                    await this.wait(300);
                    this.enemy.hp = Math.max(0, this.enemy.hp - finalDmg);
                    this.spawnText(finalDmg, 'e', crit);
                    this.ui.container.classList.add('shake', 'hit-flash');
                    setTimeout(() => this.ui.container.classList.remove('shake', 'hit-flash'), 400);
                }

                this.updateUI();

                if (this.enemy.hp <= 0) {
                    await this.wait(500);
                    this.winWave();
                } else {
                    setTimeout(() => this.enemyTurn(), 1200);
                }
            }

            async enemyTurn() {
                if (HERO.hp <= 0) return;

                const dmg = Math.floor(this.enemy.atk * (Math.random() * 0.4 + 0.8));
                const actualDmg = Math.max(1, dmg - Math.floor(HERO.def * 0.2));

                this.ui.container.style.transform = 'scale(1.1)';
                setTimeout(() => this.ui.container.style.transform = 'scale(1)', 200);

                await this.wait(300);
                HERO.hp = Math.max(0, HERO.hp - actualDmg);
                this.spawnText(actualDmg, 'p');
                this.log(`${this.enemy.name} ataca!`, 'e');
                document.body.classList.add('shake');
                setTimeout(() => document.body.classList.remove('shake'), 400);

                this.updateUI();

                if (HERO.hp <= 0) {
                    await this.wait(1000);
                    document.getElementById('deathModal').classList.add('active');
                } else {
                    HERO.mp = Math.min(HERO.maxMp, HERO.mp + 3); // MP Regen
                    this.turnLocked = false;
                    this.updateUI();
                    this.renderSkills();
                }
            }

            async winWave() {
                this.log(`${this.enemy.name} foi derrotado!`, 's');
                
                // Rewards
                const goldGain = ENEMIES[this.wave].gold;
                const xpGain = ENEMIES[this.wave].xp;
                HERO.gold += goldGain;
                this.gainXp(xpGain);
                
                this.log(`+${goldGain} Ouro | +${xpGain} XP`, 'log-crit');
                this.updateUI();
                
                // Save Progress
                await this.saveProgress();

                await this.wait(1500);
                this.wave++;
                this.turnLocked = false;
                this.loadWave();
            }

            gainXp(amount) {
                HERO.xp += amount;
                if (HERO.xp >= HERO.nextXp) {
                    HERO.xp -= HERO.nextXp;
                    HERO.level++;
                    HERO.nextXp = Math.floor(HERO.nextXp * 1.5);
                    HERO.maxHp += 20; HERO.hp = HERO.maxHp;
                    HERO.maxMp += 10; HERO.mp = HERO.maxMp;
                    HERO.atk += 5;
                    HERO.spAtk += 5;
                    this.log(`LEVEL UP! NÍVEL ${HERO.level}!`, 'log-lvlup');
                }
            }

            async saveProgress() {
                try {
                    await fetch("{{ route('character.saveProgress', $character->id) }}", {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                        },
                        body: JSON.stringify({
                            hp: HERO.hp, mp: HERO.mp, xp: HERO.xp, level: HERO.level,
                            gold: HERO.gold, potions: HERO.potions
                        })
                    });
                } catch (e) { console.error("Save failed", e); }
            }

            // --- Helpers ---
            spawnText(val, target, crit, heal) {
                const el = document.createElement('div');
                el.textContent = val;
                el.className = 'dmg-float';
                
                if (heal) { el.classList.add('dmg-h'); el.textContent = "+" + val; }
                else if (target === 'p') { el.classList.add('dmg-p'); el.style.color = '#e74c3c'; }
                else { 
                    el.classList.add('dmg-e'); 
                    if (crit) el.classList.add('dmg-c');
                }

                const rect = target === 'e' ? this.ui.container.getBoundingClientRect() : this.ui.hpFill.getBoundingClientRect();
                const rand = (Math.random() - 0.5) * 60;
                
                el.style.left = (rect.left + rect.width/2 + rand) + 'px';
                el.style.top = (rect.top) + 'px';
                document.body.appendChild(el);
                setTimeout(() => el.remove(), 800);
            }

            updateUI() {
                this.ui.hpFill.style.width = (HERO.hp / HERO.maxHp * 100) + '%';
                this.ui.hpText.textContent = `${Math.floor(HERO.hp)}/${HERO.maxHp}`;
                this.ui.mpFill.style.width = (HERO.mp / HERO.maxMp * 100) + '%';
                this.ui.mpText.textContent = `${Math.floor(HERO.mp)}/${HERO.maxMp}`;
                
                const enemyPct = this.enemy ? (this.enemy.hp / this.enemy.maxHp * 100) : 0;
                this.ui.enemyFill.style.width = enemyPct + '%';

                this.ui.gold.textContent = HERO.gold;
                this.ui.lvl.textContent = HERO.level;
                
                // XP Bar (Optional visual)
                if(this.ui.xpFill) this.ui.xpFill.style.width = (HERO.xp / HERO.nextXp * 100) + '%';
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
            }

            wait(ms) { return new Promise(r => setTimeout(r, ms)); }
        }

        document.addEventListener('DOMContentLoaded', () => new Game());
    </script>
</body>
</html>