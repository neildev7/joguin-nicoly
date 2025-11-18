<!DOCTYPE html>
<html lang="pt-br" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Lenda</title>

    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Paleta Hero Kingdom */
            --bg-deep: #050505;
            --bg-gradient: radial-gradient(circle at center, #1a1c29 0%, #000000 100%);
            
            --gold-primary: #cfb568;
            --gold-light: #fceeb5;
            --gold-dark: #8a7331;
            
            --glass-panel: rgba(20, 20, 30, 0.85);
            --glass-border: rgba(207, 181, 104, 0.3);
            
            --text-main: #e0e0e0;
            --text-muted: #8b9bb4;
            
            --danger: #8b0000; /* Sangue escuro */
            --success: #2e7d32; /* Esmeralda */
        }

        *, *::before, *::after { box-sizing: border-box; }
        .no-js body { visibility: hidden; }

        body {
            margin: 0; padding: 0;
            font-family: 'Lato', sans-serif;
            background: var(--bg-deep);
            background-image: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
        }

        /* Background FX opcional (névoa) */
        body::before {
            content: ''; position: fixed; inset: 0;
            background: url("{{ asset('img/fog-texture.png') }}"); /* Opcional */
            opacity: 0.1; pointer-events: none;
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
            border: 2px solid var(--gold-dark);
            border-top-color: var(--gold-light);
            border-radius: 50%;
            animation: spin 1.5s linear infinite;
            box-shadow: 0 0 15px var(--gold-dark);
        }
        .preloader p {
            margin-top: 20px; font-family: 'Cinzel', serif; letter-spacing: 3px; color: var(--gold-primary);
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

        h1 {
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            text-align: center;
            margin: 0 0 50px;
            background: linear-gradient(to bottom, var(--gold-light), var(--gold-primary), var(--gold-dark));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 10px 20px rgba(0,0,0,0.8);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* --- Botões Principais --- */
        .btn-group {
            display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;
            margin-bottom: 40px;
        }

        .royal-btn {
            position: relative;
            background: linear-gradient(180deg, rgba(30,30,40,1) 0%, rgba(10,10,15,1) 100%);
            border: 1px solid var(--gold-dark);
            color: var(--gold-primary);
            padding: 18px 40px;
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            text-decoration: none;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }

        .royal-btn::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(252, 238, 181, 0.1), transparent);
            transition: 0.5s;
        }

        .royal-btn:hover {
            border-color: var(--gold-light);
            color: var(--gold-light);
            box-shadow: 0 0 20px rgba(207, 181, 104, 0.2);
            transform: translateY(-2px);
        }
        
        .royal-btn:hover::before { left: 100%; }
        
        .royal-btn.active {
            background: var(--gold-dark);
            color: #000;
            border-color: var(--gold-light);
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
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
        
        /* Custom Scrollbar */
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
            opacity: 0; transform: translateY(20px); /* Estado inicial para animação */
        }

        .hero-card.is-in-view { opacity: 1; transform: translateY(0); }
        .hero-card:hover {
            background: linear-gradient(90deg, rgba(207, 181, 104, 0.05) 0%, transparent 100%);
            border-left: 3px solid var(--gold-primary);
            padding-left: 25px; /* Slight movement right */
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
        .action-link.play { color: var(--gold-primary); font-weight: bold; border: 1px solid var(--gold-dark); border-radius: 4px; }
        .action-link.play:hover { background: var(--gold-primary); color: #000; }
        .action-link.delete:hover { color: var(--danger); }

        /* --- Modais Épicos --- */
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
            border: 1px solid var(--gold-dark);
            padding: 40px; width: 90%; max-width: 500px;
            text-align: center;
            box-shadow: 0 0 40px rgba(207, 181, 104, 0.15);
            transform: scale(0.95); transition: 0.3s;
            position: relative;
        }
        /* Detalhes decorativos nos cantos */
        .modal-content::after {
            content: ''; position: absolute; inset: 5px; 
            border: 1px solid rgba(207, 181, 104, 0.2); pointer-events: none;
        }

        .modal-backdrop.visible .modal-content { transform: scale(1); }

        .modal-title {
            font-family: 'Cinzel', serif; color: var(--gold-primary); margin-bottom: 20px; font-size: 1.5rem;
        }

        .modal-input {
            width: 100%; background: rgba(255,255,255,0.05); border: 1px solid #333;
            color: white; padding: 15px; font-family: 'Lato', sans-serif; font-size: 1rem;
            margin-bottom: 25px; text-align: center;
        }
        .modal-input:focus { outline: none; border-color: var(--gold-dark); }

        .modal-footer { display: flex; justify-content: center; gap: 15px; }

        .modal-btn {
            padding: 10px 30px; cursor: pointer; font-family: 'Cinzel', serif; font-weight: bold;
            background: transparent; border: 1px solid #333; color: #888; transition: 0.2s;
        }
        .modal-btn:hover { border-color: #fff; color: #fff; }
        .modal-btn.confirm { border-color: var(--gold-dark); color: var(--gold-primary); }
        .modal-btn.confirm:hover { background: var(--gold-dark); color: #000; }
        .modal-btn.danger:hover { border-color: var(--danger); color: var(--danger); }

        .status-msg { margin-top: 15px; font-size: 0.8rem; height: 20px; }
        .status-msg.success { color: var(--success); }
        .status-msg.error { color: var(--danger); }

        @media (max-width: 600px) {
            h1 { font-size: 2.5rem; }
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
        <h1>Hero Kingdom</h1>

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