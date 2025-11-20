<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['is_admin'] != 1) {
    header("Location: index.html");
    exit;
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
require 'conexao.php';

/* ==========================
   PAGINAÇÃO - FEEDBACKS PENDENTES
========================== */
$por_pagina_pendentes = 9;
$pagina_pendentes = isset($_GET['pagina_pendentes']) && is_numeric($_GET['pagina_pendentes']) ? (int)$_GET['pagina_pendentes'] : 1;
$offset_pendentes = ($pagina_pendentes - 1) * $por_pagina_pendentes;

$total_sql_pendentes = "SELECT COUNT(*) AS total FROM feedbacks WHERE status='pendente'";
$total_res_pendentes = $conn->query($total_sql_pendentes);
$total_pendentes = $total_res_pendentes->fetch_assoc()['total'];
$total_paginas_pendentes = ceil($total_pendentes / $por_pagina_pendentes);

$pendentes = [];
$sql = "SELECT * FROM feedbacks WHERE status='pendente' ORDER BY data_envio DESC LIMIT ?, ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $offset_pendentes, $por_pagina_pendentes);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $pendentes[] = $row;
    $stmt->close();
}

/* ==========================
   PAGINAÇÃO - FEEDBACKS APROVADOS
========================== */
$por_pagina_aprovados = 9;
$pagina_aprovados = isset($_GET['pagina_aprovados']) && is_numeric($_GET['pagina_aprovados']) ? (int)$_GET['pagina_aprovados'] : 1;
$offset_aprovados = ($pagina_aprovados - 1) * $por_pagina_aprovados;

$total_sql_aprovados = "SELECT COUNT(*) AS total FROM feedbacks WHERE status='aprovado'";
$total_res_aprovados = $conn->query($total_sql_aprovados);
$total_aprovados = $total_res_aprovados->fetch_assoc()['total'];
$total_paginas_aprovados = ceil($total_aprovados / $por_pagina_aprovados);

$aprovados = [];
$sql2 = "SELECT * FROM feedbacks WHERE status='aprovado' ORDER BY data_envio DESC LIMIT ?, ?";
if ($stmt2 = $conn->prepare($sql2)) {
    $stmt2->bind_param("ii", $offset_aprovados, $por_pagina_aprovados);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    while ($row = $res2->fetch_assoc()) $aprovados[] = $row;
    $stmt2->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Feedbacks ADM</title>
  <link rel="stylesheet" href="feedadms.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <link rel="icon" type="img/png" href="img/favicon.png">
<style>
/* Paginação */
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  margin: 20px 0 40px;
  flex-wrap: wrap;
}
.pagination a, .pagination span {
  padding: 8px 14px;
  background: #e8edf5;
  border-radius: 8px;
  text-decoration: none;
  color: #333;
  font-weight: 500;
  border: 1px solid #cbd5e1;
  transition: all 0.25s ease;
}
.pagination a:hover {
  background: #7d96d0;
  color: #fff;
}
.pagination .active {
  background: #0047ff;
  color: #fff;
  border-color: #0047ff;
}

/* Cards em grade 3x3 */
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

