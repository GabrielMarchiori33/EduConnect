<?php 
session_start(); 
if (!isset($_SESSION['username']) || $_SESSION['is_admin'] != 1) { 
    header("Location: index.html"); 
    exit; 
} 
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
/* ---------------- FONT ---------------- */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}

/* ---------------- BODY ---------------- */
body{
  display:flex;
  min-height:100vh;
  background:#fdfdfd;
  color:#111;
  overflow-x:hidden;
}

/* ---------------- SIDEBAR ---------------- */
.sidebar{
  width:240px;
  background:rgb(199,216,235);
  display:flex;
  flex-direction:column;
  padding:20px 0;
  flex-shrink:0;
}
.sidebar .logo{text-align:center;margin-bottom:20px}
.sidebar .logo img{width:110px;max-width:80%}

.sidebar .menu{
  list-style:none;
  padding:0 20px;
  margin-top:10px;
  flex-grow:1;
}
.sidebar .menu li{margin-bottom:0}
.sidebar .menu li a{
  display:flex;
  align-items:center;
  gap:14px;
  padding:16px;
  font-size:18px;
  color:#000;
  border-radius:10px;
  text-decoration:none;
  transition:.3s;
}
.sidebar .menu li i{font-size:26px}
.sidebar .menu li a:hover{
  background:#7d96d0;
  color:#000;
}

/* bottom menu */
.sidebar .bottom-menu{
  padding:14px 20px;
  border-top:1px solid #2e4b8a;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.sidebar .bottom-menu .admin,
.sidebar .bottom-menu .logout{
  display:flex;
  align-items:center;
  gap:8px;
  font-size:16px;
}
.sidebar .bottom-menu i{font-size:24px}
.sidebar .bottom-menu a{text-decoration:none}

/* ---------------- MAIN ---------------- */
.main{
  flex:1;
  padding:36px;
  min-width:0;
  position:relative;
  overflow:hidden;
}
.main h1{
  text-align:center;
  font-size:clamp(26px,3.5vw,40px);
  margin-bottom:12px;
  color:#122;
}

/* botao */
.add-btn{
  background:#2e4b8a;
  color:#fff;
  padding:10px 18px;
  border:none;
  border-radius:8px;
  font-weight:600;
  display:flex;
  align-items:center;
  gap:8px;
  margin:0 auto 20px auto;
  cursor:pointer;
  transition:.3s;
}
.add-btn:hover{
  background:#476ab8;
  transform:translateY(-2px);
}

/* ---------------- CARROSSEL ---------------- */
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
  transition: transform 0.45s cubic-bezier(.22, .9, .32, 1);
  will-change: transform;
}
.polaroid{
  background:#ebf2fa;
  border-radius:6px;
  flex:0 0 300px;
  height:330px;
  box-shadow:0 8px 18px rgba(0,0,0,.18);
  display:flex;
  flex-direction:column;
  align-items:center;
  padding:12px;
  position:relative;
  user-select:none;
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}
.polaroid img{
  width:100%;
  aspect-ratio:4/3;
  object-fit:cover;
  border-radius:4px;
}
.caption{
  font-size:14px;
  color:#333;
  margin-top:12px;
  text-align:center;
}
.date{
  position:absolute;
  bottom:8px;
  right:12px;
  font-size:12px;
  color:#444;
  font-style:italic;
}

/* delete */
.delete-btn{
  position:absolute;
  top:10px;
  right:10px;
  width:36px;
  height:36px;
  border-radius:50%;
  border:none;
  background:red;
  color:#fff;
  font-size:20px;
  cursor:pointer;
  display:flex;
  justify-content:center;
  align-items:center;
}

/* arrows */
.carousel-btn{
  position:absolute;
  bottom:-80px;
  width:52px;
  height:52px;
  border-radius:50%;
  border:none;
  background:rgba(0,0,0,.85);
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:22px;
  cursor:pointer;
  box-shadow:0 8px 24px rgba(0,0,0,.25);
  transition:.3s;
}
.carousel-btn.prev{left:0}
.carousel-btn.next{right:0}
.carousel-btn:hover{transform:scale(1.1)}

