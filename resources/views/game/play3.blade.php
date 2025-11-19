<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | O Confronto Final</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            /* --- PALETA FINAL (Fogo e Escuridão) --- */
            --bg-deep: #050000;
            --glass-panel: rgba(20, 5, 5, 0.9);
            --glass-border: rgba(255, 100, 100, 0.2);
            
            --gold-primary: #c5a059;
            --gold-glow: rgba(197, 160, 89, 0.5);
            
            --danger: #ff0000;
            --danger-dark: #8a0000;
            --void-purple: #8e44ad;
            
            --text-main: #dcd6c8;
            --text-muted: #a68888;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Crimson Text', serif;
            background-color: var(--bg-deep);
            /* Fundo dramático */
            background: url("{{ asset('img/giphy3.gif') }}") no-repeat center center fixed;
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
            background: rgba(20, 0, 0, 0.6); /* Tintura vermelha escura */
            z-index: -1;
        }

        /* --- Partículas de Brasas --- */
        .ember {
            position: absolute; width: 4px; height: 4px; background: #ff4500;
            border-radius: 50%; box-shadow: 0 0 10px #ff4500;
            animation: rise 10s linear infinite;
            bottom: -10px; pointer-events: none; z-index: -1;
        }
        @keyframes rise { 
            0% { transform: translateY(0) scale(1); opacity: 1; } 
            100% { transform: translateY(-100vh) scale(0); opacity: 0; } 
        }

        /* --- Intro Screen --- */
        #intro-layer {
            position: fixed; inset: 0; z-index: 200;
            background: #000;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 40px; text-align: center; transition: opacity 2s ease-out;
        }
        .intro-text {
            font-family: 'Cinzel', serif; font-size: 1.4rem; color: var(--text-main);
            max-width: 800px; line-height: 1.6; margin-bottom: 40px;
            opacity: 0; animation: fadeUp 1s forwards 0.5s;
        }
        .intro-title {
            font-family: 'Cinzel', serif; font-size: 5rem; color: var(--danger);
            text-transform: uppercase; letter-spacing: 15px;
            opacity: 0; transform: scale(0.9);
            text-shadow: 0 0 30px var(--danger-dark);
        }
        .intro-title.show { animation: titlePulse 3s infinite alternate, fadeIn 2s forwards; }

        @keyframes fadeIn { to { opacity: 1; } }
        @keyframes titlePulse { from { text-shadow: 0 0 20px var(--danger-dark); } to { text-shadow: 0 0 50px var(--danger); } }

        /* --- Boss Indicator --- */
        .boss-indicator {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            font-family: 'Cinzel', serif; font-weight: 900; font-size: 2rem;
            color: var(--danger); text-shadow: 0 0 10px #000;
            z-index: 20; letter-spacing: 5px;
            border-bottom: 2px solid var(--danger); padding-bottom: 5px;
        }

        /* --- Stage --- */
        .battle-stage {
            flex: 1; display: flex; justify-content: center; align-items: center;
            position: relative; perspective: 1000px;
        }

        .enemy-container { text-align: center; transition: transform 0.3s ease; position: relative; }
        
        .enemy-sprite {
            width: 380px; height: 380px;
            object-fit: contain;
            filter: drop-shadow(0 0 50px rgba(255, 0, 0, 0.2));
            animation: bossFloat 6s ease-in-out infinite;
        }
        .hit-flash .enemy-sprite { filter: brightness(10) sepia(1) hue-rotate(-50deg) saturate(5); }
        
        @keyframes bossFloat { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-20px) scale(1.05); } }

        .enemy-info { position: absolute; top: -60px; left: 50%; transform: translateX(-50%); width: 400px; }
        .enemy-name { font-family: 'Cinzel', serif; font-size: 1.8rem; color: var(--danger); text-shadow: 0 0 10px #000; font-weight: bold; margin-bottom: 5px; }
        
        .bar-track-boss { height: 16px; background: #111; border: 2px solid #555; box-shadow: 0 0 15px rgba(0,0,0,0.8); }
        .bar-fill-boss {
            height: 100%; width: 100%; background: linear-gradient(90deg, var(--danger-dark), var(--danger));
            box-shadow: 0 0 20px var(--danger); transition: width 0.5s ease;
        }

        /* --- HUD --- */
        .player-hud {
            height: 280px; background: var(--glass-panel);
            border-top: 3px solid var(--danger-dark);
            display: grid; grid-template-columns: 250px 1fr 300px;
            padding: 20px 40px; gap: 40px;
            box-shadow: 0 -20px 100px #000; position: relative; z-index: 10;
        }

        .char-panel { display: flex; flex-direction: column; align-items: center; border-right: 1px solid rgba(255,255,255,0.1); padding-right: 20px; }
        .char-avatar-frame {
            width: 100px; height: 100px; border-radius: 50%;
            border: 3px solid var(--gold-primary); overflow: hidden;
            box-shadow: 0 0 20px var(--gold-glow); background: #000; margin-bottom: 10px;
        }
        .char-avatar { width: 100%; height: 100%; object-fit: cover; }
        .char-name { font-family: 'Cinzel', serif; font-size: 1.2rem; color: var(--gold-primary); }

        .combat-center { display: flex; flex-direction: column; justify-content: space-between; }
        
        .stat-track { height: 10px; background: #000; border: 1px solid #444; position: relative; margin-bottom: 15px; }
        .stat-fill { height: 100%; width: 100%; transition: width 0.4s; }
        .hp-fill { background: var(--danger); }
        .mp-fill { background: var(--mana); }
        .stat-label { position: absolute; top: -18px; left: 0; font-size: 0.8rem; color: #aaa; font-family: 'Cinzel', serif; }

        .skills-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .skill-btn {
            background: rgba(30, 10, 10, 0.8); border: 1px solid var(--danger-dark);
            color: var(--text-main); padding: 18px;
            font-family: 'Cinzel', serif; font-weight: bold; cursor: pointer;
            transition: 0.2s; text-shadow: 1px 1px 0 #000; position: relative;
        }
        .skill-btn:hover:not(:disabled) {
            background: var(--danger-dark); color: #fff; transform: scale(1.02); box-shadow: 0 0 20px var(--danger-dark);
        }
        .skill-btn:disabled { opacity: 0.3; filter: grayscale(1); cursor: not-allowed; }
        .skill-cost { position: absolute; top: 2px; right: 5px; font-size: 0.7rem; color: var(--mana); font-family: 'Lato', sans-serif; }

        .log-panel {
            background: rgba(0,0,0,0.6); border: 1px solid var(--danger-dark);
            padding: 15px; overflow-y: auto; font-size: 0.9rem;
            display: flex; flex-direction: column; justify-content: flex-end;
            font-family: 'Crimson Text', serif;
        }
        .log-entry { margin-bottom: 5px; opacity: 0; animation: slideIn 0.3s forwards; }
        .log-boss { color: var(--danger); font-weight: bold; text-transform: uppercase; }
        .log-sys { color: #666; font-style: italic; }
        
        @keyframes slideIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }

        /* Dano */
        .dmg-float {
            position: absolute; font-family: 'Cinzel', serif; font-weight: 900; font-size: 4rem;
            animation: floatUp 1s forwards; z-index: 100; text-shadow: 0 0 10px #000; pointer-events: none;
        }
        .dmg-crit { color: #ffeb3b; font-size: 6rem; }
        .dmg-normal { color: #fff; }
        .dmg-enemy { color: var(--danger); }
        @keyframes floatUp { to { transform: translate(-50%, -100px); opacity: 0; } }

        .shake { animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both; }
        @keyframes shake { 10%, 90% { transform: translate3d(-4px, 0, 0); } 20%, 80% { transform: translate3d(8px, 0, 0); } 30%, 50%, 70% { transform: translate3d(-8px, 0, 0); } 40%, 60% { transform: translate3d(8px, 0, 0); } }

        /* --- End Game Modal --- */
        .modal-overlay {
            position: fixed; inset: 0; background: #000; z-index: 500;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: opacity 2s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        
        .secret-box {
            text-align: center; max-width: 800px;
            border: 2px solid var(--gold-primary); padding: 60px;
            background: rgba(10, 10, 10, 0.9);
            box-shadow: 0 0 100px var(--gold-glow);
        }
        .victory-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--gold-primary); margin-bottom: 40px; }
        .secret-text { font-family: 'monospace'; font-size: 1.5rem; color: #fff; min-height: 1.5em; }
        .cursor { animation: blink 1s infinite; }
        @keyframes blink { 50% { opacity: 0; } }

        @media (max-width: 900px) {
            .player-hud { grid-template-columns: 1fr; height: auto; gap: 20px; }
            .char-panel, .log-panel { display: none; }
            .enemy-sprite { width: 250px; height: 250px; }
            .intro-title { font-size: 3rem; letter-spacing: 5px; }
        }
    </style>
</head>
<body>

    <!-- Intro -->
    <div id="intro-layer">
        <p class="intro-text" id="introText"></p>
        <h1 class="intro-title" id="introTitle">O FIM DE TUDO</h1>
    </div>

    <!-- Particles -->
    <div id="embers-container"></div>

    <div class="boss-indicator">BOSS FINAL</div>

    <section class="battle-stage" id="battleStage">
        <div class="enemy-container" id="enemyContainer">
            <div class="enemy-info">
                <div class="enemy-name" id="enemyName">...</div>
                <div class="bar-track-boss">
                    <div class="bar-fill-boss" id="enemyHpFill"></div>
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
            <div style="font-size: 0.9rem; color: #888;">LVL <span id="lvlDisplay">{{ $character->level }}</span></div>
        </div>

        <div class="combat-center">
            <div style="margin-bottom: 20px;">
                <div class="stat-track">
                    <span class="stat-label">VITALIDADE</span>
                    <div class="stat-fill hp-fill" id="hpFill"></div>
                </div>
                <div class="stat-track">
                    <span class="stat-label">PODER (MP)</span>
                    <div class="stat-fill mp-fill" id="mpFill"></div>
                </div>
            </div>
            <div class="skills-grid" id="skillsGrid"></div>
        </div>

        <div class="log-panel" id="battleLog">
            <div class="log-entry log-sys">O abismo olha para você...</div>
        </div>
    </section>

    <!-- Modal Final -->
    <div class="modal-overlay" id="endModal">
        <div class="secret-box">
            <h1 class="victory-title">DESTINO CUMPRIDO</h1>
            <p style="color: #aaa; margin-bottom: 30px;">Você derrotou o impossível. Mas qual é a verdade?</p>
            <div class="secret-text" id="secretText"><span class="cursor">|</span></div>
            <br><br>
            <button onclick="window.location.href='/'" class="skill-btn" style="display:none; margin: 0 auto;" id="homeBtn">Reiniciar Ciclo</button>
        </div>
    </div>

    <script>
        // Config
        const HERO = {
            id: {{ $character->id }},
            name: "{{ $character->name }}",
            hp: {{ $character->hp }}, maxHp: {{ $character->hp }},
            mp: {{ $character->mp }}, maxMp: {{ $character->mp }},
            atk: {{ $character->attack }}, def: {{ $character->defense }},
            spAtk: {{ $character->special_attack }},
            potions: {{ $character->potions ?? 3 }}
        };

        // Chefes Finais
        const BOSSES = [
            { name: "Behemoth de Magma", hp: 600, maxHp: 600, atk: 50, img: "{{ asset('img/behemoth.png') }}" },
            { name: "Arquimaga do Caos", hp: 500, maxHp: 500, atk: 70, img: "{{ asset('img/archmage.png') }}" },
            { name: "Rei do Vazio", hp: 1000, maxHp: 1000, atk: 90, img: "{{ asset('img/void_king.png') }}" }
        ];

        const STORY = `Após sobreviver às Terras Sombrias, ${HERO.name} chega ao núcleo do mundo. O ar queima com magia profana. A batalha final começa agora.`;
        const SECRET_MSG = "PROGRAMAÇÃO NÃO É MÁGICA... É PERSISTÊNCIA.";

        class FinalBattle {
            constructor() {
                this.phase = 0;
                this.boss = null;
                this.turnLocked = true; // Starts locked during intro
                
                this.ui = {
                    introLayer: document.getElementById('intro-layer'),
                    introText: document.getElementById('introText'),
                    introTitle: document.getElementById('introTitle'),
                    battleStage: document.getElementById('battleStage'),
                    playerHud: document.getElementById('playerHud'),
                    
                    bossName: document.getElementById('enemyName'),
                    bossSprite: document.getElementById('enemySprite'),
                    bossFill: document.getElementById('enemyHpFill'),
                    
                    hpFill: document.getElementById('hpFill'),
                    mpFill: document.getElementById('mpFill'),
                    
                    skills: document.getElementById('skillsGrid'),
                    log: document.getElementById('battleLog'),
                    container: document.getElementById('enemyContainer')
                };

                this.spawnEmbers();
                this.runIntro();
            }

            spawnEmbers() {
                const container = document.getElementById('embers-container');
                for(let i=0; i<50; i++) {
                    const div = document.createElement('div');
                    div.className = 'ember';
                    div.style.left = Math.random() * 100 + 'vw';
                    div.style.animationDuration = (Math.random() * 5 + 5) + 's';
                    div.style.animationDelay = Math.random() * 5 + 's';
                    container.appendChild(div);
                }
            }

            runIntro() {
                let i = 0;
                const type = () => {
                    if (i < STORY.length) {
                        this.ui.introText.innerHTML += STORY.charAt(i);
                        i++;
                        setTimeout(type, 25);
                    } else {
                        setTimeout(() => {
                            this.ui.introTitle.classList.add('show');
                            setTimeout(() => this.startCombat(), 3000);
                        }, 500);
                    }
                };
                type();
            }

            startCombat() {
                this.ui.introLayer.style.opacity = 0;
                setTimeout(() => {
                    this.ui.introLayer.remove();
                    this.turnLocked = false;
                    this.loadBoss();
                }, 2000);
            }

            loadBoss() {
                if(this.phase >= BOSSES.length) {
                    this.triggerEnding();
                    return;
                }

                this.boss = { ...BOSSES[this.phase] };
                this.ui.bossName.textContent = this.boss.name;
                this.ui.bossSprite.src = this.boss.img;
                this.ui.bossSprite.onerror = () => this.ui.bossSprite.src = 'https://via.placeholder.com/400?text=BOSS';
                
                this.updateUI();
                this.renderSkills();
                this.log(`<strong>${this.boss.name}</strong> DESPERTOU!`, 'boss');

                // Entrada Dramática
                this.ui.container.style.opacity = 0;
                this.ui.container.style.transform = 'translateY(50px) scale(0.9)';
                setTimeout(() => {
                    this.ui.container.style.opacity = 1;
                    this.ui.container.style.transform = 'translateY(0) scale(1)';
                }, 100);
            }

            renderSkills() {
                const skills = [
                    { id: 'strike', name: 'Golpe Final', cost: 0, mult: 1 },
                    { id: 'divine', name: 'Luz Divina', cost: 20, mult: 2 },
                    { id: 'meteor', name: 'Meteoro', cost: 50, mult: 4 },
                    { id: 'heal', name: `Elixir (${HERO.potions})`, cost: 0, type: 'heal' }
                ];

                this.ui.skills.innerHTML = '';
                skills.forEach(s => {
                    const btn = document.createElement('button');
                    btn.className = 'skill-btn';
                    if(this.turnLocked) btn.classList.add('disabled');
                    
                    if(s.cost > HERO.mp || (s.type === 'heal' && HERO.potions <= 0)) {
                        btn.disabled = true;
                    }

                    btn.innerHTML = `<span>${s.name}</span> <span class="skill-cost">${s.cost > 0 ? s.cost : ''}</span>`;
                    btn.onclick = () => { if(!this.turnLocked && !btn.disabled) this.playerAct(s); };
                    this.ui.skills.appendChild(btn);
                });
            }

            async playerAct(skill) {
                this.turnLocked = true;
                this.renderSkills();

                if(skill.cost > 0) HERO.mp -= skill.cost;

                if(skill.type === 'heal') {
                    HERO.potions--;
                    HERO.hp = Math.min(HERO.maxHp, HERO.hp + 200);
                    this.spawnTxt(200, 'hero', 'heal');
                    this.log(`${HERO.name} recupera forças.`, 'sys');
                } else {
                    const dmg = Math.floor(HERO.atk * skill.mult * (Math.random() * 0.4 + 0.8));
                    const crit = Math.random() < 0.2;
                    const final = crit ? Math.floor(dmg * 2) : dmg;
                    
                    this.log(`${HERO.name} invoca ${skill.name}!`, 'sys');
                    
                    await this.wait(300);
                    this.boss.hp = Math.max(0, this.boss.hp - final);
                    this.spawnTxt(final, 'enemy', crit ? 'crit' : 'normal');
                    
                    // Shake forte
                    document.body.classList.add('shake');
                    this.ui.container.classList.add('hit-flash');
                    setTimeout(() => {
                        document.body.classList.remove('shake');
                        this.ui.container.classList.remove('hit-flash');
                    }, 500);
                }

                this.updateUI();

                if(this.boss.hp <= 0) {
                    await this.wait(1000);
                    this.log(`${this.boss.name} foi destruído!`, 'boss');
                    await this.wait(1500);
                    this.phase++;
                    this.turnLocked = false;
                    this.loadBoss();
                } else {
                    setTimeout(() => this.bossAct(), 1500);
                }
            }

            async bossAct() {
                const dmg = Math.floor(this.boss.atk * (Math.random() * 0.4 + 0.8));
                const actual = Math.max(10, dmg - Math.floor(HERO.def * 0.3));

                this.ui.container.style.transform = 'scale(1.2)';
                setTimeout(() => this.ui.container.style.transform = 'scale(1)', 200);

                await this.wait(400);
                HERO.hp = Math.max(0, HERO.hp - actual);
                this.spawnTxt(actual, 'hero', 'normal');
                this.log(`${this.boss.name} esmaga!`, 'boss');

                this.updateUI();

                if(HERO.hp <= 0) {
                    alert("VOCÊ FALHOU. O MUNDO ACABOU."); // Simplificado para demo
                    window.location.reload();
                } else {
                    HERO.mp = Math.min(HERO.maxMp, HERO.mp + 10);
                    this.turnLocked = false;
                    this.renderSkills();
                }
            }

            triggerEnding() {
                document.getElementById('endModal').classList.add('active');
                const textEl = document.getElementById('secretText');
                const btn = document.getElementById('homeBtn');
                textEl.innerHTML = '';
                
                let i = 0;
                const typeSecret = () => {
                    if (i < SECRET_MSG.length) {
                        textEl.textContent += SECRET_MSG.charAt(i);
                        i++;
                        setTimeout(typeSecret, 100);
                    } else {
                        btn.style.display = 'block';
                    }
                };
                setTimeout(typeSecret, 1000);
            }

            spawnTxt(val, target, type) {
                const el = document.createElement('div');
                el.textContent = val;
                el.className = `dmg-float ${type === 'crit' ? 'dmg-crit' : type === 'heal' ? 'dmg-heal' : target === 'enemy' ? 'dmg-normal' : 'dmg-enemy'}`;
                
                // Centralizar no alvo
                const rect = target === 'enemy' ? this.ui.container.getBoundingClientRect() : this.ui.hpFill.getBoundingClientRect();
                el.style.left = (rect.left + rect.width/2) + 'px';
                el.style.top = (rect.top) + 'px';
                if(target === 'hero') el.style.color = '#ff0000';
                if(type === 'heal') el.style.color = '#00ff00';

                document.body.appendChild(el);
                setTimeout(() => el.remove(), 1000);
            }

            updateUI() {
                this.ui.hpFill.style.width = (HERO.hp / HERO.maxHp * 100) + '%';
                this.ui.mpFill.style.width = (HERO.mp / HERO.maxMp * 100) + '%';
                if(this.boss) this.ui.bossFill.style.width = (this.boss.hp / this.boss.maxHp * 100) + '%';
            }

            log(msg, type) {
                const d = document.createElement('div');
                d.className = `log-entry log-${type}`;
                d.innerHTML = msg;
                this.ui.log.appendChild(d);
                this.ui.log.scrollTop = this.ui.log.scrollHeight;
            }

            wait(ms) { return new Promise(r => setTimeout(r, ms)); }
        }

        document.addEventListener('DOMContentLoaded', () => new FinalBattle());
    </script>
</body>
</html>