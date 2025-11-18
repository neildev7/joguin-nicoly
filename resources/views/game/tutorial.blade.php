<!DOCTYPE html>
<html lang="pt-BR" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Kingdom | A Profecia</title>
    
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #000000;
            --gold-primary: #cfb568;
            --gold-dim: #8a7331;
            --text-ghost: #aab;
            --text-main: #e0e0e0;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        .no-js body { visibility: hidden; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* --- Fundo Atmosférico (Névoa) --- */
        .fog-layer {
            position: absolute; inset: 0;
            background: url("{{ asset('img/fog-texture.png') }}") repeat-x; /* Se não tiver imagem, o gradiente abaixo resolve */
            background: radial-gradient(circle at 50% 50%, #1a1c29 0%, #000000 80%);
            z-index: -2;
            opacity: 0.8;
        }
        
        /* Partículas sutis (Opcional - CSS puro) */
        .dust {
            position: absolute; inset: 0; z-index: -1;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSI0IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiLz4KPC9zdmc+');
            animation: drift 100s linear infinite;
        }
        @keyframes drift { from { background-position: 0 0; } to { background-position: 1000px 500px; } }

        /* --- Container da Narrativa --- */
        .cinematic-container {
            max-width: 800px;
            width: 90%;
            text-align: center;
            z-index: 10;
            padding: 40px;
            position: relative;
        }

        /* Avatar do Narrador (Espectral) */
        .oracle-avatar {
            width: 120px; height: 120px;
            border-radius: 50%;
            border: 2px solid var(--gold-dim);
            box-shadow: 0 0 30px rgba(207, 181, 104, 0.15);
            margin-bottom: 40px;
            opacity: 0;
            transform: scale(0.8);
            animation: avatarReveal 2s ease forwards;
            object-fit: cover;
            filter: sepia(50%) contrast(120%);
        }

        .narrator-name {
            font-family: 'Cinzel', serif;
            color: var(--gold-dim);
            font-size: 0.9rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 30px;
            opacity: 0;
            animation: fadeUp 1s 1s forwards;
        }

        /* Texto da História */
        .story-text {
            font-family: 'Cinzel', serif;
            font-size: clamp(1.2rem, 4vw, 1.8rem);
            line-height: 1.6;
            color: var(--text-main);
            min-height: 150px; /* Evita pulo de layout */
            display: flex;
            align-items: center;
            justify-content: center;
            text-shadow: 0 2px 10px rgba(0,0,0,0.8);
        }

        .story-segment {
            display: none; /* Escondido por padrão */
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 1s ease, transform 1s ease;
        }
        
        .story-segment.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        
        .story-segment.exit {
            display: block;
            opacity: 0;
            transform: translateY(-20px);
        }

        .highlight { color: var(--gold-primary); font-weight: 700; text-shadow: 0 0 15px rgba(207, 181, 104, 0.4); }

        /* --- Controles --- */
        .controls {
            margin-top: 50px;
            opacity: 0;
            animation: fadeIn 1s 2s forwards;
        }

        .continue-btn {
            background: transparent;
            border: 1px solid var(--gold-dim);
            color: var(--gold-dim);
            padding: 15px 40px;
            font-family: 'Lato', sans-serif;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .continue-btn:hover {
            border-color: var(--gold-primary);
            color: var(--gold-primary);
            box-shadow: 0 0 20px rgba(207, 181, 104, 0.2);
        }

        .continue-btn::after {
            content: ''; position: absolute; top: 50%; left: 50%; width: 0; height: 0;
            background: rgba(255,255,255,0.05); border-radius: 50%;
            transform: translate(-50%, -50%); transition: width 0.4s, height 0.4s;
        }
        .continue-btn:active::after { width: 200px; height: 200px; }

        /* --- Animações --- */
        @keyframes avatarReveal { to { opacity: 1; transform: scale(1); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { to { opacity: 1; } }

    </style>
</head>
<body>

    <div class="fog-layer"></div>
    <div class="dust"></div>

    <main class="cinematic-container">
        <img src="{{ asset('img/avatar-4.png') }}" class="oracle-avatar" alt="Oráculo">
        
        <div class="narrator-name">O Oráculo das Cinzas</div>

        <div class="story-text" id="storyContainer">
            <p class="story-segment active">
                O silêncio durou milênios, <span class="highlight">{{ $character->name }}</span>... Mas seu despertar abalou as fundações do mundo.
            </p>
            <p class="story-segment">
                O Reino Dourado caiu. O que resta são ruínas e espectros alimentados por uma corrupção antiga.
            </p>
            <p class="story-segment">
                Você não é apenas carne e osso. Você é um <span class="highlight">Vaso de Poder</span>. Mas sem treino, seu espírito quebrará.
            </p>
            <p class="story-segment">
                Caminhe até a <span class="highlight">Forja de Almas</span>. Lá, você definirá se será nossa salvação... ou nossa ruína.
            </p>
        </div>

        <div class="controls">
            <button id="nextBtn" class="continue-btn">Continuar</button>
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
                
                // Fade out atual
                const currentSeg = segments[currentIndex];
                currentSeg.classList.remove('active');
                currentSeg.classList.add('exit');

                setTimeout(() => {
                    currentSeg.classList.remove('exit');
                    currentSeg.style.display = 'none';
                    
                    // Fade in próximo
                    currentIndex++;
                    const nextSeg = segments[currentIndex];
                    nextSeg.style.display = 'block';
                    
                    // Pequeno delay para o browser renderizar o display:block antes da opacidade
                    requestAnimationFrame(() => {
                        nextSeg.classList.add('active');
                        isAnimating = false;

                        // Checa se é o último slide
                        if (currentIndex === segments.length - 1) {
                            nextBtn.style.display = 'none';
                            finalLink.style.display = 'inline-block';
                            finalLink.style.animation = 'fadeIn 0.5s forwards';
                        }
                    });
                }, 600); // Tempo da transição CSS
            });
        });
    </script>
</body>
</html>