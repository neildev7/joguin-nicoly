<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Forja</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #050505;
            --bg-panel: #121215;
            --gold-primary: #cfb568;
            --gold-dim: #8a7331;
            --text-main: #e0e0e0;
            --text-muted: #8b9bb4;
            --accent-red: #8b0000;
            
            --border-glow: 0 0 15px rgba(207, 181, 104, 0.15);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-deep);
            background-image: radial-gradient(circle at top center, #1f2233 0%, #000000 80%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-x: hidden;
        }

        /* --- Layout Grid --- */
        .forge-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
            max-width: 1200px;
            width: 100%;
            opacity: 0;
            animation: realmReveal 1s ease-out forwards;
        }

        @media (max-width: 900px) {
            .forge-container { grid-template-columns: 1fr; }
            .preview-column { order: -1; } /* Preview aparece primeiro no mobile */
        }

        @keyframes realmReveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Coluna de Opções (Esquerda) --- */
        .options-column {
            display: flex; flex-direction: column; gap: 30px;
        }

        h1 {
            font-family: 'Cinzel', serif; font-size: 3rem; color: var(--gold-primary);
            text-shadow: 0 0 20px rgba(207, 181, 104, 0.3); margin-bottom: 10px;
            line-height: 1;
        }
        .subtitle { color: var(--text-muted); font-size: 1rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; }

        /* Input Nome */
        .input-group { position: relative; }
        .hero-input {
            width: 100%; background: transparent; border: none;
            border-bottom: 2px solid var(--gold-dim);
            color: #fff; font-family: 'Cinzel', serif; font-size: 1.5rem; padding: 10px 0;
            transition: 0.3s;
        }
        .hero-input:focus { outline: none; border-color: var(--gold-primary); }
        .hero-input::placeholder { color: rgba(255,255,255,0.1); }
        
        /* Seleção de Classe */
        .section-title {
            font-family: 'Cinzel', serif; color: var(--gold-primary); font-size: 1.2rem;
            margin-bottom: 15px; border-left: 3px solid var(--gold-primary); padding-left: 10px;
        }

        .class-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        
        .class-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.03) 0%, rgba(0,0,0,0.2) 100%);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 20px 10px; text-align: center; cursor: pointer;
            transition: all 0.3s ease; position: relative; overflow: hidden;
        }
        
        .class-card:hover { transform: translateY(-3px); border-color: var(--text-muted); }
        
        .class-card.selected {
            border-color: var(--gold-primary);
            background: linear-gradient(145deg, rgba(207, 181, 104, 0.1) 0%, rgba(0,0,0,0.4) 100%);
            box-shadow: var(--border-glow);
        }

        .class-icon { font-size: 2rem; margin-bottom: 10px; display: block; }
        .class-name { font-family: 'Cinzel', serif; font-weight: bold; font-size: 0.9rem; }

        /* Seleção de Avatar */
        .avatar-scroll {
            display: flex; gap: 15px; overflow-x: auto; padding-bottom: 10px;
            scrollbar-width: thin;
        }
        .avatar-scroll::-webkit-scrollbar { height: 4px; }
        .avatar-scroll::-webkit-scrollbar-thumb { background: var(--gold-dim); }

        .avatar-option {
            width: 70px; height: 70px; flex-shrink: 0;
            border-radius: 50%; border: 2px solid rgba(255,255,255,0.1);
            cursor: pointer; transition: 0.3s; object-fit: cover;
            background: #000;
        }
        .avatar-option:hover { border-color: var(--text-muted); }
        .avatar-option.selected { border-color: var(--gold-primary); transform: scale(1.1); box-shadow: 0 0 15px rgba(0,0,0,0.5); }

        /* --- Coluna de Preview (Direita) --- */
        .preview-card {
            background: var(--bg-panel);
            border: 1px solid var(--gold-dim);
            padding: 30px; position: relative;
            display: flex; flex-direction: column; align-items: center;
        }
        /* Efeito decorativo nos cantos */
        .preview-card::before {
            content: ''; position: absolute; inset: 4px; border: 1px solid rgba(207, 181, 104, 0.2); pointer-events: none;
        }

        .portrait-frame {
            width: 180px; height: 180px;
            border-radius: 50%;
            border: 4px solid var(--gold-dim);
            box-shadow: 0 0 30px rgba(0,0,0,0.7);
            margin-bottom: 20px;
            overflow: hidden;
            background: #050505;
        }
        .portrait-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        
        .char-title {
            font-family: 'Cinzel', serif; font-size: 1.8rem; color: var(--gold-primary);
            text-align: center; margin-bottom: 5px;
        }
        .char-class { color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px; }

        /* Lore Box */
        .lore-box {
            font-style: italic; font-size: 0.9rem; line-height: 1.6;
            color: #bbb; text-align: center; margin-bottom: 30px;
            min-height: 80px;
            opacity: 0; animation: fadeIn 0.5s forwards;
        }
        @keyframes fadeIn { to { opacity: 1; } }

        /* Stats Bars */
        .stats-container { width: 100%; margin-bottom: 30px; }
        .stat-row { display: flex; align-items: center; margin-bottom: 12px; font-size: 0.8rem; }
        .stat-label { width: 80px; font-weight: bold; color: var(--gold-primary); }
        .stat-bar-bg { flex-grow: 1; height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden; }
        .stat-bar-fill { height: 100%; background: var(--gold-primary); width: 0%; transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Botão Submit */
        .forge-btn {
            width: 100%; padding: 18px;
            background: transparent; color: var(--gold-dim);
            border: 1px solid var(--gold-dim);
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.2rem;
            text-transform: uppercase; letter-spacing: 2px;
            cursor: not-allowed; transition: 0.3s;
        }
        .forge-btn:not(:disabled) {
            background: var(--gold-primary); color: #050505; border-color: var(--gold-primary);
            cursor: pointer; box-shadow: 0 0 20px rgba(207, 181, 104, 0.4);
        }
        .forge-btn:not(:disabled):hover {
            background: #fff; color: #000; box-shadow: 0 0 30px rgba(255, 255, 255, 0.6);
        }

    </style>
</head>
<body>

    <main class="forge-container">
        
        <form id="heroForm" class="options-column" method="POST" action="{{ route('character.store') }}">
            @csrf
            
            <header>
                <h1>Hero Kingdom</h1>
                <div class="subtitle">Forje seu Destino</div>
            </header>

            <div class="input-group">
                <input type="text" name="name" id="nameInput" class="hero-input" placeholder="Nome do Herói" autocomplete="off" maxlength="15">
            </div>

            <div>
                <div class="section-title">Escolha sua Linhagem</div>
                <div class="class-grid" id="classGrid">
                    <div class="class-card" data-class="vanguard" 
                         data-label="Vanguarda de Ferro"
                         data-hp="90" data-atk="60" data-spd="30"
                         data-lore="Criado nas forjas da Cidadela, o Vanguarda é uma muralha impenetrável. Sua espada não busca glória, apenas o silêncio de seus inimigos.">
                        <span class="class-icon">⚔️</span>
                        <span class="class-name">Vanguarda</span>
                    </div>
                    
                    <div class="class-card" data-class="weaver" 
                         data-label="Tecelão Arcano"
                         data-hp="40" data-atk="95" data-spd="50"
                         data-lore="Os Tecelões manipulam as correntes da realidade. Frágeis fisicamente, carregam o poder de extinguir exércitos com um sussurro.">
                        <span class="class-icon">🔮</span>
                        <span class="class-name">Tecelão</span>
                    </div>

                    <div class="class-card" data-class="wraith" 
                         data-label="Espectro das Sombras"
                         data-hp="50" data-atk="70" data-spd="95"
                         data-lore="Nunca visto, apenas sentido. O Espectro caminha entre os planos, atacando os pontos vitais antes mesmo de ser notado.">
                        <span class="class-icon">🗡️</span>
                        <span class="class-name">Espectro</span>
                    </div>
                </div>
                <input type="hidden" name="class" id="classInput">
            </div>

            <div>
                <div class="section-title">Selecione sua Aparência</div>
                <div class="avatar-scroll" id="avatarGrid">
                    <img src="{{ asset('img/avatar-1.png') }}" class="avatar-option" data-src="{{ asset('img/avatar-1.png') }}">
                    <img src="{{ asset('img/avatar-2.png') }}" class="avatar-option" data-src="{{ asset('img/avatar-2.png') }}">
                    <img src="{{ asset('img/avatar-3.png') }}" class="avatar-option" data-src="{{ asset('img/avatar-3.png') }}">
                    <img src="{{ asset('img/avatar-4.png') }}" class="avatar-option" data-src="{{ asset('img/avatar-4.png') }}">
                    <img src="{{ asset('img/avatar-5.png') }}" class="avatar-option" data-src="{{ asset('img/avatar-5.png') }}">
                </div>
                <input type="hidden" name="avatar" id="avatarInput">
            </div>

            <button type="submit" id="submitBtn" class="forge-btn" disabled>Iniciar Jornada</button>
        </form>

        <aside class="preview-column">
            <div class="preview-card">
                <div class="portrait-frame">
                    <img src="{{ asset('img/default-avatar.png') }}" id="previewImg" class="portrait-img">
                </div>
                
                <h2 id="previewName" class="char-title">Sem Nome</h2>
                <div id="previewClass" class="char-class">Alma Perdida</div>
                
                <div class="lore-box">
                    <p id="previewLore">Selecione uma linhagem para revelar sua história...</p>
                </div>

                <div class="stats-container">
                    <div class="stat-row">
                        <span class="stat-label">VITALIDADE</span>
                        <div class="stat-bar-bg"><div class="stat-bar-fill" id="barHP" style="width: 0%"></div></div>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">PODER</span>
                        <div class="stat-bar-bg"><div class="stat-bar-fill" id="barAtk" style="width: 0%"></div></div>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">AGILIDADE</span>
                        <div class="stat-bar-bg"><div class="stat-bar-fill" id="barSpd" style="width: 0%"></div></div>
                    </div>
                </div>
            </div>
        </aside>

    </main>

    <script>
        document.documentElement.classList.remove('no-js');

        document.addEventListener('DOMContentLoaded', () => {
            // State Refs
            const els = {
                form: document.getElementById('heroForm'),
                nameIn: document.getElementById('nameInput'),
                classIn: document.getElementById('classInput'),
                avatarIn: document.getElementById('avatarInput'),
                btn: document.getElementById('submitBtn'),
                
                // Preview Refs
                pName: document.getElementById('previewName'),
                pClass: document.getElementById('previewClass'),
                pImg: document.getElementById('previewImg'),
                pLore: document.getElementById('previewLore'),
                
                // Bars
                barHP: document.getElementById('barHP'),
                barAtk: document.getElementById('barAtk'),
                barSpd: document.getElementById('barSpd'),
                
                // Groups
                classCards: document.querySelectorAll('.class-card'),
                avatarOpts: document.querySelectorAll('.avatar-option')
            };

            // --- Logic ---

            const updateValidation = () => {
                const hasName = els.nameIn.value.trim().length >= 3;
                const hasClass = els.classIn.value !== '';
                const hasAvatar = els.avatarIn.value !== '';
                
                els.btn.disabled = !(hasName && hasClass && hasAvatar);
            };

            // Name Input
            els.nameIn.addEventListener('input', (e) => {
                const val = e.target.value.trim();
                els.pName.textContent = val || 'Sem Nome';
                updateValidation();
            });

            // Class Selection
            els.classCards.forEach(card => {
                card.addEventListener('click', () => {
                    // UI Update
                    els.classCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');

                    // Data Set
                    els.classIn.value = card.dataset.class;
                    
                    // Preview Update
                    els.pClass.textContent = card.dataset.label;
                    
                    // Lore Animation
                    els.pLore.style.animation = 'none';
                    els.pLore.offsetHeight; /* trigger reflow */
                    els.pLore.style.animation = 'fadeIn 0.8s forwards';
                    els.pLore.textContent = card.dataset.lore;

                    // Stats Animation
                    els.barHP.style.width = card.dataset.hp + '%';
                    els.barAtk.style.width = card.dataset.atk + '%';
                    els.barSpd.style.width = card.dataset.spd + '%';

                    updateValidation();
                });
            });

            // Avatar Selection
            els.avatarOpts.forEach(opt => {
                opt.addEventListener('click', () => {
                    // UI
                    els.avatarOpts.forEach(a => a.classList.remove('selected'));
                    opt.classList.add('selected');

                    // Data
                    const src = opt.dataset.src;
                    els.avatarIn.value = src; // Note: Adjust value path if needed for backend

                    // Preview
                    els.pImg.style.opacity = 0;
                    setTimeout(() => {
                        els.pImg.src = src;
                        els.pImg.style.opacity = 1;
                    }, 200);

                    updateValidation();
                });
            });

        });
    </script>
</body>
</html>