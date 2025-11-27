<!DOCTYPE html>
<html lang="pt-br" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Lenda</title>

    <link rel="icon" href="{{ asset('img/logo.jpg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Paleta Hero Kingdom */
            --bg-deep: #050505;
            --bg-gradient: radial-gradient(circle at center, #1a1c29 0%, #000000 100%);
            
            /* Dourado (mantido para bordas e detalhes) */
            --gold-primary: #cfb568;
            --gold-light: #fceeb5;
            --gold-dark: #8a7331;

            /* --- NOVA PALETA: DIAMANTE MÍSTICO (Para Títulos e Botões) --- */
            --diamond-light: #e0f7fa;
            --diamond-main: #00e5ff;
            --diamond-dark: #006064;
            --diamond-glow: rgba(0, 229, 255, 0.6);
            
            --glass-panel: rgba(20, 20, 30, 0.85);
            --glass-border: rgba(207, 181, 104, 0.3);
            
            --text-main: #e0e0e0;
            --text-muted: #8b9bb4;
            
            --danger: #ff4444;
            --success: #00c851;
        }

        *, *::before, *::after { box-sizing: border-box; }
        .no-js body { visibility: hidden; }

        body {
            margin: 0; padding: 0;
            font-family: 'Lato', sans-serif;
            background: var(--bg-deep);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            
            background: url("{{ asset('img/background.gif') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        body::after {
            content: ''; position: fixed; inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 0;
        }

        /* --- Preloader Místico --- */
        .preloader {
            position: fixed; inset: 0; z-index: 999;
            background: #000;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        .preloader.is-hidden { opacity: 0; visibility: hidden; }
        
        .rune-spinner {
            width: 60px; height: 60px;
            border: 2px solid var(--diamond-dark);
            border-top-color: var(--diamond-main);
            border-radius: 50%;
            animation: spin 1.5s linear infinite;
            box-shadow: 0 0 15px var(--diamond-main);
        }
        .preloader p {
            margin-top: 20px; font-family: 'Cinzel', serif; letter-spacing: 3px; color: var(--diamond-main);
            animation: pulse 2s infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes pulse { 50% { opacity: 0.5; } }

        /* --- Container Principal --- */
        .kingdom-interface {
            position: relative; z-index: 10;
            width: 100%; max-width: 900px;
            padding: 40px 20px;
            display: flex; flex-direction: column; align-items: center;
        }

        /* --- TÍTULO RPG REFINADO --- */
        .title-container {
            position: relative;
            margin-bottom: 60px;
            text-align: center;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: clamp(3rem, 8vw, 5rem); /* Maior */
            margin: 0;
            
            /* Efeito Metálico */
            background: linear-gradient(to bottom, #ffffff 0%, var(--diamond-light) 40%, var(--diamond-main) 50%, var(--diamond-dark) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            
            /* Sombra forte para destacar do fundo */
            filter: drop-shadow(0 0 5px rgba(0,229,255,0.5)) drop-shadow(0 5px 10px rgba(0,0,0,1));
            letter-spacing: 4px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
        }

        /* Adornos Laterais do Título */
        h1::before, h1::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 60px; height: 2px;
            background: linear-gradient(90deg, transparent, var(--diamond-main));
            opacity: 0.7;
        }
        h1::before { right: 100%; margin-right: 20px; transform: scaleX(-1); }
        h1::after { left: 100%; margin-left: 20px; background: linear-gradient(90deg, var(--diamond-main), transparent); }

        /* Subtítulo decorativo */
        .title-decoration {
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            color: var(--diamond-main);
            letter-spacing: 8px;
            text-transform: uppercase;
            opacity: 0.8;
            margin-top: 5px;
            text-shadow: 0 0 10px var(--diamond-glow);
        }

        /* --- BOTÕES RPGZADOS (Estilo Tech/Magic) --- */
        .btn-group {
            display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;
            margin-bottom: 40px;
        }

        .royal-btn {
            position: relative;
            padding: 18px 45px;
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--diamond-main);
            text-decoration: none;
            cursor: pointer;
            background: rgba(0, 20, 30, 0.6);
            border: none;
            transition: all 0.3s ease;
            
            /* Cortar os cantos (Chamfered Edges) */
            clip-path: polygon(
                15px 0, 100% 0, 
                100% calc(100% - 15px), calc(100% - 15px) 100%, 
                0 100%, 0 15px
            );
        }

        /* Borda simulada e Brilho (Pseudo-elementos para contornar o clip-path) */
        .royal-btn::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(45deg, var(--diamond-dark), transparent, var(--diamond-dark));
            z-index: -1;
            transition: 0.4s;
            opacity: 0.5;
        }
        
        /* Linhas de Borda manuais para o efeito cortado */
        .royal-btn::after {
            content: ''; position: absolute; inset: 0;
            box-shadow: inset 0 0 0 2px var(--diamond-dark), inset 0 0 20px rgba(0,229,255,0.1);
            pointer-events: none;
            z-index: 1;
            /* Simular borda no clip-path é difícil, então usamos inset shadow forte */
        }

        .royal-btn:hover {
            color: #fff;
            text-shadow: 0 0 10px var(--diamond-main);
            transform: translateY(-3px);
            background: rgba(0, 229, 255, 0.15);
        }

        .royal-btn:hover::after {
            box-shadow: inset 0 0 0 2px var(--diamond-main), inset 0 0 30px var(--diamond-glow);
        }

        .royal-btn.active {
            background: rgba(0, 96, 100, 0.8);
            color: #fff;
        }
        .royal-btn.active::after {
            box-shadow: inset 0 0 0 2px var(--gold-primary); /* Dourado quando ativo para contraste */
        }

        /* --- Lista de Personagens (O Pergaminho) --- */
        .hero-scroll-container {
            width: 100%;
            max-height: 0; opacity: 0;
            overflow: hidden;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--glass-panel);
            border: 1px solid var(--glass-border);
            border-radius: 4px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        .hero-scroll-container.is-visible {
            max-height: 80vh; opacity: 1; margin-top: 20px;
            overflow-y: auto;
        }
        
        .hero-scroll-container::-webkit-scrollbar { width: 8px; }
        .hero-scroll-container::-webkit-scrollbar-track { background: rgba(0,0,0,0.3); }
        .hero-scroll-container::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 4px; }

        .card-grid {
            padding: 30px;
            display: grid; grid-template-columns: 1fr; gap: 20px;
        }

        .empty-realm {
            text-align: center; padding: 50px; color: var(--text-muted);
            font-style: italic; font-family: 'Cinzel', serif;
        }

        /* --- Cartão do Herói --- */
        .hero-card {
            display: grid;
            grid-template-columns: 80px 1fr auto;
            align-items: center;
            gap: 25px;
            background: linear-gradient(90deg, rgba(255,255,255,0.03) 0%, transparent 100%);
            border: 1px solid transparent;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 20px;
            transition: all 0.3s ease;
            opacity: 0; transform: translateY(20px);
        }

        .hero-card.is-in-view { opacity: 1; transform: translateY(0); }
        .hero-card:hover {
            background: linear-gradient(90deg, rgba(0, 229, 255, 0.05) 0%, transparent 100%);
            border-left: 3px solid var(--diamond-main);
            padding-left: 25px;
        }

        .hero-avatar-frame {
            width: 80px; height: 80px;
            border-radius: 50%;
            border: 2px solid var(--gold-dark);
            overflow: hidden;
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }

        .hero-avatar-frame img { width: 100%; height: 100%; object-fit: cover; }

        .hero-details h2 {
            margin: 0; font-family: 'Cinzel', serif;
            font-size: 1.4rem; color: var(--gold-light);
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        .hero-stats {
            display: flex; gap: 15px; margin-top: 8px;
            font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;
        }
        .stat-value { color: var(--text-main); font-weight: 700; }

        /* Ações do Card */
        .hero-actions {
            display: flex; flex-direction: column; gap: 8px; align-items: flex-end;
        }

        .action-link {
            background: none; border: none; cursor: pointer;
            font-family: 'Lato', sans-serif; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;
            color: var(--text-muted); transition: 0.2s;
            text-decoration: none; padding: 5px 10px;
        }

        .action-link:hover { color: var(--text-main); }
        
        .action-link.play { 
            color: var(--diamond-main); 
            font-weight: bold; 
            border: 1px solid var(--diamond-dark); 
            border-radius: 4px; 
        }
        .action-link.play:hover { 
            background: var(--diamond-main); 
            color: #000; 
            box-shadow: 0 0 10px var(--diamond-glow);
        }
        
        .action-link.delete:hover { color: var(--danger); text-shadow: 0 0 8px rgba(255,0,0,0.5); }

        /* --- Modais --- */
        .modal-backdrop {
            position: fixed; inset: 0; z-index: 1000;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(5px);
            display: flex; justify-content: center; align-items: center;
            opacity: 0; visibility: hidden; transition: 0.3s;
        }
        .modal-backdrop.visible { opacity: 1; visibility: visible; }

        .modal-content {
            background: #121212;
            border: 1px solid var(--diamond-dark);
            padding: 40px; width: 90%; max-width: 500px;
            text-align: center;
            box-shadow: 0 0 40px rgba(0, 229, 255, 0.1);
            transform: scale(0.95); transition: 0.3s;
            position: relative;
        }
        .modal-content::after {
            content: ''; position: absolute; inset: 5px; 
            border: 1px solid rgba(0, 229, 255, 0.1); pointer-events: none;
        }

        .modal-backdrop.visible .modal-content { transform: scale(1); }

        .modal-title {
            font-family: 'Cinzel', serif; color: var(--diamond-main); margin-bottom: 20px; font-size: 1.5rem;
        }

        .modal-input {
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid #333;
            color: white; padding: 15px; font-family: 'Lato', sans-serif; font-size: 1rem;
            margin-bottom: 25px; text-align: center;
        }
        .modal-input:focus { outline: none; border-color: var(--diamond-main); box-shadow: 0 0 10px rgba(0,229,255,0.2); }

        .modal-footer { display: flex; justify-content: center; gap: 15px; }

        .modal-btn {
            padding: 10px 30px; cursor: pointer; font-family: 'Cinzel', serif; font-weight: bold;
            background: transparent; border: 1px solid #333; color: #888; transition: 0.2s;
        }
        .modal-btn:hover { border-color: #fff; color: #fff; }
        
        .modal-btn.confirm { border-color: var(--diamond-dark); color: var(--diamond-main); }
        .modal-btn.confirm:hover { background: var(--diamond-main); color: #000; box-shadow: 0 0 15px var(--diamond-glow); }
        
        .modal-btn.danger:hover { border-color: var(--danger); color: var(--danger); box-shadow: 0 0 15px rgba(255,0,0,0.4); }

        .status-msg { margin-top: 15px; font-size: 0.8rem; height: 20px; }
        .status-msg.success { color: var(--diamond-main); }
        .status-msg.error { color: var(--danger); }

        @media (max-width: 600px) {
            h1 { font-size: 2.5rem; }
            h1::before, h1::after { display: none; } /* Esconde adornos no mobile */
            .hero-card { grid-template-columns: 60px 1fr; grid-template-rows: auto auto; }
            .hero-actions { grid-column: 1 / -1; flex-direction: row; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px; margin-top: 10px; }
        }
    </style>
</head>
<body>

    <div class="preloader" id="preloader">
        <div class="rune-spinner"></div>
        <p>Invocando Reino...</p>
    </div>

    <main class="kingdom-interface">
        <div class="title-container">
            <h1>Hero Kingdom</h1>
            <div class="title-decoration">◈ A Lenda Eterna ◈</div>
        </div>

        <div class="btn-group">
            <a href="{{ route('character.create') }}" class="royal-btn">Novo Herói</a>
            <button id="toggleListBtn" class="royal-btn" data-open="Carregar Jogo" data-close="Fechar Pergaminho">
                Carregar Jogo
            </button>
        </div>

        <section id="scrollContainer" class="hero-scroll-container">
            <div class="card-grid" id="cardGrid">
                @if($characters->isEmpty())
                    <div class="empty-realm">
                        <p>O reino está vazio. Nenhum herói atendeu ao chamado.</p>
                    </div>
                @else
                    @foreach($characters as $char)
                        <article class="hero-card" data-id="{{ $char->id }}" data-name="{{ $char->name }}">
                            <div class="hero-avatar-frame">
                                <img src="{{ asset($char->avatar ?? 'img/default-avatar.png') }}" alt="Hero Avatar">
                            </div>
                            <div class="hero-details">
                                <h2 class="char-name">{{ $char->name }}</h2>
                                <div class="hero-stats">
                                    <span>Nível <span class="stat-value">{{ $char->level }}</span></span>
                                    <span>HP <span class="stat-value">{{ $char->hp }}</span></span>
                                </div>
                            </div>
                            <div class="hero-actions">
                                <a href="{{ route('character.play', $char->id) }}" class="action-link play">Entrar no Mundo</a>
                                <button class="action-link edit-btn">Renomear</button>
                                <button class="action-link delete-btn">Exilar</button>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </section>
    </main>

    <!-- Modais (Edit e Delete) permanecem iguais -->
    <div class="modal-backdrop" id="editModal">
        <div class="modal-content">
            <h3 class="modal-title">Batizar Herói</h3>
            <input type="text" id="editInput" class="modal-input" placeholder="Novo Nome" autocomplete="off">
            <div class="modal-footer">
                <button class="modal-btn" data-close>Cancelar</button>
                <button class="modal-btn confirm" id="saveEditBtn">Consagrar</button>
            </div>
            <div class="status-msg" id="editMsg"></div>
        </div>
    </div>

    <div class="modal-backdrop" id="deleteModal">
        <div class="modal-content">
            <h3 class="modal-title" style="color: var(--danger)">Exílio Eterno?</h3>
            <p style="color: #aaa; margin-bottom: 25px;">Esta ação não pode ser desfeita. O herói será esquecido pelas lendas.</p>
            <div class="modal-footer">
                <button class="modal-btn" data-close>Cancelar</button>
                <button class="modal-btn danger" id="confirmDeleteBtn">Exilar</button>
            </div>
            <div class="status-msg" id="deleteMsg"></div>
        </div>
    </div>

    <script>
        document.documentElement.classList.remove('no-js');
        
        document.addEventListener('DOMContentLoaded', () => {
            // --- Referências de UI ---
            const ui = {
                preloader: document.getElementById('preloader'),
                toggleBtn: document.getElementById('toggleListBtn'),
                scrollContainer: document.getElementById('scrollContainer'),
                cardGrid: document.getElementById('cardGrid'),
                modals: {
                    edit: {
                        el: document.getElementById('editModal'),
                        input: document.getElementById('editInput'),
                        save: document.getElementById('saveEditBtn'),
                        msg: document.getElementById('editMsg')
                    },
                    delete: {
                        el: document.getElementById('deleteModal'),
                        confirm: document.getElementById('confirmDeleteBtn'),
                        msg: document.getElementById('deleteMsg')
                    }
                }
            };

            let activeCard = null;

            // --- Inicialização ---
            setTimeout(() => ui.preloader.classList.add('is-hidden'), 800);

            // --- Event Listeners ---
            
            // Toggle Lista
            ui.toggleBtn.addEventListener('click', () => {
                const isVisible = ui.scrollContainer.classList.toggle('is-visible');
                ui.toggleBtn.textContent = isVisible ? ui.toggleBtn.dataset.close : ui.toggleBtn.dataset.open;
                ui.toggleBtn.classList.toggle('active', isVisible);
                
                if (isVisible) animateCards();
            });

            // Animação em cascata
            function animateCards() {
                const cards = document.querySelectorAll('.hero-card');
                cards.forEach((card, index) => {
                    card.classList.remove('is-in-view');
                    setTimeout(() => card.classList.add('is-in-view'), 100 + (index * 100));
                });
            }

            // Ações nos Cards (Delegação de Eventos)
            ui.cardGrid.addEventListener('click', (e) => {
                const btn = e.target;
                const card = btn.closest('.hero-card');
                
                if (!card) return;

                if (btn.classList.contains('edit-btn')) openEdit(card);
                if (btn.classList.contains('delete-btn')) openDelete(card);
            });

            // --- Lógica dos Modais ---

            function openModal(modalEl) {
                modalEl.classList.add('visible');
            }
            
            function closeModal(modalEl) {
                modalEl.classList.remove('visible');
                // Limpa mensagens ao fechar
                const msg = modalEl.querySelector('.status-msg');
                if(msg) msg.textContent = '';
            }

            // Fechar botões genéricos
            document.querySelectorAll('[data-close]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    closeModal(e.target.closest('.modal-backdrop'));
                });
            });

            // --- Edit Logic ---
            function openEdit(card) {
                activeCard = card;
                ui.modals.edit.input.value = card.dataset.name;
                openModal(ui.modals.edit.el);
                ui.modals.edit.input.focus();
            }

            ui.modals.edit.save.addEventListener('click', async () => {
                const newName = ui.modals.edit.input.value.trim();
                const id = activeCard.dataset.id;
                const msgEl = ui.modals.edit.msg;

                if(newName.length < 3) {
                    msgEl.textContent = 'O nome deve ter força (min 3 letras).';
                    msgEl.className = 'status-msg error';
                    return;
                }

                msgEl.textContent = 'Gravando nas pedras...';
                msgEl.className = 'status-msg';

                try {
                    // Simulação de AJAX - Ajuste a rota conforme seu Laravel
                    const response = await fetch(`{{ url('/game/update') }}/${id}`, {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ name: newName })
                    });

                    const data = await response.json();
                    if (!data.success) throw new Error(data.message || 'Falha no ritual.');

                    // Atualiza DOM
                    activeCard.querySelector('.char-name').textContent = newName;
                    activeCard.dataset.name = newName;
                    
                    msgEl.textContent = 'Renomeado com glória!';
                    msgEl.className = 'status-msg success';
                    setTimeout(() => closeModal(ui.modals.edit.el), 1000);

                } catch (error) {
                    msgEl.textContent = error.message;
                    msgEl.className = 'status-msg error';
                }
            });

            // --- Delete Logic ---
            function openDelete(card) {
                activeCard = card;
                openModal(ui.modals.delete.el);
            }

            ui.modals.delete.confirm.addEventListener('click', async () => {
                const id = activeCard.dataset.id;
                const msgEl = ui.modals.delete.msg;

                msgEl.textContent = 'Exilando...';
                
                try {
                    const response = await fetch(`{{ url('/game/delete') }}/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });

                    const data = await response.json();
                    if (!data.success) throw new Error(data.message);

                    // Animação de saída
                    activeCard.style.transition = 'all 0.5s ease';
                    activeCard.style.opacity = '0';
                    activeCard.style.transform = 'translateX(50px)';
                    
                    msgEl.textContent = 'Banido para sempre.';
                    msgEl.className = 'status-msg success';

                    setTimeout(() => {
                        activeCard.remove();
                        closeModal(ui.modals.delete.el);
                        if(ui.cardGrid.children.length === 0) {
                            ui.cardGrid.innerHTML = '<div class="empty-realm"><p>O reino está vazio.</p></div>';
                        }
                    }, 500);

                } catch (error) {
                    msgEl.textContent = 'O herói resiste! (Erro)';
                    msgEl.className = 'status-msg error';
                }
            });
        });
    </script>
</body>
</html>