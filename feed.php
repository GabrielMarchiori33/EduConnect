<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit;
}
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
require 'conexao.php';

// Paginação
$por_pagina = 9;
$pagina_atual = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_atual - 1) * $por_pagina;

$total_sql = "SELECT COUNT(*) AS total FROM feedbacks WHERE status='aprovado'";
$total_res = $conn->query($total_sql);
$total_feedbacks = $total_res->fetch_assoc()['total'];
$total_paginas = ceil($total_feedbacks / $por_pagina);

$feedbacks = [];
$sql = "SELECT * FROM feedbacks WHERE status='aprovado' ORDER BY data_envio DESC LIMIT ?, ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $offset, $por_pagina);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $feedbacks[] = $row;
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Feed de Feedbacks</title>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

/* Reset */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{display:flex;min-height:100vh;background:#fdfdfd;}

/* Sidebar */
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

/* Main */
.main{
  flex:1;padding:40px;text-align:center;margin-left:240px;width:calc(100% - 240px);
}
.main h1{font-size:36px;margin-bottom:10px;}
.subtitle{font-size:18px;margin-bottom:30px;color:#333;}
.btn-enviar{
  padding:12px 28px;background:linear-gradient(135deg,#0047ff,#0033aa);
  color:#fff;border:none;border-radius:10px;cursor:pointer;font-weight:600;transition:.3s;
}
.btn-enviar:hover{background:linear-gradient(135deg,#0039cc,#002b88);transform:translateY(-2px);}

/* Correção final do grid de cards */
.cards {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 colunas em telas grandes */
  gap: 18px;                /* espaçamento uniforme */
  grid-auto-rows: 1fr;      /* força todas as linhas a terem altura igual */
  align-items: stretch;     /* faz os itens preencherem a altura da célula */
  max-width: 1200px;
  margin: 40px auto 0;
  padding: 0 12px;
}

/* Responsivo: 3 colunas em larguras médias, 2 e 1 em telas menores */
@media (max-width: 1100px) {
  .cards { grid-template-columns: repeat(3, 1fr); max-width: 960px; }
}
@media (max-width: 800px) {
  .cards { grid-template-columns: repeat(2, 1fr); max-width: 720px; }
}
@media (max-width: 480px) {
  .cards { grid-template-columns: 1fr; max-width: 420px; }
}

/* Card — preencher a célula do grid e centralizar conteúdo */
.cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* sempre 3 colunas */
  gap: 16px; /* espaçamento menor e uniforme */
  justify-items: center;
  align-items: start;
  max-width: 950px; /* largura ideal pro centro */
  margin: 40px auto 0;
  padding: 0 10px;
}

/* Cards ajustados pro 3x3 */
.card {
  background: linear-gradient(145deg, #f0f5ff, #ffffff);
  padding: 20px 16px;
  border-radius: 14px;
  width: 100%;
  max-width: 280px; /* reduzido pra caber 3 bem certinhos */
  text-align: center;
  transition: all 0.25s ease;
  box-shadow: 0 4px 10px rgba(0, 51, 153, 0.1);
  border: 1px solid #d4e0ff;
  height: 140px; /* altura fixa e uniforme pra alinhar tudo */
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 18px rgba(0, 51, 153, 0.2);
  border-color: #a9c2ff;
}

.card h3 {
  font-size: 15px;
  margin-bottom: 6px;
  color: #1a2e66;
  font-weight: 600;
}

.card p {
  font-size: 13px;
  color: #333;
}

.stars-card {
  font-size: 18px;
  color: #4a7bff;
  margin-bottom: 6px;
}

/* Responsivo - 2 colunas em telas médias, 1 em pequenas */
@media (max-width: 900px) {
  .cards { grid-template-columns: repeat(2, 1fr); max-width: 620px; }
}

@media (max-width: 600px) {
  .cards { grid-template-columns: 1fr; max-width: 360px; }
}

/* Paginação */
.pagination{
  display:flex;justify-content:center;align-items:center;margin-top:25px;gap:6px;flex-wrap:wrap;
}
.pagination a,.pagination span{
  background:#e8edf5;padding:7px 12px;border-radius:6px;text-decoration:none;color:#333;font-weight:500;transition:.2s;
}
.pagination a:hover{background:#7d96d0;color:#fff;}
.pagination .active{background:#0047ff;color:#fff;}

/* Modal */
.modal-overlay{
  position:fixed;inset:0;background:rgba(0,0,0,.55);
  display:none;justify-content:center;align-items:center;z-index:3000;padding:20px;
}
.modal-box{
  width:100%;max-width:500px;background:#fff;border-radius:14px;
  box-shadow:0 14px 40px rgba(0,0,0,.28);padding:22px;
}
.modal-box h2{text-align:center;margin-bottom:10px;}
.modal-form{display:grid;gap:10px;margin-top:8px;}
.modal-form input[type="text"],
.modal-form textarea{
  width:100%;padding:10px 12px;border-radius:8px;
  border:1px solid #d0d7e2;font-size:14px;outline:none;
}
.modal-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:6px;}
.btn-save{
  background:#7d96d0;color:#fff;border:none;padding:10px 14px;border-radius:8px;font-weight:700;cursor:pointer;
}
.btn-cancel{
  background:#e5e7eb;color:#222;border:none;padding:10px 14px;border-radius:8px;cursor:pointer;
}

/* Estrelas estilo original */
.star-rating{
  display:flex;flex-direction:row-reverse;justify-content:center;
  font-size:45px;gap:8px;margin:10px 0;
}
.star-rating input{display:none;}
.star-rating label{cursor:pointer;color:#ccc;transition:.2s;}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label{color:gold;}

@media(max-width:768px){
  .sidebar{width:100%;height:auto;position:relative;}
  .main{margin-left:0;padding:20px;}
  .cards{grid-template-columns:1fr;}
}


/* ===== Mensagem com expansão suave (card acompanha o crescimento) ===== */
.mensagem-texto {
  max-height: calc(1.2em * 3); /* altura inicial ~3 linhas */
  overflow: hidden;
  position: relative;
  transition: max-height 0.35s ease, opacity 0.25s ease;
  opacity: 1;
  display: block;
  text-align: left;          /* alinha à esquerda */
  white-space: pre-wrap;     /* preserva quebras de linha como poema */
  word-wrap: break-word;     /* evita texto muito longo quebrar layout */
}


/* Fade no final do texto quando colapsado */
.mensagem-texto.collapsed::after {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 3em; /* área do fade (ajuste se necessário) */
  pointer-events: none;
  background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1));
  /* se o fundo do card não for branco, mude a última cor para a cor do card */
}

/* Estado expandido (card cresce porque elemento interno aumenta) */
.mensagem-texto.expanded {
  max-height: 1000px; /* valor grande o suficiente para conter o texto */
}

/* Botão estiloso */
.leia-mais-btn {
  margin-top: 8px;
  font-size: 13px;
  color: #0047ff;
  cursor: pointer;
  font-weight: 600;
  display: none; /* mostrado só quando necessário */
  text-decoration: none;
  background: transparent;
  border: none;
  padding: 0;
}
.leia-mais-btn:hover {
  color: #002db3;
}

/* Garante que o card acompanhe (minimamente altera seu CSS existente) */
.card {
  /* manter a maioria das propriedades que você já tem */
  transition: box-shadow 0.25s ease, transform 0.25s ease;
  height: auto;           /* importante: card cresce */
  overflow: visible;      /* permite expansão visível */
  align-items: stretch;   /* garante que o conteúdo preencha corretamente */
}


</style>
</head>
<body>
<div class="sidebar">
  <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
  <ul class="menu">
    <li><a href="inicio.php"><i class="bx bx-home"></i> Início</a></li>
    <li><a href="feed.php" class="active"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
    <li><a href="comn.php"><i class="bx bx-bell"></i> Comunicados</a></li>
    <li><a href="faq.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
  </ul>
  <div class="bottom-menu">
    <div class="admin"><i class="bx bx-user"></i> <?= $username ?></div>
    <div class="logout"><a href="backend/logout.php"><i class="bx bx-log-out"></i></a></div>
  </div>
</div>

<div class="main">
  <h1>Tela de Feedbacks</h1>
  <p id="feed-text"></p>
  <br>
  <button id="btn-novo-feedback" class="btn-enviar"><i class='bx bx-plus'></i> Novo Feedback</button>

  <div class="cards" id="cards-container">
    <?php if (count($feedbacks) === 0): ?>
      <p>Nenhum feedback aprovado ainda.</p>
    <?php else: ?>
      <?php foreach ($feedbacks as $f): ?>
        <div class="card">
          <div class="stars-card"><?= str_repeat('⭐', intval($f['estrelas'])) ?></div>
          <h3><?= htmlspecialchars($f['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="mensagem-texto"><?= nl2br(htmlspecialchars($f['mensagem'], ENT_QUOTES, 'UTF-8')) ?></p>
<span class="leia-mais-btn">Leia mais</span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if ($total_paginas > 1): ?>
  <div class="pagination">
    <?php if ($pagina_atual > 1): ?><a href="?pagina=<?= $pagina_atual - 1 ?>">&laquo;</a><?php endif; ?>
    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
      <?= $i == $pagina_atual ? "<span class='active'>$i</span>" : "<a href='?pagina=$i'>$i</a>" ?>
    <?php endfor; ?>
    <?php if ($pagina_atual < $total_paginas): ?><a href="?pagina=<?= $pagina_atual + 1 ?>">&raquo;</a><?php endif; ?>
  </div>
  <?php endif; ?>
</div>

<!-- Modal -->
<div id="modal-feedback" class="modal-overlay">
  <div class="modal-box">
    <h2>Avaliação</h2>
    <form id="form-feedback" class="modal-form" method="post">
      <label for="modal-titulo">Título da sua avaliação:</label>
      <input type="text" maxlength="50" id="modal-titulo" name="titulo" placeholder="Ex: Ótimo serviço" required>

      <label for="modal-mensagem">Deixe-nos uma avaliação:</label>
      <textarea id="modal-mensagem" maxlength="350" name="mensagem" rows="4" placeholder="Escreva seu feedback..." required></textarea>

      <div class="star-rating" id="star-rating">
        <input type="radio" name="estrelas" id="star5" value="5"><label for="star5">★</label>
        <input type="radio" name="estrelas" id="star4" value="4"><label for="star4">★</label>
        <input type="radio" name="estrelas" id="star3" value="3"><label for="star3">★</label>
        <input type="radio" name="estrelas" id="star2" value="2"><label for="star2">★</label>
        <input type="radio" name="estrelas" id="star1" value="1"><label for="star1">★</label>
      </div>

      <div class="modal-actions">
        <button type="submit" class="btn-save">Enviar</button>
        <button type="button" class="btn-cancel">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
const btnNovo=document.getElementById('btn-novo-feedback');
const modal=document.getElementById('modal-feedback');
const cancelBtn=document.querySelector('.btn-cancel');
const form=document.getElementById('form-feedback');

btnNovo.addEventListener('click',()=>modal.style.display='flex');
cancelBtn.addEventListener('click',()=>{modal.style.display='none';form.reset();});

form.addEventListener('submit',async(e)=>{
  e.preventDefault();
  const formData=new FormData(form);
  if(!formData.get('titulo')||!formData.get('mensagem')||!formData.get('estrelas')){
    alert('Preencha todos os campos e selecione uma nota.');return;
  }
  try{
    const res=await fetch('enviar_feedback.php',{method:'POST',body:formData});
    const data=await res.json();
    if(res.ok&&data.success){alert(data.message);modal.style.display='none';form.reset();}
    else alert(data.message||'Erro ao enviar feedback.');
  }catch(err){alert('Erro de comunicação com o servidor.');console.error(err);}
});

const text="Deixe seu feedback e ajude a melhorar nosso ensino.";
const el=document.getElementById("feed-text");
let i=0;
(function type(){
  if(i<text.length){el.innerHTML+=text.charAt(i);i++;setTimeout(type,60);}
})();


    (function(){
  // Para cada card, decide se precisa do "Leia mais" e habilita expansão
  document.querySelectorAll('.card').forEach(card => {
    const texto = card.querySelector('.mensagem-texto');
    const botao = card.querySelector('.leia-mais-btn');
    if (!texto || !botao) return;

    // Depois do render, checa se o conteúdo é maior que o max-height colapsado
    // Usamos scrollHeight para conferir tamanho real.
    // Pequeno timeout garante que o estilo e fontes já tenham sido aplicados.
    setTimeout(() => {
      const collapsedMax = parseFloat(getComputedStyle(texto).getPropertyValue('max-height')) || (1.2 * 3 * 16);
      // Se scrollHeight for maior que a altura visível -> precisa do botão
      if (texto.scrollHeight > texto.clientHeight + 4) {
        botao.style.display = 'inline-block';
        botao.addEventListener('click', () => {
          const expanded = texto.classList.toggle('expanded');
          texto.classList.toggle('collapsed', !expanded);

          // Atualiza aria e texto do botão
          botao.setAttribute('aria-expanded', expanded ? 'true' : 'false');
          botao.textContent = expanded ? 'Ver menos' : 'Leia mais';

          // Opcional: garante que o topo do card fique visível quando expandir
          if (expanded) {
            // pequena animação de scroll se necessário
            const rect = card.getBoundingClientRect();
            // se o card estiver parcialmente fora da viewport superior, rola pra ele
            if (rect.top < 0 || rect.bottom > (window.innerHeight || document.documentElement.clientHeight)) {
              card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
          }
        });
      } else {
        // não precisa do botão; garante que texto fique sem overlay
        texto.classList.remove('collapsed');
      }
    }, 60);
  });
})();
</script>
</body>
</html>
