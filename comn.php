<?php
session_start();
$nome_usuario = isset($_SESSION['username']) ? $_SESSION['username'] : 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Comunicados</title>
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

    /* ---------------- SIDEBAR ---------------- */
    .sidebar {
      width: 240px;
      background: rgb(199, 216, 235);
      display: flex;
      flex-direction: column;
      padding: 20px 0;
      flex-shrink: 0;
      position: relative;
      z-index: 10;
    }

    .sidebar .logo { text-align: center; margin-bottom: 20px; }
    .sidebar .logo img { width: 110px; max-width: 80%; }

    .sidebar .menu { list-style: none; padding: 0 20px; margin-top: 10px; flex-grow: 1; }
    .sidebar .menu li { margin-bottom: 0px; }
    .sidebar .menu li a {
      display:flex; align-items:center; gap:14px; padding:16px; font-size:18px;
      transition:0.3s; color:#000; border-radius:10px; text-decoration:none;
    }
    .sidebar .menu li i { font-size:26px; }
    .sidebar .menu li a:hover { background-color:#7d96d0; color:#000000; }

    /* ---- CORRIGIDO ---- */
    .sidebar .bottom-menu {
  padding: 14px 20px;
  border-top: 1px solid #2e4b8a;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: #000;
}

.sidebar .bottom-menu .admin,
.sidebar .bottom-menu .logout {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 16px;
  cursor: pointer;
}

.sidebar .bottom-menu i {
  font-size: 24px;
}
    /* ---- FIM DA CORREÇÃO ---- */

    /* ---------------- MAIN ---------------- */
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

    /* ---------- CARROSSEL ---------- */
    .carousel {
      position: relative;
      width: 100%;
      max-width: 980px;
      margin: 100px auto 60px;
      overflow: visible;
      padding: 0 40px;
      z-index: 1;
    }

    .carousel-inner {
      overflow: visible;
      width: 100%;
      border-radius: 8px;
    }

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

/* 🔧 Ajuste do tamanho padrão da imagem */
.polaroid img {
  width: 100%;
  aspect-ratio: 4 / 3; /* Mantém proporção 4:3 padrão */
  object-fit: cover; /* Corta o excesso e mantém preenchimento */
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

    @media (max-width: 1024px) {
      .polaroid { flex: 0 0 280px; height: 330px; }
      .polaroid img { height: 230px; }
    }

    @media (max-width: 768px) {
      .polaroid { flex: 0 0 200px; height: 260px; }
      .polaroid img { height: 170px; }
    }

    @media (max-width: 480px) {
      .polaroid { flex: 0 0 150px; height: 200px; }
      .polaroid img { height: 130px; }
    }

    .sidebar .bottom-menu a {
  text-decoration: none;
}

  </style>
</head>
<body>

<div class="sidebar">
  <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
  <ul class="menu">
    <li><a href="inicio.php"><i class="bx bx-home"></i> Início</a></li>
    <li><a href="feed.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
    <li><a href="comn.php" aria-current="page"><i class="bx bx-bell"></i> Comunicados</a></li>
    <li><a href="faq.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
  </ul>
  <div class="bottom-menu">
    <div class="admin"><i class="bx bx-user"></i> <?php echo htmlspecialchars($nome_usuario); ?></div>
    <div class="logout"><a href="index.html" aria-label="Sair"><i class="bx bx-log-out"></i></a></div>
  </div>
</div>

<div class="main">
  <h1>Comunicados</h1>
  <p id="comn-text" class="subtitle"></p>

  <div class="carousel" aria-label="Carrossel de comunicados">
    <button class="carousel-btn prev" aria-label="Anterior"><i class="bx bx-chevron-left"></i></button>
    <div class="carousel-inner">
      <div class="carousel-track">
      </div>
    </div>
    <button class="carousel-btn next" aria-label="Próximo"><i class="bx bx-chevron-right"></i></button>
  </div>
</div>

<script>
// ====== Carregar comunicados do backend ======
const track = document.querySelector('.carousel-track');
const prevBtn = document.querySelector('.carousel-btn.prev');
const nextBtn = document.querySelector('.carousel-btn.next');

let activeIndex = 0;
let cards = [];

// Função para atualizar classes do carrossel
function atualizarCarrossel() {
  cards.forEach((card, i) => {
    card.classList.remove('active', 'neighbor');
    if (i === activeIndex) card.classList.add('active');
    else if (i === activeIndex-1 || i === activeIndex+1) card.classList.add('neighbor');
  });

  const cardWidth = cards[0]?.offsetWidth + 30 || 0;
  const offset = -(cardWidth * activeIndex - (track.parentElement.offsetWidth - cardWidth) / 2);
  track.style.transform = `translateX(${offset}px)`;
}

// Navegação
prevBtn.addEventListener('click', () => {
  if (activeIndex > 0) { activeIndex--; atualizarCarrossel(); }
});
nextBtn.addEventListener('click', () => {
  if (activeIndex < cards.length - 1) { activeIndex++; atualizarCarrossel(); }
});

// Carregar comunicados do backend
async function carregarComunicados() {
  const res = await fetch('backend/get_comunicados.php');
  const comunicados = await res.json();
  track.innerHTML = '';

  comunicados.forEach(c => {
    const card = document.createElement('div');
    card.classList.add('polaroid');
    card.innerHTML = `
      <img src="${c.imagem}" alt="${c.titulo}">
      <p class="caption">${c.titulo}</p>
      <p class="date">${c.data}</p>
    `;
    track.appendChild(card);
  });

  cards = Array.from(track.querySelectorAll('.polaroid'));
  activeIndex = 0;
  atualizarCarrossel();
}

// Carrega os comunicados ao abrir a página
document.addEventListener('DOMContentLoaded', carregarComunicados);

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