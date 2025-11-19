<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Profecia</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* --- PALETA VINLAND (Nórdica / Crua) --- */
            --bg-deep: #0b0c10;
            --blood-red: #8a1c1c;
            --cold-steel: #a8b2ba;
            --parchment: #dcd6c8;
            --wood-dark: #241b18;
            
            --text-main: #dcd6c8;
            --text-muted: #8899a6;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Crimson Text', serif;
            background-color: var(--bg-deep);
            /* Fundo consistente com as outras páginas */
            background: linear-gradient(to bottom, rgba(11, 12, 16, 0.8), rgba(11, 12, 16, 0.95)), url("{{ asset('img/background.gif') }}") no-repeat center center fixed;
            background-size: cover;
            color: var(--text-main);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* --- Fundo Atmosférico (Neve/Cinzas) --- */
        .fog-layer {
            position: absolute; inset: 0;
            background: radial-gradient(circle at 50% 50%, transparent 0%, #000000 90%);
            z-index: -2;
            pointer-events: none;
        }
        
        /* Partículas de Cinzas/Neve */
        .dust {
            position: absolute; inset: 0; z-index: -1;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iMiIgaGVpZ2h0PSIyIiBmaWxsPSIjZGNkNmM4IiBmaWxsLW9wYWNpdHk9IjAuMSIvPjwvc3ZnPg==');
            animation: snowfall 60s linear infinite;
            opacity: 0.4;
            pointer-events: none;
        }
        @keyframes snowfall { from { background-position: 0 0; } to { background-position: 100px 500px; } }

        /* --- Container da Narrativa --- */
        .cinematic-container {
            max-width: 800px;
            width: 90%;
            text-align: center;
            z-index: 10;
            padding: 60px 40px;
            position: relative;
            /* Moldura sutil */
            border-top: 1px solid rgba(168, 178, 186, 0.2);
            border-bottom: 1px solid rgba(168, 178, 186, 0.2);
            background: rgba(11, 12, 16, 0.6);
            backdrop-filter: blur(5px);
        }

        /* Avatar do Narrador (Estilo Retrato Antigo) */
        .oracle-avatar {
            width: 140px; height: 140px;
            border-radius: 50%;
            border: 4px double var(--cold-steel); /* Borda dupla de aço */
            box-shadow: 0 0 40px rgba(0,0,0,0.8);
            margin-bottom: 30px;
            opacity: 0;
            transform: scale(0.9);
            animation: avatarReveal 2.5s ease forwards;
            object-fit: cover;
            filter: sepia(20%) grayscale(60%) contrast(110%); /* Look desbotado */
        }

        .narrator-name {
            font-family: 'Cinzel', serif;
            color: var(--blood-red); /* Nome em vermelho sangue */
            font-size: 1.1rem;
            letter-spacing: 4px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeUp 1s 1s forwards;
            text-shadow: 0 2px 10px #000;
        }

        /* Texto da História */
        .story-text {
            font-family: 'Crimson Text', serif; /* Fonte de livro */
            font-size: clamp(1.3rem, 4vw, 1.6rem);
            line-height: 1.6;
            color: var(--parchment);
            font-style: italic;
            min-height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-shadow: 1px 1px 2px #000;
        }

        .story-segment {
            display: none; 
            opacity: 0;
            transform: translateY(15px);
            transition: opacity 1.2s ease, transform 1.2s ease;
        }
        
        .story-segment.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        
        .story-segment.exit {
            display: block;
            opacity: 0;
            transform: translateY(-15px);
            filter: blur(5px); /* Blur ao sair para efeito fantasmagórico */
        }

        .highlight { 
            color: var(--blood-red); 
            font-weight: 700; 
            text-shadow: 0 0 10px rgba(138, 28, 28, 0.3);
            font-family: 'Cinzel', serif; /* Destaque com fonte diferente */
            font-style: normal;
        }

        /* --- Controles --- */
        .controls {
            margin-top: 60px;
            opacity: 0;
            animation: fadeIn 1s 2s forwards;
        }

        .continue-btn {
            background: transparent;
            border: 1px solid var(--cold-steel);
            color: var(--cold-steel);
            padding: 16px 45px;
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .continue-btn:hover {
            border-color: var(--blood-red);
            color: #fff;
            background: rgba(138, 28, 28, 0.2);
            box-shadow: 0 0 25px rgba(138, 28, 28, 0.3);
            transform: translateY(-2px);
        }

        /* Efeito de "corte" ao clicar */
        .continue-btn::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: 0.5s;
        }
        .continue-btn:hover::after { left: 100%; }

        /* --- Animações --- */
        @keyframes avatarReveal { to { opacity: 1; transform: scale(1); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { to { opacity: 1; } }

    </style>
</head>
<body>

    <div class="fog-layer"></div>
    <div class="dust"></div>

    <main class="cinematic-container">
        <!-- Certifique-se de ter uma imagem adequada aqui. Se não tiver, use um placeholder. -->
        <img src="{{ asset('img/avatar-4.png') }}" class="oracle-avatar" alt="Oráculo">
        
        <div class="narrator-name">O Oráculo das Cinzas</div>

        <div class="story-text" id="storyContainer">
            <p class="story-segment active">
                O inverno durou milênios, <span class="highlight">{{ $character->name }}</span>... As lendas foram esquecidas sob a neve.
            </p>
            <p class="story-segment">
                Os Deuses Antigos silenciaram. O que resta são os homens, suas espadas e a fome insaciável por poder.
            </p>
            <p class="story-segment">
                Você não nasceu para ser um herói de canções. Você nasceu para <span class="highlight">sobreviver</span>. Mas o sangue em suas veias clama por mais.
            </p>
            <p class="story-segment">
                Vá até a <span class="highlight">Forja de Almas</span>. Molde seu espírito no aço frio antes que o mundo o quebre.
            </p>
        </div>

        <div class="controls">
            <button id="nextBtn" class="continue-btn">Avançar</button>
            <!-- Link para a próxima etapa (Soul Forge) -->
            <a href="{{ route('character.allocate', $character->id) }}" id="finalLink" class="continue-btn" style="display: none;">Entrar na Forja</a>
        </div>
    </main>

    <script>
        document.documentElement.classList.remove('no-js');

        document.addEventListener('DOMContentLoaded', () => {
            const segments = document.querySelectorAll('.story-segment');
            const nextBtn = document.getElementById('nextBtn');
            const finalLink = document.getElementById('finalLink');
            
            let currentIndex = 0;
            let isAnimating = false;

            nextBtn.addEventListener('click', () => {
                if (isAnimating) return;
                if (currentIndex >= segments.length - 1) return;

                isAnimating = true;
                
                // Fase 1: Saída do texto atual (Fade Out + Blur)
                const currentSeg = segments[currentIndex];
                currentSeg.classList.remove('active');
                currentSeg.classList.add('exit');

                setTimeout(() => {
                    currentSeg.classList.remove('exit');
                    currentSeg.style.display = 'none';
                    
                    // Fase 2: Entrada do próximo texto
                    currentIndex++;
                    const nextSeg = segments[currentIndex];
                    nextSeg.style.display = 'block';
                    
                    // Forçar reflow para animação funcionar
                    requestAnimationFrame(() => {
                        nextSeg.classList.add('active');
                        isAnimating = false;

                        // Checa se é o último slide para trocar o botão
                        if (currentIndex === segments.length - 1) {
                            nextBtn.style.display = 'none';
                            finalLink.style.display = 'inline-block';
                            finalLink.style.animation = 'fadeIn 0.8s forwards';
                        }
                    });
                }, 1000); // Sincronizado com a transição CSS (1.2s um pouco menos para fluidez)
            });
        });
    </script>
</body>
</html>