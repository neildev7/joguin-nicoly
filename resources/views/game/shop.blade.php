<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hero Kingdom | O Mercador Errante</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* --- PALETA VINLAND --- */
            --bg-deep: #0b0c10;
            --bg-wood: #1a1614;
            
            --blood-red: #8a1c1c;
            --cold-steel: #a8b2ba;
            --leather-brown: #5d4037;
            --parchment: #dcd6c8;
            --gold-coin: #c5a059;
            
            --rarity-common: #a8b2ba;
            --rarity-rare: #4a90e2;
            --rarity-epic: #9059ff;
            --rarity-legendary: #ffc107;
            
            --border-steel: 1px solid #3d3d3d;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Crimson Text', serif;
            background-color: var(--bg-deep);
            /* Fundo com neve e escuridão */
            background: linear-gradient(to bottom, rgba(11, 12, 16, 0.9), rgba(11, 12, 16, 0.95)), url("{{ asset('img/shop_bg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            color: var(--parchment);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Alinhar ao topo para scroll */
            padding: 40px 20px;
        }

        /* Container Principal */
        .merchant-hall {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            max-width: 1400px;
            width: 100%;
            position: relative;
            z-index: 10;
            animation: fadeIn 1s ease-out;
        }

        @media (max-width: 950px) {
            .merchant-hall { grid-template-columns: 1fr; }
            .profile-column { order: -1; } /* Perfil acima no mobile */
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Coluna Esquerda (Perfil) --- */
        .profile-card {
            background: var(--bg-wood);
            border: 1px solid var(--leather-brown);
            padding: 30px;
            position: sticky; top: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            display: flex; flex-direction: column; align-items: center;
        }
        
        /* Moldura dupla de ferro */
        .profile-card::before {
            content: ''; position: absolute; inset: 5px;
            border: 1px solid rgba(255,255,255,0.05); pointer-events: none;
        }

        .char-avatar {
            width: 120px; height: 120px;
            border: 4px double var(--cold-steel);
            margin-bottom: 20px;
            object-fit: cover; filter: sepia(0.3);
        }

        .char-name {
            font-family: 'Cinzel', serif; font-size: 1.5rem; color: var(--parchment);
            margin-bottom: 10px; text-align: center; border-bottom: 1px solid var(--blood-red); padding-bottom: 10px; width: 100%;
        }

        .gold-purse {
            font-family: 'Cinzel', serif; font-size: 1.2rem; color: var(--gold-coin);
            margin-bottom: 30px; display: flex; align-items: center; gap: 10px;
            background: rgba(0,0,0,0.3); padding: 10px 20px; border-radius: 4px; border: 1px solid var(--gold-coin);
        }

        .stats-list {
            width: 100%; list-style: none;
            font-size: 0.95rem; color: var(--text-muted);
        }
        .stats-list li {
            display: flex; justify-content: space-between;
            padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .stats-list span { color: var(--parchment); font-weight: bold; }

        /* Botão Prosseguir */
        .btn-proceed {
            margin-top: 30px; width: 100%; padding: 15px;
            background: var(--bg-deep); border: 1px solid var(--cold-steel);
            color: var(--cold-steel); text-align: center; text-decoration: none;
            font-family: 'Cinzel', serif; font-weight: bold; text-transform: uppercase; letter-spacing: 2px;
            transition: 0.3s;
        }
        .btn-proceed:hover {
            background: var(--blood-red); color: #fff; border-color: var(--blood-red);
            box-shadow: 0 0 20px rgba(138, 28, 28, 0.4);
        }

        /* --- Coluna Direita (Loja) --- */
        .shop-section { display: flex; flex-direction: column; gap: 50px; }

        .shop-header h1 {
            font-family: 'Cinzel', serif; font-size: 3rem; color: var(--cold-steel);
            margin: 0; text-shadow: 2px 2px 10px #000;
        }
        .shop-header p {
            font-style: italic; color: var(--text-muted); font-size: 1.1rem; margin-top: 10px;
            border-left: 3px solid var(--blood-red); padding-left: 15px;
        }

        /* Categorias */
        .category-title {
            font-family: 'Cinzel', serif; font-size: 1.5rem; color: var(--leather-brown);
            margin-bottom: 20px; display: flex; align-items: center; gap: 15px;
            text-transform: uppercase; letter-spacing: 2px;
        }
        .category-title::after { content: ''; flex: 1; height: 1px; background: #333; }

        /* Grid de Itens */
        .wares-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        /* Cartão de Item */
        .item-card {
            background: rgba(26, 22, 20, 0.8);
            border: 1px solid #333;
            padding: 20px;
            display: flex; flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
        }
        .item-card:hover {
            border-color: var(--cold-steel);
            transform: translateY(-5px);
            background: rgba(26, 22, 20, 1);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }

        /* Ícone do Item */
        .item-header {
            display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;
        }
        .item-icon {
            font-size: 2.5rem; text-shadow: 0 2px 5px #000;
        }
        .item-rarity {
            font-family: 'Cinzel', serif; font-size: 0.6rem; text-transform: uppercase; letter-spacing: 1px;
            padding: 2px 6px; border: 1px solid;
        }

        /* Cores de Raridade */
        .common { color: var(--rarity-common); border-color: var(--rarity-common); }
        .rare { color: var(--rarity-rare); border-color: var(--rarity-rare); }
        .epic { color: var(--rarity-epic); border-color: var(--rarity-epic); }
        .legendary { color: var(--rarity-legendary); border-color: var(--rarity-legendary); }

        .item-name {
            font-family: 'Cinzel', serif; font-weight: bold; font-size: 1.1rem; color: var(--parchment);
            margin-bottom: 5px;
        }
        
        .item-desc {
            font-size: 0.9rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 15px; flex-grow: 1;
            font-style: italic;
        }
        
        .item-stats {
            font-size: 0.8rem; color: var(--cold-steel); margin-bottom: 15px;
            text-transform: uppercase; letter-spacing: 1px; font-weight: bold;
        }

        .item-footer {
            display: flex; justify-content: space-between; align-items: center;
            border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;
        }

        .item-price {
            font-family: 'Cinzel', serif; color: var(--gold-coin); font-weight: bold; font-size: 1.1rem;
        }

        .buy-btn {
            background: transparent; border: 1px solid var(--gold-coin); color: var(--gold-coin);
            padding: 8px 15px; cursor: pointer; font-family: 'Cinzel', serif; font-weight: bold;
            transition: 0.2s;
        }
        .buy-btn:hover:not(:disabled) {
            background: var(--gold-coin); color: #000;
        }
        .buy-btn:disabled {
            border-color: #444; color: #444; cursor: not-allowed;
        }

        /* Mensagens de Feedback */
        .feedback-overlay {
            position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%);
            background: rgba(11, 12, 16, 0.95); border: 1px solid var(--cold-steel);
            padding: 15px 30px; text-align: center;
            font-family: 'Cinzel', serif;
            opacity: 0; pointer-events: none; transition: opacity 0.3s; z-index: 100;
            min-width: 300px; box-shadow: 0 5px 20px #000;
        }
        .feedback-overlay.show { opacity: 1; transform: translateX(-50%) translateY(0); }
        .feedback-success { color: #7cb342; border-color: #7cb342; }
        .feedback-error { color: var(--blood-red); border-color: var(--blood-red); }

    </style>
</head>
<body>

    <main class="merchant-hall">
        
        <!-- Coluna Perfil -->
        <aside class="profile-column">
            <div class="profile-card">
                <img src="{{ asset($character->avatar ?? 'img/default-avatar.png') }}" alt="Avatar" class="char-avatar">
                <h2 class="char-name">{{ $character->name }}</h2>
                
                <div class="gold-purse">
                    <span>🪙</span> <span id="playerGold">{{ $character->gold }}</span>
                </div>

                <ul class="stats-list">
                    <li><span>Vigor (HP)</span> <span id="stat-hp">{{ $character->hp }}</span></li>
                    <li><span>Vontade (MP)</span> <span id="stat-mp">{{ $character->mp }}</span></li>
                    <li><span>Força</span> <span id="stat-attack">{{ $character->attack }}</span></li>
                    <li><span>Resistência</span> <span id="stat-defense">{{ $character->defense }}</span></li>
                    <li><span>Poções</span> <span id="stat-potions">{{ $character->potions }}</span></li>
                </ul>

                <!-- CORREÇÃO AQUI: Alterado de character.game para character.play -->
                <a href="{{ route('character.play', $character->id) }}" class="btn-proceed">Seguir para Batalha</a>
            </div>
        </aside>

        <!-- Coluna Loja -->
        <section class="shop-section">
            <header class="shop-header">
                <h1>O Mercador Errante</h1>
                <p>"O aço é frio, mas o ouro aquece a alma. Tenho o que você precisa para sobreviver ao inverno."</p>
            </header>

            <!-- Categoria 1: Suprimentos -->
            <div>
                <h3 class="category-title">Suprimentos de Guerra</h3>
                <div class="wares-grid">
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🧪</div>
                            <span class="item-rarity common">Comum</span>
                        </div>
                        <div class="item-name">Poção de Sangue</div>
                        <div class="item-desc">Uma mistura vil de ervas e sangue animal. Fecha feridas rapidamente.</div>
                        <div class="item-stats">+1 Carga de Cura</div>
                        <div class="item-footer">
                            <span class="item-price">50 Ouro</span>
                            <button class="buy-btn" data-id="potion" data-cost="50">Comprar</button>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🍄</div>
                            <span class="item-rarity rare">Raro</span>
                        </div>
                        <div class="item-name">Cogumelo Berserker</div>
                        <div class="item-desc">Induz um frenesi de batalha. Aumenta a força temporariamente, mas nubla a mente.</div>
                        <div class="item-stats">+10 Força (Permanente)</div>
                        <div class="item-footer">
                            <span class="item-price">300 Ouro</span>
                            <button class="buy-btn" data-id="berserker_shroom" data-cost="300">Comprar</button>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🍺</div>
                            <span class="item-rarity common">Comum</span>
                        </div>
                        <div class="item-name">Hidromel Envelhecido</div>
                        <div class="item-desc">Restaura o espírito e a vontade de lutar.</div>
                        <div class="item-stats">+50 Mana</div>
                        <div class="item-footer">
                            <span class="item-price">75 Ouro</span>
                            <button class="buy-btn" data-id="mead" data-cost="75">Comprar</button>
                        </div>
                    </div>
                    
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🥩</div>
                            <span class="item-rarity common">Comum</span>
                        </div>
                        <div class="item-name">Ração de Viagem</div>
                        <div class="item-desc">Carne seca e pão duro. Mantém você vivo na estrada.</div>
                        <div class="item-stats">+20 HP Max</div>
                        <div class="item-footer">
                            <span class="item-price">100 Ouro</span>
                            <button class="buy-btn" data-id="ration" data-cost="100">Comprar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categoria 2: Arsenal -->
            <div>
                <h3 class="category-title">Arsenal de Ferro</h3>
                <div class="wares-grid">
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">⚔️</div>
                            <span class="item-rarity common">Comum</span>
                        </div>
                        <div class="item-name">Espada Curta</div>
                        <div class="item-desc">Lâmina padrão para infantaria. Confiável e fácil de reparar.</div>
                        <div class="item-stats">+5 Ataque</div>
                        <div class="item-footer">
                            <span class="item-price">150 Ouro</span>
                            <button class="buy-btn" data-id="shortsword" data-cost="150">Comprar</button>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🛡️</div>
                            <span class="item-rarity common">Comum</span>
                        </div>
                        <div class="item-name">Escudo Redondo</div>
                        <div class="item-desc">Madeira reforçada com bordas de ferro. Essencial para a parede de escudos.</div>
                        <div class="item-stats">+5 Defesa</div>
                        <div class="item-footer">
                            <span class="item-price">150 Ouro</span>
                            <button class="buy-btn" data-id="roundshield" data-cost="150">Comprar</button>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🪓</div>
                            <span class="item-rarity rare">Raro</span>
                        </div>
                        <div class="item-name">Machado Dinamarquês</div>
                        <div class="item-desc">Uma arma de duas mãos capaz de partir um cavalo ao meio.</div>
                        <div class="item-stats">+15 Ataque</div>
                        <div class="item-footer">
                            <span class="item-price">500 Ouro</span>
                            <button class="buy-btn" data-id="daneaxe" data-cost="500">Comprar</button>
                        </div>
                    </div>
                    
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🕸️</div>
                            <span class="item-rarity rare">Raro</span>
                        </div>
                        <div class="item-name">Cota de Malha</div>
                        <div class="item-desc">Elos de aço entrelaçados. Pesada, mas salva vidas contra cortes.</div>
                        <div class="item-stats">+12 Defesa</div>
                        <div class="item-footer">
                            <span class="item-price">450 Ouro</span>
                            <button class="buy-btn" data-id="chainmail" data-cost="450">Comprar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categoria 3: Relíquias -->
            <div>
                <h3 class="category-title">Relíquias Esquecidas</h3>
                <div class="wares-grid">
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🧿</div>
                            <span class="item-rarity epic">Épico</span>
                        </div>
                        <div class="item-name">Amuleto de Thor</div>
                        <div class="item-desc">Um martelo de prata. Dizem que protege contra tempestades e feitiçaria.</div>
                        <div class="item-stats">+10 Defesa Mágica</div>
                        <div class="item-footer">
                            <span class="item-price">800 Ouro</span>
                            <button class="buy-btn" data-id="mjolnir_pendant" data-cost="800">Comprar</button>
                        </div>
                    </div>
                    
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">📜</div>
                            <span class="item-rarity rare">Raro</span>
                        </div>
                        <div class="item-name">Mapa do Mar do Norte</div>
                        <div class="item-desc">Rotas seguras para invadir terras saxônicas.</div>
                        <div class="item-stats">+10 Agilidade</div>
                        <div class="item-footer">
                            <span class="item-price">400 Ouro</span>
                            <button class="buy-btn" data-id="sea_map" data-cost="400">Comprar</button>
                        </div>
                    </div>

                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">🐺</div>
                            <span class="item-rarity epic">Épico</span>
                        </div>
                        <div class="item-name">Manto de Lobo</div>
                        <div class="item-desc">Pele de um lobo gigante das montanhas. Aterroriza inimigos.</div>
                        <div class="item-stats">+15 HP / +5 Atk</div>
                        <div class="item-footer">
                            <span class="item-price">1000 Ouro</span>
                            <button class="buy-btn" data-id="wolf_cloak" data-cost="1000">Comprar</button>
                        </div>
                    </div>
                    
                    <div class="item-card">
                        <div class="item-header">
                            <div class="item-icon">💍</div>
                            <span class="item-rarity legendary">Lendário</span>
                        </div>
                        <div class="item-name">Anel de Draupnir</div>
                        <div class="item-desc">Réplica do anel de Odin. Multiplica riquezas (ou assim diz o mercador).</div>
                        <div class="item-stats">+20 Todos Stats</div>
                        <div class="item-footer">
                            <span class="item-price">5000 Ouro</span>
                            <button class="buy-btn" data-id="draupnir" data-cost="5000">Comprar</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div id="feedback" class="feedback-overlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buyButtons = document.querySelectorAll('.buy-btn');
            const goldDisplay = document.getElementById('playerGold');
            const feedbackBox = document.getElementById('feedback');
            
            const stats = {
                hp: document.getElementById('stat-hp'),
                mp: document.getElementById('stat-mp'),
                attack: document.getElementById('stat-attack'),
                defense: document.getElementById('stat-defense'),
                potions: document.getElementById('stat-potions')
            };

            const showFeedback = (msg, type) => {
                feedbackBox.textContent = msg;
                feedbackBox.className = `feedback-overlay show ${type === 'success' ? 'feedback-success' : 'feedback-error'}`;
                setTimeout(() => feedbackBox.classList.remove('show'), 3000);
            };

            buyButtons.forEach(btn => {
                btn.addEventListener('click', async () => {
                    const itemId = btn.dataset.id;
                    const cost = parseInt(btn.dataset.cost);
                    const currentGold = parseInt(goldDisplay.textContent);

                    // Validação Client-side rápida
                    if (currentGold < cost) {
                        showFeedback("Ouro insuficiente, guerreiro.", "error");
                        return;
                    }

                    const originalText = btn.textContent;
                    btn.textContent = "...";
                    btn.disabled = true;

                    try {
                        const response = await fetch("{{ route('character.shop.buy', $character->id) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ itemId: itemId })
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            // Sucesso
                            goldDisplay.textContent = data.newGold;
                            showFeedback(data.message || "Item adquirido.", "success");
                            
                            // Atualiza stats se vierem na resposta
                            if (data.newStats) {
                                if (data.newStats.hp) stats.hp.textContent = data.newStats.hp;
                                if (data.newStats.mp) stats.mp.textContent = data.newStats.mp;
                                if (data.newStats.attack) stats.attack.textContent = data.newStats.attack;
                                if (data.newStats.defense) stats.defense.textContent = data.newStats.defense;
                                if (data.newStats.potions) stats.potions.textContent = data.newStats.potions;
                            }
                        } else {
                            throw new Error(data.message || "Erro na transação.");
                        }

                    } catch (error) {
                        console.error(error);
                        showFeedback(error.message, "error");
                    } finally {
                        btn.textContent = originalText;
                        btn.disabled = false;
                    }
                });
            });
        });
    </script>
</body>
</html>