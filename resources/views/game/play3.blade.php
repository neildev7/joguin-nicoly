<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Batalha Final | {{ $character->name }}</title>
<link rel="icon" href="{{ asset('img/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-dark: #1a1c2c; --ui-main: #5a3a2b; --ui-border-light: #a18c7c;
        --ui-border-dark: #3f2a1f; --text-light: #ffffff; --text-highlight: #ffc800;
        --hp-color: #e53935; --mp-color: #1e88e5; --xp-color: #fdd835;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Press Start 2P', cursive;
        background: url("{{ asset('img/giphy3.gif') }}") no-repeat center center fixed;
        background-size: cover; min-height: 100vh;
        display: flex; justify-content: center; align-items: center;
        padding: 10px; background-color: var(--bg-dark);
        background-blend-mode: multiply; color: var(--text-light);
        image-rendering: pixelated;
    }

    /* Tela de Introdução */
    #story-intro { position: fixed; inset: 0; background: #000; color: #fff; display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 200; padding: 20px; opacity: 1; transition: opacity 1s ease-out; }
    #story-text { font-size: 1.5rem; line-height: 1.8; max-width: 800px; text-align: center; }
    #stage-title { font-size: 3rem; color: var(--text-highlight); margin-top: 40px; opacity: 0; transform: scale(0.5); text-shadow: 3px 3px #000; }
    #stage-title.visible { animation: stage-intro 1.5s forwards; }

    .battle-screen { visibility: hidden; opacity: 0; width: 100%; max-width: 1200px; display: flex; flex-direction: column; align-items: center; gap: 15px; transition: opacity 1s; z-index: 2; }
    .battle-screen.visible { visibility: visible; opacity: 1; }
    
    .combatants-area { display: flex; justify-content: center; align-items: flex-start; gap: 20px; width: 100%; }
    
    .combatant-card {
        width: 320px; background: var(--ui-main);
        border: 4px solid var(--ui-border-dark);
        box-shadow: inset 0 0 0 4px var(--ui-border-light);
        padding: 15px; display: flex; flex-direction: column; align-items: center;
    }
    .combatant-card h2 { color: var(--text-highlight); font-size: 1.2rem; margin-bottom: 10px; text-shadow: 2px 2px #000; }
    .combatant-avatar { width: 120px; height: 120px; border: 4px solid var(--ui-border-light); margin-bottom: 15px; object-fit: cover; background-color: var(--bg-dark); }
    .stat-bar { width: 100%; height: 20px; background-color: var(--bg-dark); border: 2px solid var(--ui-border-light); margin-bottom: 8px; position: relative; }
    .stat-bar-fill { height: 100%; transition: width 0.5s ease-out; }
    .stat-bar-fill.hp { background: var(--hp-color); }
    .stat-bar-fill.mp { background: var(--mp-color); }
    .stat-bar-fill.xp { background: var(--xp-color); }
    .stat-bar-text { position: absolute; inset: 0; font-size: 0.8rem; color: white; text-shadow: 1px 1px #000; line-height: 18px; text-align: center; }
    
    .player-inventory { width: 100%; margin-top: 10px; padding-top: 10px; border-top: 2px solid var(--ui-border-light); display: flex; justify-content: space-around; font-size: 0.9rem; }
    .inventory-item { display: flex; align-items: center; gap: 8px; }

    .actions-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px; width: 100%; }
    .action-btn { background: var(--ui-border-light); color: var(--ui-border-dark); border: 2px solid var(--ui-border-dark); padding: 10px 5px; font-weight: 700; font-size: 0.8rem; transition: all 0.1s; cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 8 8"><path fill="%23ffc800" d="M0 0v8l4-4-4-4z"/></svg>') 8 8, auto; font-family: 'Press Start 2P', cursive; }
    .action-btn:hover:not(:disabled) { background: var(--text-highlight); }
    .action-btn:active:not(:disabled) { transform: translateY(2px); }
    .action-btn:disabled { background: #555; color: #999; cursor: not-allowed; border-color: #333; }

    .battle-log { width: 100%; max-width: 800px; height: 150px; background: var(--ui-main); border: 4px solid var(--ui-border-dark); box-shadow: inset 0 0 0 4px var(--ui-border-light); padding: 15px; overflow-y: auto; color: var(--text-light); font-size: 0.9rem; line-height: 1.6; text-align: left; }
    .battle-log::-webkit-scrollbar { width: 12px; } .battle-log::-webkit-scrollbar-track { background: var(--ui-border-dark); } .battle-log::-webkit-scrollbar-thumb { background: var(--ui-border-light); border: 2px solid var(--ui-border-dark); }
    
    .log-player { color: #87ceeb; } .log-enemy { color: #f08080; } .log-system { color: #fafad2; } .log-heal { color: #7cb342; } .log-crit, .log-lvlup { color: var(--text-highlight); }
    .log-blessing { color: #ffeb3b; text-shadow: 0 0 4px #ffeb3b; animation: pulse-blessing 1s infinite; }
    
    .modal-overlay { /* Estilo do modal de game over */ }
    @keyframes fadeIn { to { opacity: 1; } }
    .damage-popup { position: absolute; top: 30%; left: 50%; transform: translateX(-50%); font-size: 2rem; color: #ff4500; text-shadow: 2px 2px #000; animation: damagePopup 1s forwards; pointer-events: none; } .crit { color: var(--text-highlight); } .heal { color: #7cb342; } .shake { animation: shake 0.4s; } .flash-red { animation: flashRed 0.2s; }
    @keyframes damagePopup { 0% { transform: translate(-50%, 0); opacity: 1; } 100% { transform: translate(-50%, -80px); opacity: 0; } } @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 50% { transform: translateX(5px); } 75% { transform: translateX(-5px); } }
    @keyframes flashRed { 50% { filter: brightness(3); } }
    @keyframes stage-intro { 0% { opacity: 0; transform: scale(0.5); } 70% { opacity: 1; transform: scale(1.2); } 100% { opacity: 1; transform: scale(1); } }
    @keyframes pulse-blessing { 50% { filter: brightness(1.5); } }
    @media (max-width: 768px) { .combatants-area { flex-direction: column; align-items: center; gap: 20px; } .combatant-card { width: 100%; max-width: 400px; } }
</style>
</head>
<body>

<div id="story-intro">
    <p id="story-text"></p>
    <h1 id="stage-title">FASE FINAL</h1>
</div>

<div class="vignette-overlay"></div>

<div class="battle-screen">
    <div class="combatants-area">
        <div class="combatant-card" id="playerCard">
            <h2 id="playerName"></h2>
            <img src="{{ asset($character->avatar) }}" class="combatant-avatar" alt="Avatar do Jogador">
            <div class="stat-bar"><div class="stat-bar-fill hp" id="playerHpBar"></div><div class="stat-bar-text" id="playerHpText"></div></div>
            <div class="stat-bar"><div class="stat-bar-fill mp" id="playerMpBar"></div><div class="stat-bar-text" id="playerMpText"></div></div>
            <div class="stat-bar"><div class="stat-bar-fill xp" id="playerXpBar"></div><div class="stat-bar-text" id="playerXpText"></div></div>
            <div class="player-inventory">
                <div class="inventory-item">OURO: <span id="playerGold"></span></div>
                <div class="inventory-item">POÇÕES: <span id="playerPotions"></span></div>
            </div>
            <div class="actions-grid" id="actionsGrid"></div>
        </div>
        <div class="combatant-card" id="enemyCard">
            <h2 id="enemyName"></h2>
            <img src="" class="combatant-avatar" id="enemyAvatar" alt="Avatar do Inimigo">
            <div class="stat-bar"><div class="stat-bar-fill hp" id="enemyHpBar"></div><div class="stat-bar-text" id="enemyHpText"></div></div>
        </div>
    </div>
    <div class="battle-log" id="battleLog"></div>
</div>


<script>
const storyText = `APÓS SOBREVIVER ÀS TERRAS SOMBRIAS, {{ $character->name }} CHEGA AO COVIL DO MAL SUPREMO. O AR CREPITA COM PODER PROFANO. ESTA É A BATALHA FINAL...`;

const Intro = {
    // ... Lógica da Introdução (sem alterações)
    storyContainer: document.getElementById('story-intro'), storyTextEl: document.getElementById('story-text'), stageTitleEl: document.getElementById('stage-title'), battleScreenEl: document.querySelector('.battle-screen'),
    typewriter(text, i = 0) { if (i < text.length) { this.storyTextEl.innerHTML += text.charAt(i); setTimeout(() => this.typewriter(text, i + 1), 50); } else { setTimeout(() => this.showStageTitle(), 2000); } },
    showStageTitle() { this.stageTitleEl.classList.add('visible'); setTimeout(() => this.hideIntro(), 2500); },
    hideIntro() { this.storyContainer.style.opacity = '0'; this.storyContainer.addEventListener('transitionend', () => { this.storyContainer.remove(); this.showBattleScreen(); }, { once: true }); },
    showBattleScreen() { this.battleScreenEl.classList.add('visible'); Game.init(); },
    start() { this.typewriter(storyText); }
};

const Game = {
    state: {
        player: {
            name: "{{ $character->name }}",
            hp: {{ $character->hp }}, maxHp: {{ $character->hp }},
            mp: {{ $character->mp }}, maxMp: {{ $character->mp }},
            attack: {{ $character->attack }}, defense: {{ $character->defense }},
            sp_attack: {{ $character->special_attack }}, sp_defense: {{ $character->special_defense }},
            speed: {{ $character->speed }},
            level: {{ $character->level }}, 
            xp: {{ $character->exp ?? 0 }},
            gold: {{ $character->gold ?? 0 }},
            potions: {{ $character->potions ?? 3 }},
            xpToNextLevel: 500,
        },
        enemy: {},
        enemies: [
            { name:"Behemoth Ancestral", hp:400, attack:40, defense:50, speed: 10, img:"{{ asset('img/behemoth.png') }}", xp: 800, gold: 300, specialChance: 0.25 },
            { name:"Arquimaga do Caos", hp:300, attack:70, defense:25, speed: 25, img:"{{ asset('img/archmage.png') }}", xp: 1200, gold: 500, specialChance: 0.5 },
            { name:"Rei do Vazio", hp:666, attack:80, defense:60, speed: 20, img:"{{ asset('img/void_king.png') }}", xp: 1, gold: 1, specialChance: 0.6 }
        ],
        currentEnemyIndex: 0,
        gameState: 'PLAYER_TURN',
        blessingReceived: false
    },
    
    elements: {
        player: { card: document.getElementById('playerCard'), name: document.getElementById('playerName'), hpBar: document.getElementById('playerHpBar'), hpText: document.getElementById('playerHpText'), mpBar: document.getElementById('playerMpBar'), mpText: document.getElementById('playerMpText'), xpBar: document.getElementById('playerXpBar'), xpText: document.getElementById('playerXpText'), actions: document.getElementById('actionsGrid'), goldDisplay: document.getElementById('playerGold'), potionsDisplay: document.getElementById('playerPotions') },
        enemy: { card: document.getElementById('enemyCard'), name: document.getElementById('enemyName'), hpBar: document.getElementById('enemyHpBar'), hpText: document.getElementById('enemyHpText'), avatar: document.getElementById('enemyAvatar') },
        log: document.getElementById('battleLog'),
        modal: { container: document.getElementById('endgameModal'), title: document.getElementById('modalTitle'), text: document.getElementById('modalText') }
    },

    actions: {
        attack: { name: 'ATAQUE', cost: 0, type: 'mp', target: 'enemy', basePower: 1, stat: 'attack' },
        skill: { name: 'MAGIA', cost: 15, type: 'mp', target: 'enemy', basePower: 1.5, stat: 'sp_attack' },
        ultimate: { name: 'ESPECIAL', cost: 30, type: 'mp', target: 'enemy', basePower: 2.5, stat: 'sp_attack' },
        potion: { name: 'POÇÃO', cost: 1, type: 'potion', target: 'player', basePower: 80, stat: 'heal' },
    },

    init() {
        this.loadEnemy(); this.renderActionButtons(); this.updateUI();
        this.logMessage(`O MAL SE REVELA: ${this.state.enemy.name.toUpperCase()}!`, 'log-system');
    },
    
    executeTurn(actionKey) {
        if (this.state.gameState !== 'PLAYER_TURN') return;
        const action = this.actions[actionKey];
        if (action.type === 'mp' && this.state.player.mp < action.cost) { this.logMessage('MP INSUFICIENTE!', 'log-system'); return; }
        if (action.type === 'potion' && this.state.player.potions <= 0) { this.logMessage('SEM POÇÕES!', 'log-system'); return; }
        this.setGameState('PROCESSING');
        if (action.type === 'mp') this.state.player.mp -= action.cost;
        if (action.type === 'potion') this.state.player.potions--;
        this.logMessage(`${this.state.player.name} USA ${action.name.split('(')[0].trim()}!`, 'log-player');
        let value=0, isCrit=false; if (action.stat === 'heal') { value = action.basePower; this.state.player.hp = Math.min(this.state.player.maxHp, this.state.player.hp + value); this.showPopup(value, this.elements.player.card, true); this.logMessage(`${this.state.player.name} RECUPERA ${value} HP.`, 'log-heal'); } else { const power = this.state.player[action.stat] * action.basePower; const defense = (action.stat === 'attack') ? this.state.enemy.defense : 0; let damage = Math.floor(Math.max(1, (power - defense) * (Math.random() * 0.4 + 0.8))); if (Math.random() < 0.2) { damage = Math.floor(damage * 1.5); isCrit = true; this.logMessage('ACERTO CRÍTICO!', 'log-crit'); this.elements.player.card.classList.add('shake'); setTimeout(() => this.elements.player.card.classList.remove('shake'), 400); } this.state.enemy.hp -= damage; this.elements.enemy.card.classList.add('flash-red'); setTimeout(() => this.elements.enemy.card.classList.remove('flash-red'), 200); this.showPopup(damage, this.elements.enemy.card, false, isCrit); }
        this.updateUI();
        if (this.state.enemy.hp <= 0) {
            const defeatedEnemy = this.state.enemies[this.state.currentEnemyIndex];
            this.logMessage(`${defeatedEnemy.name.toUpperCase()} DERROTADO!`, 'log-system');
            if (defeatedEnemy.gold > 0) { this.state.player.gold += defeatedEnemy.gold; this.logMessage(`+${defeatedEnemy.gold} OURO!`, 'log-crit'); }
            if (defeatedEnemy.xp > 0) this.gainXP(defeatedEnemy.xp);
            setTimeout(() => this.nextEnemy(), 2000);
            return;
        }
        setTimeout(() => this.enemyTurn(), 1500);
    },

    enemyTurn() { this.setGameState('ENEMY_TURN'); let damage; if (Math.random() < this.state.enemy.specialChance) { damage = Math.floor(Math.max(1, (this.state.enemy.attack * 1.5 - this.state.player.defense) * (Math.random() * 0.4 + 0.8))); this.logMessage(`${this.state.enemy.name.toUpperCase()} USA ATAQUE DEVASTADOR!`, 'log-enemy'); } else { damage = Math.floor(Math.max(1, (this.state.enemy.attack - this.state.player.defense) * (Math.random() * 0.4 + 0.8))); this.logMessage(`${this.state.enemy.name.toUpperCase()} ATACA!`, 'log-enemy'); } this.state.player.hp -= damage; this.elements.player.card.classList.add('flash-red'); setTimeout(() => this.elements.player.card.classList.remove('flash-red'), 200); this.showPopup(damage, this.elements.player.card, false); this.state.player.mp = Math.min(this.state.player.maxMp, this.state.player.mp + 10); this.updateUI(); if(this.state.player.hp <= 0) { this.logMessage('VOCÊ FOI DERROTADO...', 'log-system'); this.gameOver(false); return; } setTimeout(() => this.setGameState('PLAYER_TURN'), 1000); },
    gainXP(amount) { if(amount === 0) return; this.logMessage(`+${amount} XP!`, 'log-crit'); this.state.player.xp += amount; while (this.state.player.xp >= this.state.player.xpToNextLevel) { this.state.player.xp -= this.state.player.xpToNextLevel; this.state.player.level++; this.state.player.xpToNextLevel = Math.floor(this.state.player.xpToNextLevel * 1.8); this.state.player.maxHp += 25; this.state.player.maxMp += 20; this.state.player.attack += 7; this.state.player.defense += 5; this.state.player.sp_attack += 6; this.state.player.hp = this.state.player.maxHp; this.state.player.mp = this.state.player.maxMp; this.logMessage(`LEVEL UP! NÍVEL ${this.state.player.level}!`, 'log-lvlup'); } this.updateUI(); },

    nextEnemy() {
        this.state.currentEnemyIndex++;
        if (this.state.currentEnemyIndex === 1 && !this.state.blessingReceived) {
            this.state.blessingReceived = true;
            this.logMessage('UMA ENERGIA ANCESTRAL FLUI POR SUAS VEIAS!', 'log-blessing');
            this.logMessage('BÊNÇÃO DIVINA: CODIGUIN! SEUS PODERES FORAM DUPLICADOS!', 'log-blessing');
            this.state.player.attack *= 2; this.state.player.defense *= 2; this.state.player.sp_attack *= 2; this.state.player.sp_defense *= 2; this.state.player.maxHp *= 2; this.state.player.maxMp *= 2;
            this.state.player.hp = this.state.player.maxHp; this.state.player.mp = this.state.player.maxMp;
            this.updateUI();
        }
        if (this.state.currentEnemyIndex >= this.state.enemies.length) { this.gameOver(true); return; }
        this.loadEnemy();
        this.updateUI();
        this.logMessage(`DAS PROFUNDEZAS, EMERGE ${this.state.enemy.name.toUpperCase()}!`, 'log-system');
        this.setGameState('PLAYER_TURN');
    },
    
    loadEnemy() { this.state.enemy = { ...this.state.enemies[this.state.currentEnemyIndex] }; this.state.enemy.maxHp = this.state.enemy.hp; },
    
    gameOver(isVictory) {
        this.setGameState('GAME_OVER');
        if (isVictory) {
            const modal = this.elements.modal;
            modal.title.textContent = "VITORIA LENDARIA";
            modal.text.textContent = "SUA JORNADA VALEU A PENA PARA ENCONTRAR O SEGREDO...";
            modal.container.classList.add('visible');
            setTimeout(() => {
                const secretMessage = "PROGRAMAÇÃO NÃO É MÁGICA";
                const textElement = modal.text; let i = 0;
                textElement.textContent = "O SEGREDO É: ";
                const typingInterval = setInterval(() => {
                    if (i < secretMessage.length) { textElement.textContent += secretMessage.charAt(i); i++; }
                    else { clearInterval(typingInterval); }
                }, 150);
            }, 3000);
        } else {
            const modal = this.elements.modal;
            modal.title.textContent = "FIM DE JOGO";
            modal.text.textContent = "AS TREVAS CONSUMIRAM O REINO...";
            modal.container.classList.add('visible');
        }
    },
    
    updateUI() {
        const { player, enemy } = this.state;
        const { player: playerEl, enemy: enemyEl } = this.elements;
        playerEl.name.textContent = `${player.name} LV ${player.level}`;
        playerEl.hpBar.style.width = `${Math.max(0, player.hp / player.maxHp * 100)}%`; playerEl.hpText.textContent = `HP: ${Math.max(0, player.hp)}/${player.maxHp}`;
        playerEl.mpBar.style.width = `${Math.max(0, player.mp / player.maxMp * 100)}%`; playerEl.mpText.textContent = `MP: ${Math.max(0, player.mp)}/${player.maxMp}`;
        playerEl.xpBar.style.width = `${Math.max(0, player.xp / player.xpToNextLevel * 100)}%`; playerEl.xpText.textContent = `XP: ${player.xp}/${player.xpToNextLevel}`;
        playerEl.goldDisplay.textContent = player.gold;
        playerEl.potionsDisplay.textContent = player.potions;
        enemyEl.name.textContent = enemy.name.toUpperCase(); enemyEl.avatar.src = enemy.img; enemyEl.hpBar.style.width = `${Math.max(0, enemy.hp / enemy.maxHp * 100)}%`; enemyEl.hpText.textContent = `HP: ${Math.max(0, enemy.hp)}/${enemy.maxHp}`;
        const potionBtn = this.elements.player.actions.querySelector('[data-action-key="potion"]');
        if (potionBtn) {
            potionBtn.innerHTML = `POÇÃO (${player.potions})`;
            potionBtn.disabled = player.potions <= 0 || this.state.gameState !== 'PLAYER_TURN';
        }
    },
    renderActionButtons() {
        this.elements.player.actions.innerHTML = '';
        for (const key in this.actions) { const action = this.actions[key]; const btn = document.createElement('button'); btn.className = 'action-btn'; btn.dataset.actionKey = key; btn.innerHTML = action.name; btn.onclick = () => this.executeTurn(key); this.elements.player.actions.appendChild(btn); }
    },
    logMessage(message, className = '') { const p = document.createElement('p'); p.innerHTML = message; if (className) p.className = className; this.elements.log.appendChild(p); this.elements.log.scrollTop = this.elements.log.scrollHeight; },
    showPopup(text, targetCard, isHeal = false, isCrit = false) { const popup = document.createElement('div'); popup.className = 'damage-popup'; popup.textContent = text; if (isHeal) popup.classList.add('heal'); if (isCrit) popup.classList.add('crit'); targetCard.appendChild(popup); setTimeout(() => popup.remove(), 1000); },
    setGameState(newState) {
        this.state.gameState = newState;
        const buttons = this.elements.player.actions.querySelectorAll('button');
        buttons.forEach(btn => {
            if(btn.dataset.actionKey !== 'potion') {
                btn.disabled = (newState !== 'PLAYER_TURN');
            } else {
                btn.disabled = (this.state.player.potions <= 0 || newState !== 'PLAYER_TURN');
            }
        });
    }
};

document.addEventListener('DOMContentLoaded', () => Intro.start());
</script>
</body>
</html>