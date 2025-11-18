<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | Arena de Sangue</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-void: #050505;
            --gold-primary: #c5a059;
            --gold-dim: #7a602d;
            --danger: #b91c1c;
            --danger-glow: #ff4d4d;
            --mana: #2563eb;
            --mana-glow: #60a5fa;
            
            --glass: rgba(20, 20, 25, 0.9);
            --glass-border: rgba(197, 160, 89, 0.3);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-void);
            background-image: radial-gradient(circle at center, #1a1b26 0%, #000000 100%);
            height: 100vh;
            overflow: hidden;
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        /* --- Efeitos de Fundo --- */
        .atmosphere {
            position: absolute; inset: 0; z-index: -1;
            background: url("{{ asset('img/dungeon-bg.jpg') }}") no-repeat center center/cover; /* Imagem de fundo opcional */
            opacity: 0.4;
            filter: blur(4px);
        }

        /* --- Palco da Batalha (Inimigo) --- */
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
            transition: transform 0.1s;
        }

        .enemy-sprite {
            width: 280px; height: 280px;
            object-fit: contain;
            filter: drop-shadow(0 0 20px rgba(0,0,0,0.8));
            animation: breathe 4s ease-in-out infinite;
            transition: filter 0.2s;
        }
        
        .enemy-name {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem; color: #ff6b6b;
            text-shadow: 0 2px 10px #000;
            margin-bottom: 10px; letter-spacing: 2px;
        }

        /* Barras de Vida do Inimigo (Flutuante) */
        .enemy-bars {
            width: 300px; margin: 0 auto 20px;
            background: rgba(0,0,0,0.8); padding: 5px;
            border: 1px solid #333;
        }

        /* --- HUD do Jogador (Inferior) --- */
        .player-hud {
            height: 280px;
            background: var(--glass);
            border-top: 2px solid var(--gold-dim);
            display: grid;
            grid-template-columns: 250px 1fr 300px;
            padding: 20px 40px;
            gap: 30px;
            box-shadow: 0 -10px 50px rgba(0,0,0,0.8);
            position: relative;
            z-index: 10;
        }

        /* Coluna 1: Avatar e Info */
        .char-portrait {
            width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center;
            border-right: 1px solid rgba(255,255,255,0.05);
            padding-right: 20px;
        }
        .avatar-frame {
            width: 100px; height: 100px;
            border-radius: 50%;
            border: 2px solid var(--gold-primary);
            overflow: hidden; margin-bottom: 15px;
            box-shadow: 0 0 20px rgba(197, 160, 89, 0.2);
        }
        .avatar-frame img { width: 100%; height: 100%; object-fit: cover; }
        .char-name { font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.1rem; color: var(--gold-primary); }
        .char-lvl { color: #888; font-size: 0.8rem; margin-top: 5px; }

        /* Coluna 2: Ações e Barras */
        .combat-controls {
            display: flex; flex-direction: column; justify-content: space-between;
        }

        /* Barras Complexas (HP/MP/XP) */
        .bar-container { margin-bottom: 12px; position: relative; }
        .bar-label { display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 4px; color: #aaa; font-weight: bold; }
        .bar-track {
            height: 10px; background: #111; border: 1px solid #333;
            position: relative; overflow: hidden;
        }
        /* Ghost Bar effect (Dano atrasado) */
        .bar-fill-ghost {
            position: absolute; top: 0; left: 0; height: 100%; background: #fff;
            width: 100%; transition: width 1s ease 0.5s; opacity: 0.5;
        }
        .bar-fill {
            position: absolute; top: 0; left: 0; height: 100%; width: 100%;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 2;
        }
        .hp-fill { background: linear-gradient(90deg, #7f1d1d, var(--danger)); box-shadow: 0 0 10px var(--danger-glow); }
        .mp-fill { background: linear-gradient(90deg, #1e3a8a, var(--mana)); box-shadow: 0 0 10px var(--mana-glow); }
        .xp-fill { background: var(--gold-dim); height: 4px; margin-top: 5px; }

        /* Grid de Habilidades */
        .skills-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;
            margin-top: 15px;
        }
        .skill-btn {
            background: linear-gradient(180deg, #2a2a35 0%, #1a1a20 100%);
            border: 1px solid #444;
            color: #ddd;
            padding: 15px;
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .skill-btn:hover:not(:disabled) {
            border-color: var(--gold-primary);
            color: var(--gold-primary);
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.15);
            transform: translateY(-2px);
        }
        .skill-btn:active:not(:disabled) { transform: translateY(1px); }
        .skill-btn:disabled { opacity: 0.4; cursor: not-allowed; filter: grayscale(1); }
        
        .cost-badge {
            position: absolute; top: 2px; right: 4px;
            font-size: 0.65rem; color: var(--mana-glow); font-family: 'Lato', sans-serif;
        }

        /* Coluna 3: Log de Combate */
        .battle-log-container {
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 15px;
            overflow-y: auto;
            font-size: 0.85rem;
            font-family: 'Lato', sans-serif;
            display: flex; flex-direction: column; justify-content: flex-end;
        }
        .log-entry { margin-bottom: 8px; opacity: 0; animation: slideIn 0.3s forwards; border-left: 2px solid transparent; padding-left: 8px; }
        .log-player { border-color: var(--gold-primary); color: #e0e0e0; }
        .log-enemy { border-color: var(--danger); color: #ffaaaa; }
        .log-system { border-color: #fff; color: #aaa; font-style: italic; }
        .log-highlight { color: var(--gold-primary); font-weight: bold; }

        /* --- FX & Animations --- */
        @keyframes breathe { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.03); } }
        @keyframes slideIn { from { transform: translateX(-10px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        .hit-flash { animation: flashWhite 0.15s; }
        @keyframes flashWhite { 0% { filter: brightness(10) sepia(1) hue-rotate(-50deg) saturate(5); } 100% { filter: none; } }

        .shake-screen { animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both; }
        @keyframes shake { 10%, 90% { transform: translate3d(-2px, 0, 0); } 20%, 80% { transform: translate3d(4px, 0, 0); } 30%, 50%, 70% { transform: translate3d(-6px, 0, 0); } 40%, 60% { transform: translate3d(6px, 0, 0); } }

        .dmg-number {
            position: absolute;
            font-family: 'Cinzel', serif; font-weight: 900;
            font-size: 2.5rem;
            pointer-events: none;
            z-index: 100;
            text-shadow: 0 0 5px #000;
            animation: floatUp 0.8s ease-out forwards;
        }
        .dmg-crit { color: #ffeb3b; font-size: 3.5rem; text-shadow: 0 0 15px rgba(255, 215, 0, 0.8); }
        .dmg-normal { color: #fff; }
        .dmg-heal { color: #4ade80; }
        
        @keyframes floatUp { 0% { transform: translate(-50%, 0) scale(0.5); opacity: 0; } 20% { transform: translate(-50%, -20px) scale(1.2); opacity: 1; } 100% { transform: translate(-50%, -80px) scale(1); opacity: 0; } }

        /* Modal */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 999;
            display: flex; justify-content: center; align-items: center;
            opacity: 0; pointer-events: none; transition: 0.5s;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        .modal-content { text-align: center; }
        .victory-title { font-family: 'Cinzel', serif; font-size: 4rem; color: var(--gold-primary); margin-bottom: 20px; letter-spacing: 10px; text-transform: uppercase; animation: scaleIn 0.5s; }
        @keyframes scaleIn { from { transform: scale(2); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        @media (max-width: 900px) {
            .player-hud { grid-template-columns: 1fr; height: auto; padding: 10px; gap: 15px; }
            .char-portrait, .battle-log-container { display: none; } /* Simplificar mobile */
            .battle-stage { height: 50vh; }
            .enemy-sprite { width: 200px; height: 200px; }
        }
    </style>
</head>
<body>

    <div class="atmosphere"></div>

    <section class="battle-stage" id="battleStage">
        <div class="enemy-container" id="enemyContainer">
            <div class="enemy-bars">
                <h2 class="enemy-name" id="enemyName">???</h2>
                <div class="bar-track">
                    <div class="bar-fill-ghost" id="enemyHpGhost"></div>
                    <div class="bar-fill hp-fill" id="enemyHpFill"></div>
                </div>
            </div>
            <img src="" class="enemy-sprite" id="enemySprite" alt="Inimigo">
        </div>
    </section>

    <section class="player-hud">
        
        <div class="char-portrait">
            <div class="avatar-frame">
                <img src="{{ asset($character->avatar) }}" alt="Hero">
            </div>
            <div class="char-name">{{ $character->name }}</div>
            <div class="char-lvl">Nível <span id="lvlDisplay">{{ $character->level }}</span></div>
            <div style="margin-top: 10px; color: #ffd700;">💰 <span id="goldDisplay">{{ $character->gold ?? 0 }}</span></div>
        </div>

        <div class="combat-controls">
            
            <div class="stats-panel">
                <div class="bar-container">
                    <div class="bar-label"><span>VITALIDADE</span> <span id="hpText">--/--</span></div>
                    <div class="bar-track">
                        <div class="bar-fill-ghost" id="hpGhost"></div>
                        <div class="bar-fill hp-fill" id="hpFill"></div>
                    </div>
                </div>
                <div class="bar-container">
                    <div class="bar-label"><span>MANA</span> <span id="mpText">--/--</span></div>
                    <div class="bar-track">
                        <div class="bar-fill mp-fill" id="mpFill"></div>
                    </div>
                </div>
                <div class="bar-track xp-fill">
                    <div class="bar-fill" style="background: #fff; opacity: 0.5;" id="xpFill"></div>
                </div>
            </div>

            <div class="skills-grid" id="skillsGrid">
                </div>
        </div>

        <div class="battle-log-container" id="battleLog">
            <div class="log-entry log-system">A batalha começou...</div>
        </div>
    </section>

    <div class="modal-overlay" id="endModal">
        <div class="modal-content">
            <h1 class="victory-title">VITÓRIA</h1>
            <p style="color: #aaa; margin-bottom: 30px;">As sombras recuam perante sua força.</p>
            <p style="color: var(--gold-primary); font-size: 1.2rem; margin-bottom: 10px;" id="lootText"></p>
            <button class="skill-btn" onclick="window.location.reload()">Continuar Jornada</button>
        </div>
    </div>

    <script>
        // Dados do Backend
        const HERO_DATA = {
            id: {{ $character->id }},
            name: "{{ $character->name }}",
            level: {{ $character->level }},
            hp: {{ $character->hp }},
            maxHp: {{ $character->hp }}, // Assumindo full hp no inicio, ou ajuste conforme necessário
            mp: {{ $character->mp }},
            maxMp: {{ $character->mp }},
            xp: {{ $character->exp ?? 0 }},
            nextXp: {{ 100 * $character->level }}, // Exemplo de calculo
            stats: {
                atk: {{ $character->attack }},
                def: {{ $character->defense }},
                spd: {{ $character->speed }},
                matk: {{ $character->special_attack }}
            },
            gold: {{ $character->gold ?? 0 }},
            potions: {{ $character->potions ?? 3 }}
        };

        // Inimigos
        const BESTIARY = [
            { name: "Espectro do Vazio", hp: 80, atk: 12, xp: 40, gold: 25, img: "{{ asset('img/ghost.png') }}" }, // Placeholder
            { name: "Cavaleiro Caído", hp: 150, atk: 18, xp: 100, gold: 60, img: "{{ asset('img/knight.png') }}" },
            { name: "Malphas, o Antigo", hp: 300, atk: 25, xp: 500, gold: 200, img: "{{ asset('img/demon.png') }}" }
        ];

        class BattleSystem {
            constructor() {
                this.hero = { ...HERO_DATA, maxHp: HERO_DATA.hp, maxMp: HERO_DATA.mp }; // Reset HP for demo purpose or use actual logic
                this.enemy = null;
                this.turn = 'PLAYER';
                this.ui = {
                    hpFill: document.getElementById('hpFill'),
                    hpGhost: document.getElementById('hpGhost'),
                    hpText: document.getElementById('hpText'),
                    mpFill: document.getElementById('mpFill'),
                    mpText: document.getElementById('mpText'),
                    xpFill: document.getElementById('xpFill'),
                    enemyHpFill: document.getElementById('enemyHpFill'),
                    enemyHpGhost: document.getElementById('enemyHpGhost'),
                    enemyName: document.getElementById('enemyName'),
                    enemySprite: document.getElementById('enemySprite'),
                    skills: document.getElementById('skillsGrid'),
                    log: document.getElementById('battleLog'),
                    stage: document.getElementById('battleStage'),
                    container: document.getElementById('enemyContainer')
                };
                
                this.init();
            }

            init() {
                // Carregar Inimigo Aleatório (Simples) ou Progressivo
                const enemyIndex = Math.floor(Math.random() * BESTIARY.length); 
                this.spawnEnemy(BESTIARY[enemyIndex]);
                this.updateBars();
                this.renderSkills();
                this.log("Uma presença maligna surge...", "system");
            }

            spawnEnemy(template) {
                this.enemy = { ...template, maxHp: template.hp };
                this.ui.enemyName.textContent = this.enemy.name;
                this.ui.enemySprite.src = template.img || 'https://via.placeholder.com/300x300.png?text=Monster'; // Fallback
                // Reset enemy bars
                this.ui.enemyHpFill.style.width = '100%';
                this.ui.enemyHpGhost.style.width = '100%';
            }

            renderSkills() {
                const skills = [
                    { id: 'atk', name: 'Ataque Básico', cost: 0, dmg: 1 },
                    { id: 'heavy', name: 'Golpe Pesado', cost: 10, dmg: 1.5 },
                    { id: 'magic', name: 'Chama Sombria', cost: 20, dmg: 2.2 },
                    { id: 'heal', name: `Poção (${this.hero.potions})`, cost: 0, type: 'heal' }
                ];

                this.ui.skills.innerHTML = '';
                skills.forEach(skill => {
                    const btn = document.createElement('button');
                    btn.className = 'skill-btn';
                    btn.innerHTML = `${skill.name} ${skill.cost > 0 ? `<span class="cost-badge">${skill.cost} MP</span>` : ''}`;
                    btn.onclick = () => this.playerAction(skill);
                    
                    // Validação MP/Potions
                    if(skill.type === 'heal' && this.hero.potions <= 0) btn.disabled = true;
                    if(skill.cost > this.hero.mp) btn.disabled = true;
                    
                    this.ui.skills.appendChild(btn);
                });
            }

            async playerAction(skill) {
                if(this.turn !== 'PLAYER') return;
                this.turn = 'BUSY';

                // Custo
                if(skill.cost > 0) {
                    this.hero.mp -= skill.cost;
                    this.updateBars();
                }

                // Lógica
                if(skill.type === 'heal') {
                    this.hero.potions--;
                    const healAmount = 50;
                    this.hero.hp = Math.min(this.hero.maxHp, this.hero.hp + healAmount);
                    this.spawnText(healAmount, this.ui.skills, 'heal'); // Posição relativa
                    this.log(`Você bebeu uma poção e curou ${healAmount} HP.`, 'player');
                    this.renderSkills(); // Atualizar contador
                } else {
                    // Dano
                    const baseDmg = this.hero.stats.atk * skill.dmg;
                    const isCrit = Math.random() < 0.15;
                    const finalDmg = Math.floor(baseDmg * (isCrit ? 1.5 : 1));
                    
                    this.log(`Você usou <span class="log-highlight">${skill.name}</span>!`, 'player');
                    
                    // Animação de impacto
                    await this.wait(200);
                    this.dealDamage(this.enemy, finalDmg, isCrit, 'enemy');
                }
                
                this.updateBars();

                if(this.enemy.hp <= 0) {
                    this.victory();
                } else {
                    setTimeout(() => this.enemyTurn(), 1500);
                }
            }

            async enemyTurn() {
                this.turn = 'ENEMY';
                
                // Simples IA
                const dmg = Math.floor(this.enemy.atk * (Math.random() * 0.4 + 0.8));
                
                this.ui.container.style.transform = 'scale(1.2)'; // Enemy lunge
                setTimeout(() => this.ui.container.style.transform = 'scale(1)', 200);

                this.log(`${this.enemy.name} ataca violentamente!`, 'enemy');
                await this.wait(300);

                this.dealDamage(this.hero, dmg, false, 'hero');
                this.updateBars();

                if(this.hero.hp <= 0) {
                    this.log("Você caiu em batalha...", 'enemy');
                    // Game over logic here
                } else {
                    this.hero.mp = Math.min(this.hero.maxMp, this.hero.mp + 5); // MP Regen
                    this.turn = 'PLAYER';
                    this.renderSkills(); // Re-enable buttons
                }
            }

            dealDamage(target, amount, isCrit, type) {
                target.hp = Math.max(0, target.hp - amount);
                
                // FX
                if(type === 'enemy') {
                    this.ui.container.classList.add('hit-flash');
                    document.body.classList.add('shake-screen');
                    this.spawnText(amount, this.ui.container, isCrit ? 'crit' : 'normal');
                    setTimeout(() => {
                        this.ui.container.classList.remove('hit-flash');
                        document.body.classList.remove('shake-screen');
                    }, 400);
                } else {
                    this.spawnText(amount, this.ui.hpFill, 'normal');
                    // Screen red flash logic could go here
                }
            }

            spawnText(value, element, type) {
                const el = document.createElement('div');
                el.textContent = value;
                el.className = `dmg-number dmg-${type}`;
                
                // Randomize position slightly
                const rect = element.getBoundingClientRect();
                const randX = (Math.random() - 0.5) * 40;
                
                el.style.left = (rect.left + rect.width/2 + randX) + 'px';
                el.style.top = (rect.top) + 'px';

                document.body.appendChild(el);
                setTimeout(() => el.remove(), 1000);
            }

            updateBars() {
                // Player
                this.setBar(this.ui.hpFill, this.ui.hpGhost, this.hero.hp, this.hero.maxHp);
                this.setBar(this.ui.mpFill, null, this.hero.mp, this.hero.maxMp);
                this.ui.hpText.textContent = `${this.hero.hp}/${this.hero.maxHp}`;
                this.ui.mpText.textContent = `${this.hero.mp}/${this.hero.maxMp}`;

                // Enemy
                this.setBar(this.ui.enemyHpFill, this.ui.enemyHpGhost, this.enemy.hp, this.enemy.maxHp);
            }

            setBar(fill, ghost, current, max) {
                const pct = (current / max) * 100;
                fill.style.width = `${pct}%`;
                if(ghost) ghost.style.width = `${pct}%`; // Ghost transition handled by CSS delay
            }

            log(msg, type) {
                const entry = document.createElement('div');
                entry.className = `log-entry log-${type}`;
                entry.innerHTML = msg;
                this.ui.log.appendChild(entry);
                this.ui.log.scrollTop = this.ui.log.scrollHeight;
            }

            victory() {
                document.getElementById('lootText').innerHTML = `+${this.enemy.xp} XP <br> +${this.enemy.gold} Ouro`;
                document.getElementById('endModal').classList.add('active');
                // Aqui você chamaria o backend para salvar (AJAX)
                this.saveProgress();
            }

            async saveProgress() {
                // Implementação do save via fetch igual ao anterior
                // Mas atualizando os valores locais antes
                this.hero.gold += this.enemy.gold;
                // Logic de XP...
            }

            wait(ms) { return new Promise(r => setTimeout(r, ms)); }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new BattleSystem();
        });
    </script>
</body>
</html>