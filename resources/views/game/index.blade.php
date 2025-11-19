<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Forja</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* --- PALETA NÓRDICA ESCURA --- */
            --bg-void: #0a0b10;
            --panel-bg: #14151a;
            --blood-red: #8a1c1c;
            --blood-hover: #b71c1c;
            --steel: #a8b2ba;
            --gold: #c5a059;
            --text-main: #dcd6c8;
            --text-muted: #8899a6;
            --border-color: #2a2b30;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Crimson Text', serif;
            background-color: var(--bg-void);
            background-image: linear-gradient(to bottom, rgba(10, 11, 16, 0.9), rgba(10, 11, 16, 0.98)), url("https://images.unsplash.com/photo-1519074069444-1ba4fff66d16?q=80&w=2070&auto=format&fit=crop");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        /* Header */
        .main-header { margin-bottom: 40px; text-align: center; }
        .main-title {
            font-family: 'Cinzel', serif; font-weight: 900; font-size: clamp(2.5rem, 5vw, 4rem);
            color: var(--steel); text-transform: uppercase; letter-spacing: 4px;
            text-shadow: 0 5px 20px rgba(0,0,0,0.8);
            border-bottom: 3px solid var(--blood-red); padding-bottom: 10px;
        }
        .subtitle { color: var(--blood-red); font-family: 'Cinzel', serif; letter-spacing: 3px; margin-top: 10px; }

        /* Layout Grid */
        .forge-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 40px;
            max-width: 1100px;
            width: 100%;
            animation: fadeIn 1s ease-out;
        }

        /* Coluna Esquerda (Formulário) */
        .form-column { display: flex; flex-direction: column; gap: 40px; }

        /* Inputs */
        .input-group { position: relative; }
        .hero-input {
            width: 100%; background: rgba(0,0,0,0.3); border: 1px solid var(--border-color);
            border-left: 3px solid var(--blood-red);
            padding: 20px; font-family: 'Cinzel', serif; font-size: 1.5rem; color: #fff;
            transition: 0.3s;
        }
        .hero-input:focus { outline: none; border-color: var(--steel); background: rgba(0,0,0,0.5); }
        .hero-input::placeholder { color: rgba(255,255,255,0.2); }

        /* Títulos de Seção */
        .section-label {
            font-family: 'Cinzel', serif; font-size: 1.2rem; color: var(--gold);
            margin-bottom: 15px; display: flex; align-items: center; gap: 10px;
        }
        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--border-color); }

        /* Lendas Vivas (Presets) */
        .presets-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 15px; }
        .preset-card {
            background: var(--panel-bg); border: 1px solid var(--border-color);
            padding: 10px; cursor: pointer; transition: 0.3s; text-align: center;
        }
        .preset-card:hover { border-color: var(--blood-red); transform: translateY(-5px); }
        .preset-img { width: 60px; height: 60px; border-radius: 50%; margin-bottom: 10px; object-fit: cover; border: 2px solid #333; }
        .preset-name { font-family: 'Cinzel', serif; font-size: 0.8rem; color: var(--text-muted); }

        /* Classes Grid */
        .class-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; }
        .class-card {
            background: var(--panel-bg); border: 1px solid var(--border-color);
            padding: 20px 10px; text-align: center; cursor: pointer; transition: 0.3s;
            position: relative; overflow: hidden;
        }
        .class-card:hover { border-color: var(--blood-red); background: rgba(138, 28, 28, 0.1); }
        .class-card.selected { border-color: var(--blood-red); background: rgba(138, 28, 28, 0.2); box-shadow: 0 0 15px rgba(138, 28, 28, 0.2); }
        
        .class-icon { 
            font-family: 'Cinzel', serif; 
            font-size: 1.8rem; 
            margin-bottom: 10px; 
            display: block; 
            height: 30px; 
            line-height: 1; 
            color: var(--steel); 
        }
        
        /* Símbolos Rúnicos */
        .class-card[data-class="berserker"] .class-icon::before { content: "ᚠ"; }
        .class-card[data-class="huscarl"] .class-icon::before { content: "ᛋ"; }
        .class-card[data-class="mercenary"] .class-icon::before { content: "ᛟ"; }
        .class-card[data-class="hunter"] .class-icon::before { content: "ᛇ"; }
        .class-card[data-class="seer"] .class-icon::before { content: "ᛞ"; }

        .class-name { font-family: 'Cinzel', serif; font-weight: bold; font-size: 0.9rem; }

        /* Avatar Selector */
        .avatar-row { display: flex; gap: 15px; overflow-x: auto; padding-bottom: 10px; }
        .avatar-option {
            width: 70px; height: 70px; border-radius: 50%; border: 2px solid #333;
            cursor: pointer; transition: 0.3s; flex-shrink: 0; object-fit: cover;
        }
        .avatar-option:hover { border-color: var(--steel); }
        .avatar-option.selected { border-color: var(--blood-red); transform: scale(1.1); box-shadow: 0 0 15px rgba(0,0,0,0.5); }

        /* Coluna Direita (Preview) */
        .preview-column { position: relative; }
        .preview-card {
            position: sticky; top: 20px;
            background: var(--panel-bg); border: 1px solid var(--border-color);
            padding: 40px 30px; text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .preview-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--blood-red), transparent);
        }

        .char-portrait-large {
            width: 150px; height: 150px; margin: 0 auto 25px;
            border: 4px double var(--steel); border-radius: 50%;
            overflow: hidden; background: #000;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
        }
        .char-portrait-large img { width: 100%; height: 100%; object-fit: cover; }

        .preview-name { font-family: 'Cinzel', serif; font-size: 2rem; color: var(--gold); margin: 0; line-height: 1; }
        .preview-class { font-family: 'Cinzel', serif; color: var(--blood-red); font-size: 1rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; }

        .stats-box { text-align: left; border-top: 1px solid var(--border-color); padding-top: 20px; }
        .stat-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; font-size: 0.9rem; }
        .stat-label { color: var(--text-muted); font-family: 'Cinzel', serif; }
        .stat-val { font-weight: bold; color: #fff; }
        
        .stat-bar { flex: 1; height: 4px; background: #222; margin: 0 15px; border-radius: 2px; overflow: hidden; }
        .stat-fill { height: 100%; width: 0%; transition: width 0.5s ease; }
        .fill-hp { background: #ef4444; }
        .fill-atk { background: #3b82f6; }
        .fill-spd { background: #eab308; }

        /* Botão Final */
        .forge-btn {
            width: 100%; padding: 20px; background: transparent;
            border: 1px solid var(--blood-red); color: var(--blood-red);
            font-family: 'Cinzel', serif; font-weight: 900; font-size: 1.2rem;
            text-transform: uppercase; letter-spacing: 3px;
            cursor: pointer; transition: 0.3s; margin-top: 20px;
        }
        .forge-btn:hover:not(:disabled) { background: var(--blood-red); color: #fff; box-shadow: 0 0 30px rgba(138, 28, 28, 0.4); }
        .forge-btn:disabled { border-color: #333; color: #555; cursor: not-allowed; }

        /* Mobile */
        @media (max-width: 900px) {
            .forge-container { grid-template-columns: 1fr; gap: 30px; }
            .preview-column { order: -1; }
            .preview-card { position: relative; top: 0; padding: 20px; }
            .char-portrait-large { width: 100px; height: 100px; }
            .preview-name { font-size: 1.5rem; }
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <header class="main-header">
        <h1 class="main-title">Hero Kingdom</h1>
        <div class="subtitle">A Saga do Norte</div>
    </header>

    <div class="forge-container">
        
        <!-- COLUNA 1: OPÇÕES -->
        <form id="heroForm" class="form-column" method="POST" action="{{ route('character.store') }}">
            @csrf
            
            <!-- Input Nome -->
            <div class="input-group">
                <input type="text" name="name" id="nameInput" class="hero-input" placeholder="Nome do seu Guerreiro..." autocomplete="off" maxlength="20" required>
            </div>

            <!-- Lendas Vivas (Presets) -->
            <div>
                <div class="section-label">Lendas Vivas</div>
                <div class="presets-grid">
                    <div class="preset-card" onclick="applyPreset('thorfinn')">
                        <img src="https://source.unsplash.com/random/128x128/?viking-rogue-portrait,fantasy,dark" class="preset-img">
                        <div class="preset-name">O Vingador</div>
                    </div>
                    <div class="preset-card" onclick="applyPreset('askeladd')">
                        <img src="https://source.unsplash.com/random/128x128/?viking-leader-portrait,fantasy,dark" class="preset-img">
                        <div class="preset-name">O Estrategista</div>
                    </div>
                    <div class="preset-card" onclick="applyPreset('thorkell')">
                        <img src="https://source.unsplash.com/random/128x128/?viking-berserker-portrait,fantasy,dark" class="preset-img">
                        <div class="preset-name">O Gigante</div>
                    </div>
                </div>
            </div>

            <!-- Classes (Apenas 5) -->
            <div>
                <div class="section-label">Caminho de Batalha</div>
                <div class="class-grid">
                    <div class="class-card" data-class="berserker" data-label="Berserker" data-hp="95" data-atk="90" data-spd="40">
                        <span class="class-icon"></span> <span class="class-name">Berserker</span>
                    </div>
                    <div class="class-card" data-class="huscarl" data-label="Huscarl" data-hp="100" data-atk="60" data-spd="30">
                        <span class="class-icon"></span> <span class="class-name">Huscarl</span>
                    </div>
                    <div class="class-card" data-class="mercenary" data-label="Mercenário" data-hp="70" data-atk="70" data-spd="70">
                        <span class="class-icon"></span> <span class="class-name">Mercenário</span>
                    </div>
                    <div class="class-card" data-class="hunter" data-label="Caçador" data-hp="50" data-atk="80" data-spd="85">
                        <span class="class-icon"></span> <span class="class-name">Caçador</span>
                    </div>
                    <div class="class-card" data-class="seer" data-label="Vidente" data-hp="40" data-atk="50" data-spd="60">
                        <span class="class-icon"></span> <span class="class-name">Vidente</span>
                    </div>
                </div>
                <input type="hidden" name="class" id="classInput">
            </div>

            <!-- Avatares (Gerados Automaticamente - Unsplash) -->
            <div>
                <div class="section-label">Rosto</div>
                <div class="avatar-row" id="avatarRow">
                    <!-- Avatars will be generated here by JS -->
                </div>
                <input type="hidden" name="avatar" id="avatarInput">
            </div>

            <button type="submit" id="submitBtn" class="forge-btn" disabled>Gravar na História</button>
        </form>

        <!-- COLUNA 2: PREVIEW -->
        <aside class="preview-column">
            <div class="preview-card">
                <div class="char-portrait-large">
                    <img src="https://source.unsplash.com/random/200x200/?viking-portrait,fantasy,dark" id="previewImg">
                </div>
                
                <h2 id="previewName" class="preview-name">Sem Nome</h2>
                <div id="previewClass" class="preview-class">Alma Perdida</div>
                
                <div class="stats-box">
                    <div class="stat-row">
                        <span class="stat-label">Vigor</span>
                        <div class="stat-bar"><div class="stat-fill fill-hp" id="barHP"></div></div>
                        <span class="stat-val" id="valHP">0</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Força</span>
                        <div class="stat-bar"><div class="stat-fill fill-atk" id="barAtk"></div></div>
                        <span class="stat-val" id="valAtk">0</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Agilidade</span>
                        <div class="stat-bar"><div class="stat-fill fill-spd" id="barSpd"></div></div>
                        <span class="stat-val" id="valSpd">0</span>
                    </div>
                </div>
            </div>
        </aside>

    </div>

    <script>
        document.documentElement.classList.remove('no-js');

        // Palavras-chave para avatares aleatórios
        const AVATAR_TAGS = [
            'viking-portrait,dark,fantasy',
            'nordic-warrior,dark-fantasy',
            'medieval-knight-portrait,gritty',
            'fantasy-hero-dark-mood',
            'barbarian-portrait,grim',
            'sorcerer-portrait,mystical',
            'archer-portrait,hooded',
            'shieldmaiden-portrait,brave'
        ];

        document.addEventListener('DOMContentLoaded', () => {
            // --- Refs ---
            const els = {
                form: document.getElementById('heroForm'),
                nameIn: document.getElementById('nameInput'),
                classIn: document.getElementById('classInput'),
                avatarIn: document.getElementById('avatarInput'),
                btn: document.getElementById('submitBtn'),
                pName: document.getElementById('previewName'),
                pClass: document.getElementById('previewClass'),
                pImg: document.getElementById('previewImg'),
                barHP: document.getElementById('barHP'), barAtk: document.getElementById('barAtk'), barSpd: document.getElementById('barSpd'),
                valHP: document.getElementById('valHP'), valAtk: document.getElementById('valAtk'), valSpd: document.getElementById('valSpd'),
                classCards: document.querySelectorAll('.class-card'),
                avatarRow: document.getElementById('avatarRow')
            };

            // --- DEFINIR CHECK PRIMEIRO ---
            const check = () => {
                const valid = els.nameIn.value.length >= 2 && els.classIn.value !== '' && els.avatarIn.value !== '';
                els.btn.disabled = !valid;
            };

            function selectAvatar(src, el) {
                document.querySelectorAll('.avatar-option').forEach(a => a.classList.remove('selected'));
                if(el) el.classList.add('selected');
                els.avatarIn.value = src;
                els.pImg.src = src;
                check();
            }

            // --- Gerar Avatares Aleatórios da Unsplash ---
            function generateAvatars(count = 8) {
                els.avatarRow.innerHTML = ''; // Limpa os avatares antigos
                for (let i = 0; i < count; i++) {
                    const randomTag = AVATAR_TAGS[Math.floor(Math.random() * AVATAR_TAGS.length)];
                    const img = document.createElement('img');
                    // source.unsplash.com/random/[width]x[height]/?tags,tags...
                    img.src = `https://source.unsplash.com/random/70x70/?${randomTag}&sig=${Math.random()}`; // Adiciona sig para forçar nova imagem
                    img.className = 'avatar-option';
                    img.onclick = () => selectAvatar(img.src, img);
                    els.avatarRow.appendChild(img);
                }
                // Seleciona um avatar inicial automaticamente
                if (els.avatarRow.firstElementChild) {
                    selectAvatar(els.avatarRow.firstElementChild.src, els.avatarRow.firstElementChild);
                }
            }
            generateAvatars(); // Gera avatares no carregamento

            // --- Presets ---
            window.applyPreset = (hero) => {
                const presets = {
                    'thorfinn': { 
                        name: 'Thorfinn', 
                        class: 'hunter', 
                        img: 'https://source.unsplash.com/random/128x128/?viking-rogue-portrait,fantasy,dark&sig=thorfinn' 
                    },
                    'askeladd': { 
                        name: 'Askeladd', 
                        class: 'mercenary', 
                        img: 'https://source.unsplash.com/random/128x128/?viking-leader-portrait,fantasy,dark&sig=askeladd' 
                    },
                    'thorkell': { 
                        name: 'Thorkell', 
                        class: 'berserker', 
                        img: 'https://source.unsplash.com/random/128x128/?viking-berserker-portrait,fantasy,dark&sig=thorkell' 
                    }
                };
                const data = presets[hero];
                
                els.nameIn.value = data.name;
                els.pName.textContent = data.name; // Atualiza o preview imediatamente
                
                // Click na classe correta
                const classCard = document.querySelector(`.class-card[data-class="${data.class}"]`);
                if(classCard) classCard.click();

                // Define o avatar do preset
                selectAvatar(data.img, null); // Nenhuma opção na linha de avatares será selecionada
                els.pImg.src = data.img; // Atualiza a imagem do preview
                
                check();
            };

            els.nameIn.addEventListener('input', (e) => {
                els.pName.textContent = e.target.value || 'Sem Nome';
                check();
            });

            els.classCards.forEach(card => {
                card.addEventListener('click', () => {
                    els.classCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    
                    els.classIn.value = card.dataset.class;
                    els.pClass.textContent = card.dataset.label;
                    
                    // Animates bars relative to max 100 (visual only)
                    els.barHP.style.width = card.dataset.hp + '%';
                    els.barAtk.style.width = card.dataset.atk + '%';
                    els.barSpd.style.width = card.dataset.spd + '%';
                    
                    els.valHP.textContent = card.dataset.hp;
                    els.valAtk.textContent = card.dataset.atk;
                    els.valSpd.textContent = card.dataset.spd;

                    check();
                });
            });
            
            // Opcional: define um avatar padrão para o input caso nada seja clicado.
            els.avatarIn.value = els.pImg.src;

            // --- AJAX Submit ---
            els.form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = els.btn;
                const originalText = btn.textContent;
                btn.disabled = true; btn.textContent = "Forjando Destino...";

                try {
                    const res = await fetch(els.form.action, {
                        method: 'POST',
                        body: new FormData(els.form),
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    
                    if(res.ok && data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        alert('Os deuses rejeitaram sua oferenda: ' + (data.message || 'Erro desconhecido'));
                        btn.disabled = false; btn.textContent = originalText;
                    }
                } catch(err) {
                    console.error(err);
                    alert('O destino está nublado (Erro de Conexão).');
                    btn.disabled = false; btn.textContent = originalText;
                }
            });
        });
    </script>
</body>
</html>