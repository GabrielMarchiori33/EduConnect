<?php
session_start();
$nome_usuario = isset($_SESSION['username']) ? $_SESSION['username'] : 'Usuário';

// Caminho do arquivo JSON (ajuste se estiver em outro diretório)
$jsonPath = __DIR__ . '/backend/comunicados.json';

// Lê o JSON
$comunicados = [];
if (file_exists($jsonPath)) {
    $jsonData = file_get_contents($jsonPath);
    $comunicados = json_decode($jsonData, true);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Comunicados Públicos</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="icon" type="img/png" href="img/favicon.png">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      display: flex;
      min-height: 100vh;
      background: #fdfdfd;
      color: #111;
      overflow-x: hidden;
    }

    /* SIDEBAR */
    .sidebar{
  width:240px;height:100vh;background:rgb(199,216,235);
  display:flex;flex-direction:column;padding:20px 0;color:#000;
  position:fixed;top:0;left:0;overflow-y:auto;z-index:1000;
}
.sidebar .logo{text-align:center;margin-bottom:20px;}
.sidebar .logo img{width:110px;max-width:80%;}
.sidebar .menu{list-style:none;padding:0 20px;flex-grow:1;}
.sidebar .menu li a{
  display:flex;align-items:center;gap:14px;padding:16px;
  font-size:18px;color:#000;border-radius:10px;text-decoration:none;transition:.3s;
}
.sidebar .menu li i{font-size:26px;}
.sidebar .menu li a:hover{background-color:#7d96d0;}

/* Rodapé simplificado (sem usuário) */
.sidebar .bottom-menu {
  padding: 14px 20px;
  border-top: 1px solid #2e4b8a;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #000;
}
.sidebar .bottom-menu a {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 16px;
  text-decoration: none;
  color: #000;
}
.sidebar .bottom-menu a:hover {
  color: #002b88;
}

    /* MAIN */
    .main {
      flex: 1;
      padding: 36px;
      min-width: 0;
      position: relative;
      z-index: 1;
      overflow: hidden;
    }

    .main h1 {
      text-align: center;
      font-size: clamp(26px, 3.5vw, 40px);
      margin-bottom: 8px;
      color: #122;
    }

    .subtitle {
      text-align: center;
      font-size: clamp(13px, 1.6vw, 16px);
      margin-bottom: 22px;
      color: #444;
    }

    /* CARROSSEL */
    .carousel {
      position: relative;
      width: 100%;
      max-width: 980px;
      margin: 100px auto 60px;
      overflow: visible;
      padding: 0 40px;
      z-index: 1;
    }

    .carousel-inner { overflow: visible; width: 100%; border-radius: 8px; }
    .carousel-track {
      display: flex;
      gap: 30px;
      transition: transform 0.45s cubic-bezier(.22,.9,.32,1);
      will-change: transform;
    }

    .polaroid {
      background: #ebf2fa;
      border-radius: 6px;
      flex: 0 0 300px;
      height: 330px;
      box-shadow: 0 8px 18px rgba(0,0,0,0.18);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 12px;
      transition: transform 0.35s ease, box-shadow 0.35s ease;
      position: relative;
      overflow: hidden;
      cursor: pointer;
      user-select: none;
      opacity: 0.5;
      z-index: 1;
    }

    .polaroid img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      border-radius: 4px;
      margin-bottom: 20px;
      flex-shrink: 0;
    }

    .caption { font-size: 14px; color: #333; text-align: center; margin-bottom: 25px; }
    .date { position: absolute; bottom: 8px; right: 12px; font-size: 12px; color: #444; font-style: italic; }

    .polaroid:hover { transform: translateY(-6px) scale(1.01); box-shadow: 0 10px 22px rgba(0,0,0,0.20); }
    .polaroid.active { transform: scale(1.08); opacity: 1; box-shadow: 0 12px 28px rgba(0,0,0,0.35); z-index: 3; }
    .polaroid.neighbor { transform: scale(0.97); opacity: 0.8; box-shadow: 0 8px 18px rgba(0,0,0,0.25); z-index: 2; }
    .polaroid:not(.active):not(.neighbor) { transform: scale(0.87); opacity: 0.5; z-index: 1; }

    .carousel-btn {
      position: absolute;
      bottom: -80px;
      background: rgba(0,0,0,0.85);
      color: #fff;
      border: none;
      font-size: 22px;
      cursor: pointer;
      border-radius: 50%;
      width: 52px;
      height: 52px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
      box-shadow: 0 8px 24px rgba(0,0,0,0.25);
      transition: transform 0.3s;
    }

    .carousel-btn.prev { left: 0; }
    .carousel-btn.next { right: 0; }
    .carousel-btn:hover { transform: scale(1.1); }

  </style>
</head>
<body>

<div class="sidebar">
  <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
  <ul class="menu">
    <li><a href="welcome.php"><i class="bx bx-home"></i> Início</a></li>
    <li><a href="public_feeds.php" class="active"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
    <li><a href="public_comns.php"><i class="bx bx-bell"></i> Comunicados</a></li>
  </ul>
  <div class="bottom-menu">
    <a href="index.html"><i class="bx bx-log-in"></i> Entrar</a>
  </div>
</div>
<div class="main">
  <h1>Comunicados</h1>
  <p id="comn-text" class="subtitle"></p>

  <div class="carousel" aria-label="Carrossel de comunicados">
    <button class="carousel-btn prev" aria-label="Anterior"><i class="bx bx-chevron-left"></i></button>
    <div class="carousel-inner">
      <div class="carousel-track">
        <?php if (!empty($comunicados)): ?>
          <?php foreach (array_reverse($comunicados) as $c): ?>
            <div class="polaroid">
              <img src="<?= htmlspecialchars($c['imagem']) ?>" alt="<?= htmlspecialchars($c['titulo']) ?>">
              <p class="caption"><?= htmlspecialchars($c['titulo']) ?></p>
              <p class="date"><?= htmlspecialchars($c['data']) ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="text-align:center; width:100%;">Nenhum comunicado disponível.</p>
        <?php endif; ?>
      </div>
    </div>
    <button class="carousel-btn next" aria-label="Próximo"><i class="bx bx-chevron-right"></i></button>
  </div>
</div>

<script>
const track = document.querySelector('.carousel-track');
const prevBtn = document.querySelector('.carousel-btn.prev');
const nextBtn = document.querySelector('.carousel-btn.next');
let activeIndex = 0;
let cards = Array.from(track.querySelectorAll('.polaroid'));

function atualizarCarrossel() {
  if (cards.length === 0) return;
  cards.forEach((card, i) => {
    card.classList.remove('active', 'neighbor');
    if (i === activeIndex) card.classList.add('active');
    else if (i === activeIndex-1 || i === activeIndex+1) card.classList.add('neighbor');
  });
  const cardWidth = cards[0]?.offsetWidth + 30 || 0;
  const offset = -(cardWidth * activeIndex - (track.parentElement.offsetWidth - cardWidth) / 2);
  track.style.transform = `translateX(${offset}px)`;
}

prevBtn.addEventListener('click', () => {
  if (activeIndex > 0) { activeIndex--; atualizarCarrossel(); }
});
nextBtn.addEventListener('click', () => {
  if (activeIndex < cards.length - 1) { activeIndex++; atualizarCarrossel(); }
});

document.addEventListener('DOMContentLoaded', atualizarCarrossel);

// Efeito de digitação
const text = "Acompanhe os comunicados e avisos importantes.";
const element = document.getElementById("comn-text");
let index = 0;
function typeWriter() {
    if (index < text.length) {
        element.innerHTML += text.charAt(index);
        index++;
        setTimeout(typeWriter, 60);
    }
}
typeWriter();
</script>

</body>
</html>