/* ---------------- MODAL ---------------- */
.modal-overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.6);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:9999;
}
.modal{
  background:#fff;
  padding:28px;
  border-radius:12px;
  width:90%;
  max-width:420px;
}
.modal h2{text-align:center;margin-bottom:16px}
.modal form{display:flex;flex-direction:column;gap:12px}
.modal-buttons{
  display:flex;
  justify-content:flex-end;
  gap:12px;
}
.save-btn{
  background:#7d96d0;
  color:#fff;
  padding:10px 18px;
  border:none;
  border-radius:8px;
}
.cancel-btn{
  background:#ccc;
  padding:10px 18px;
  border-radius:8px;
  border:none;
  cursor:pointer;
}

/* ---- Foco no card selecionado (importado de comn.php) ---- */

.polaroid {
  opacity: 0.5;
  z-index: 1;
}

.polaroid:hover { 
  transform: translateY(-6px) scale(1.01); 
  box-shadow: 0 10px 22px rgba(0,0,0,0.20); 
}

.polaroid.active { 
  transform: scale(1.08); 
  opacity: 1; 
  box-shadow: 0 12px 28px rgba(0,0,0,0.35); 
  z-index: 3; 
}

.polaroid.neighbor { 
  transform: scale(0.97); 
  opacity: 0.8; 
  box-shadow: 0 8px 18px rgba(0,0,0,0.25); 
  z-index: 2; 
}

.polaroid:not(.active):not(.neighbor) { 
  transform: scale(0.87); 
  opacity: 0.5; 
  z-index: 1; 
}

/* Responsive adjustments */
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
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="logo"><img src="img/logo.png"></div>
  <ul class="menu">
      <li><a href="inicioadm.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feedadm.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faqadm.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
      <li><a href="welcomeadm.php"><i class="bx bx-edit"></i> Controle</a></li>
  </ul>
  <div class="bottom-menu">
    <div class="admin"><i class="bx bx-user"></i> Admin</div>
    <div class="logout"><a href="index.html"><i class="bx bx-log-out"></i></a></div>
  </div>
</div>

<!-- MAIN -->
<div class="main">
  <h1>Comunicados</h1>

  <button class="add-btn"><i class="bx bx-plus"></i> Novo Comunicado</button>

  <div class="carousel">
    <button class="carousel-btn prev" aria-label="Anterior"><i class="bx bx-chevron-left"></i></button>
    <div class="carousel-inner"><div class="carousel-track"></div></div>
    <button class="carousel-btn next" aria-label="Próximo"><i class="bx bx-chevron-right"></i></button>
  </div>
</div>

<!-- MODAL -->
<div id="modal-comunicado" class="modal-overlay" role="dialog" aria-modal="true" aria-hidden="true">
  <div class="modal">
    <h2>Novo Comunicado</h2>
    <form id="form-comunicado" enctype="multipart/form-data">

      <label>Título:</label>
      <input type="text" id="titulo" name="titulo" required>

      <label>Data:</label>
      <input type="date" id="data" name="data" required>

      <label>Imagem:</label>
      <input type="file" id="imagem" name="imagem" accept="image/*" required>

      <div class="modal-buttons">
        <button type="submit" class="save-btn">Salvar</button>
        <button type="button" class="cancel-btn">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
/* ========== MODAL ========== */
const modal = document.getElementById("modal-comunicado");
const addBtn = document.querySelector(".add-btn");
const cancelBtn = document.querySelector(".cancel-btn");

addBtn.addEventListener("click", () => {
  modal.style.display = "flex";
  modal.setAttribute("aria-hidden", "false");
});

cancelBtn.addEventListener("click", () => {
  modal.style.display = "none";
  modal.setAttribute("aria-hidden", "true");
});

/* Fecha o modal ao clicar fora */
modal.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
    modal.setAttribute("aria-hidden", "true");
  }
});

/* ========== FORM SUBMIT ==========
   (envia para backend/add_comunicado.php) */