/* Card */
.card {
  position: relative; /* necessário para os ícones absolutos */
  background: linear-gradient(145deg, #f0f5ff, #ffffff);
  padding: 20px 16px;
  border-radius: 14px;
  width: 100%;
  max-width: 280px;
  text-align: center;
  transition: all 0.25s ease;
  box-shadow: 0 4px 10px rgba(0, 51, 153, 0.1);
  border: 1px solid #d4e0ff;
  min-height: 140px;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

/* Ícones nos cantos */
.actions-top {
  position: absolute;
  top: 10px;
  width: 100%;
  display: flex;
  justify-content: space-between; /* esquerda e direita */
  padding: 0 20px;
}

.action-link i {
  font-size: 22px;
  cursor: pointer;
  transition: transform 0.2s, color 0.2s;
}

.action-link i:hover {
  transform: scale(1.2);
}

/* Responsivo */
@media (max-width: 900px) {
  .cards { grid-template-columns: repeat(2, 1fr); max-width: 620px; }
}
@media (max-width: 600px) {
  .cards { grid-template-columns: 1fr; max-width: 360px; }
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
      <li><a href="inicioadm.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feedadm.php" class=""><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faqadm.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
      <li><a href="welcomeadm.php" class=""><i class="bx bx-edit"></i>Controle</a></li>
    </ul>
    <div class="bottom-menu">
      <div class="admin"><i class="bx bx-user"></i>Admin</div>
      <div class="logout"><a href="backend/logout.php"><i class="bx bx-log-out"></i></a></div>
    </div>
  </div>

  <div class="main admin-main">
    <h1 class="admin-title">Feedbacks</h1>
    <p class="subtitle" id="text-feedadm"></p>

    <!-- ===================== PENDENTES ===================== -->
    <h2 class="section-title">Feedbacks enviados:</h2>
    <div class="cards admin-feedback-cards">
      <?php if (count($pendentes) === 0): ?>
        <p>Não há feedbacks pendentes.</p>
      <?php else: ?>
        <?php foreach ($pendentes as $f): ?>
          <div class="card moderation-card" data-id="<?= $f['id'] ?>">
            <div class="actions-top">
              <a href="rejeitar_feedback.php?id=<?= $f['id'] ?>" class="action-link" title="Rejeitar"><i class="bx bx-trash delete-btn"></i></a>
              <a href="aprovar_feedback.php?id=<?= $f['id'] ?>" class="action-link" title="Aprovar"><i class="bx bx-check-circle approve-btn"></i></a>
            </div>
            <div class="stars-card"><?= str_repeat('⭐', intval($f['estrelas'])) ?></div>
            <h3><?= htmlspecialchars($f['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="mensagem-texto"><?= nl2br(htmlspecialchars($f['mensagem'], ENT_QUOTES, 'UTF-8')) ?></p>
<span class="leia-mais-btn">Leia mais</span>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php if ($total_paginas_pendentes > 1): ?>
      <div class="pagination">
        <?php if ($pagina_pendentes > 1): ?>
          <a href="?pagina_pendentes=<?= $pagina_pendentes - 1 ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_paginas_pendentes; $i++): ?>
          <?= $i == $pagina_pendentes ? "<span class='active'>$i</span>" : "<a href='?pagina_pendentes=$i'>$i</a>" ?>
        <?php endfor; ?>

        <?php if ($pagina_pendentes < $total_paginas_pendentes): ?>
          <a href="?pagina_pendentes=<?= $pagina_pendentes + 1 ?>">&raquo;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- ===================== APROVADOS ===================== -->
    <h2 class="section-title approved-title">Feedbacks aprovados:</h2>
    <div class="cards admin-feedback-cards approved-cards">
      <?php if (count($aprovados) === 0): ?>
        <p>Sem feedbacks aprovados ainda.</p>
      <?php else: ?>
        <?php foreach ($aprovados as $f): ?>
          <div class="card approved-card">
            <div class="actions-top">
              <a href="rejeitar_feedback.php?id=<?= $f['id'] ?>" class="action-link" title="Rejeitar">
                <i class="bx bx-trash delete-btn"></i>
              </a>
            </div>
            <div class="stars-card"><?= str_repeat('⭐', intval($f['estrelas'])) ?></div>
            <h3><?= htmlspecialchars($f['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
           <p class="mensagem-texto"><?= nl2br(htmlspecialchars($f['mensagem'], ENT_QUOTES, 'UTF-8')) ?></p>
<span class="leia-mais-btn">Leia mais</span>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <?php if ($total_paginas_aprovados > 1): ?>
      <div class="pagination">
        <?php if ($pagina_aprovados > 1): ?>
          <a href="?pagina_aprovados=<?= $pagina_aprovados - 1 ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_paginas_aprovados; $i++): ?>
          <?= $i == $pagina_aprovados ? "<span class='active'>$i</span>" : "<a href='?pagina_aprovados=$i'>$i</a>" ?>
        <?php endfor; ?>

        <?php if ($pagina_aprovados < $total_paginas_aprovados): ?>
          <a href="?pagina_aprovados=<?= $pagina_aprovados + 1 ?>">&raquo;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
    const text = "Controle e análise dos feedbacks recebidos.";
    const element = document.getElementById("text-feedadm");
    let index = 0;
    function typeWriter() {
        if (index < text.length) {
            element.innerHTML += text.charAt(index);
            index++;
            setTimeout(typeWriter, 60);
        }
    }
    typeWriter();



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
