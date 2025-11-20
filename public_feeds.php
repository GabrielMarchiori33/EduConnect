<?php
require __DIR__ . '/backend/db.php';

// Paginação
$por_pagina = 9;
$pagina_atual = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_atual - 1) * $por_pagina;

// Total de feedbacks aprovados
$stmt = $conn->query("SELECT COUNT(*) AS total FROM feedbacks WHERE status='aprovado'");
$total_feedbacks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_paginas = ceil($total_feedbacks / $por_pagina);

// Buscar feedbacks aprovados
$stmt = $conn->prepare("SELECT * FROM feedbacks WHERE status='aprovado' ORDER BY data_envio DESC LIMIT :offset, :limite");
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limite', $por_pagina, PDO::PARAM_INT);
$stmt->execute();
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Feedbacks dos Alunos | Colégio ASN</title>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="icon" type="img/png" href="img/favicon.png">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

/* Reset */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{display:flex;min-height:100vh;background:#fdfdfd;}

/* Sidebar idêntica à da área logada */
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

/* Main */
.main{
  flex:1;padding:40px;text-align:center;margin-left:240px;width:calc(100% - 240px);
}
.main h1{font-size:36px;margin-bottom:10px;}
.subtitle{font-size:18px;margin-bottom:30px;color:#333;}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  justify-items: center;
  align-items: start;
  max-width: 950px;
  margin: 40px auto 0;
  padding: 0 10px;
}
.card {
  background: linear-gradient(145deg, #f0f5ff, #ffffff);
  padding: 20px 16px;
  border-radius: 14px;
  width: 100%;
  max-width: 280px;
  text-align: center;
  transition: all 0.25s ease;
  box-shadow: 0 4px 10px rgba(0, 51, 153, 0.1);
  border: 1px solid #d4e0ff;
  /* allow expansion instead of fixed height */
  height: auto;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  overflow: visible;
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

/* ===== Ler mais / expansão do texto dentro do card ===== */
/* Mensagem truncada inicialmente (~3 linhas) */
.mensagem-texto {
  max-height: calc(1.2em * 3); /* ~3 linhas (1.2em line-height) */
  overflow: hidden;
  position: relative;
  transition: max-height 0.35s ease, opacity 0.25s ease;
  opacity: 1;
  display: block;
  text-align: left;
  white-space: pre-wrap;
  word-wrap: break-word;
  margin: 0; /* remove extra margin since cards layout uses h3/p spacing */
  font-size: 13px;
  color: #333;
}

/* Fade no final do texto quando colapsado */
.mensagem-texto.collapsed::after {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 3em;
  pointer-events: none;
  background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1));
  border-bottom-left-radius: 12px;
  border-bottom-right-radius: 12px;
}

/* Estado expandido (o card cresce naturalmente) */
.mensagem-texto.expanded {
  max-height: 1000px;
}

/* Botão Ler mais */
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

/* Paginação */
.pagination{
  display:flex;justify-content:center;align-items:center;margin-top:25px;gap:6px;flex-wrap:wrap;
}
.pagination a,.pagination span{
  background:#e8edf5;padding:7px 12px;border-radius:6px;text-decoration:none;color:#333;font-weight:500;transition:.2s;
}
.pagination a:hover{background:#7d96d0;color:#fff;}
.pagination .active{background:#0047ff;color:#fff;}

/* Responsivo */
@media (max-width:900px){.cards{grid-template-columns:repeat(2,1fr);max-width:620px;}}
@media (max-width:600px){
  .sidebar{width:100%;height:auto;position:relative;}
  .main{margin-left:0;padding:20px;}
  .cards{grid-template-columns:1fr;}
}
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
  <h1>Feedbacks dos Alunos</h1>
  <p class="subtitle" id="feed-text"></p>

  <div class="cards">
    <?php if (count($feedbacks) === 0): ?>
      <p>Nenhum feedback aprovado ainda.</p>
    <?php else: ?>
      <?php foreach ($feedbacks as $f): ?>
        <div class="card">
          <div class="stars-card"><?= str_repeat('⭐', intval($f['estrelas'])) ?></div>
          <h3><?= htmlspecialchars($f['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>

          <!-- mensagem com truncamento / expansão -->
          <p class="mensagem-texto collapsed"><?= nl2br(htmlspecialchars($f['mensagem'], ENT_QUOTES, 'UTF-8')) ?></p>
          <button class="leia-mais-btn" aria-expanded="false">Leia mais</button>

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

<script>
const text="Veja o que nossos alunos estão dizendo sobre o Colégio ASN.";
const el=document.getElementById("feed-text");
let i=0;(function type(){if(i<text.length){el.innerHTML+=text.charAt(i);i++;setTimeout(type,60);}})();

/* Habilita o botão 'Leia mais' apenas quando o texto estiver cortado */
(function(){
  // pequena espera para garantir renderização (fontes, etc.)
  setTimeout(() => {
    document.querySelectorAll('.card').forEach(card => {
      const texto = card.querySelector('.mensagem-texto');
      const botao = card.querySelector('.leia-mais-btn');
      if (!texto || !botao) return;

      // se o conteúdo vertical ultiliza mais espaço do que o container colapsado,
      // então mostramos o botão.
      // comparações com clientHeight/scrollHeight
      if (texto.scrollHeight > texto.clientHeight + 4) {
        botao.style.display = 'inline-block';
        botao.addEventListener('click', () => {
          const expanded = texto.classList.toggle('expanded');
          texto.classList.toggle('collapsed', !expanded);
          botao.setAttribute('aria-expanded', expanded ? 'true' : 'false');
          botao.textContent = expanded ? 'Ver menos' : 'Leia mais';

          // opcional: traz o card para a visualização se expandir e estiver fora da viewport
          if (expanded) {
            const rect = card.getBoundingClientRect();
            if (rect.top < 0 || rect.bottom > (window.innerHeight || document.documentElement.clientHeight)) {
              card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
          }
        });
      } else {
        // não precisa do botão
        texto.classList.remove('collapsed');
        botao.style.display = 'none';
      }
    });
  }, 60);
})();
</script>
</body>
</html>