const formComunicado = document.getElementById("form-comunicado");
formComunicado.addEventListener("submit", async (e) => {
  e.preventDefault();
  const formData = new FormData(formComunicado);

  try {
    const req = await fetch("backend/add_comunicado.php", {
      method: "POST",
      body: formData
    });

    const json = await req.json();
    alert(json.message || "Operação concluída.");

    if (json.status === "success") {
      modal.style.display = "none";
      modal.setAttribute("aria-hidden", "true");
      carregarComunicados();
      formComunicado.reset();
    }
  } catch (err) {
    console.error(err);
    alert("Erro ao enviar comunicado.");
  }
});

/* ========== CARROSSEL ==========
   Funções de carregar, navegar e aplicar foco (active/neighbor) */
const track = document.querySelector(".carousel-track");
let cards = [];
let activeIndex = 0;

function atualizarCarrossel() {
  if (!cards || cards.length === 0) {
    track.style.transform = "translateX(0)";
    return;
  }

  cards.forEach((card, i) => {
    card.classList.remove("active", "neighbor");
    if (i === activeIndex) card.classList.add("active");
    else if (i === activeIndex - 1 || i === activeIndex + 1) card.classList.add("neighbor");
  });

  const cardWidth = cards[0]?.offsetWidth + 30 || 0;
  const offset = -(cardWidth * activeIndex - (track.parentElement.offsetWidth - cardWidth) / 2);
  track.style.transform = `translateX(${offset}px)`;
}

/* Navegação por setas */
document.querySelector(".carousel-btn.prev").addEventListener("click", () => {
  if (activeIndex > 0) { activeIndex--; atualizarCarrossel(); }
});
document.querySelector(".carousel-btn.next").addEventListener("click", () => {
  if (activeIndex < cards.length - 1) { activeIndex++; atualizarCarrossel(); }
});

/* Carregar comunicados do backend/get_comunicados.php */
async function carregarComunicados() {
  try {
    const req = await fetch("backend/get_comunicados.php");
    const lista = await req.json();
    track.innerHTML = "";

    lista.forEach((c, idx) => {
      const card = document.createElement("div");
      card.classList.add("polaroid");
      card.dataset.id = c.id;

      card.innerHTML = `
        <img src="${c.imagem}" alt="${(c.titulo || '').replace(/"/g, '&quot;')}">
        <p class="caption">${c.titulo}</p>
        <p class="date">${c.data}</p>
        <button class="delete-btn" aria-label="Excluir comunicado"><i class='bx bx-trash'></i></button>
      `;

      /* Clique no card foca ele (útil) */
      card.addEventListener("click", (e) => {
        // Se clicou no botão de excluir, não alterar foco
        if (e.target.closest(".delete-btn")) return;
        const newIndex = Array.from(track.children).indexOf(card);
        if (newIndex >= 0) {
          activeIndex = newIndex;
          atualizarCarrossel();
        }
      });

      track.appendChild(card);

      /* Botão excluir dentro do card */
      const deleteBtn = card.querySelector(".delete-btn");
      deleteBtn.addEventListener("click", async (evt) => {
        evt.stopPropagation();
        if (!confirm("Excluir comunicado?")) return;

        try {
          const res = await fetch("backend/delete_comunicado.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: c.id })
          });

          const json = await res.json();
          alert(json.message || "Resposta do servidor recebida.");

          if (json.status === "success") {
            carregarComunicados();
          }
        } catch (err) {
          console.error(err);
          alert("Erro ao excluir comunicado.");
        }
      });
    });

    cards = Array.from(track.children);
    // assegura que activeIndex esteja dentro do range após recarregar
    if (activeIndex >= cards.length) activeIndex = Math.max(0, cards.length - 1);
    atualizarCarrossel();
  } catch (err) {
    console.error(err);
    track.innerHTML = "<p style='padding:20px;color:#900;'>Erro ao carregar comunicados.</p>";
  }
}

/* Carrega ao abrir a página */
document.addEventListener("DOMContentLoaded", carregarComunicados);

/* Recalcula posição ao redimensionar a janela */
window.addEventListener("resize", () => {
  // pequeno debounce
  clearTimeout(window.__carrosselResizeTimer);
  window.__carrosselResizeTimer = setTimeout(() => {
    atualizarCarrossel();
  }, 120);
});
</script>

</body>
</html>
