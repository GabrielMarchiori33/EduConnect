<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.html");
  exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ | Colégio ASN</title>
  <link rel="stylesheet" href="faqi.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="icon" type="img/png" href="img/favicon.png">
  <style>
    .faq-container { max-width: 800px; margin: 40px auto; }
    .faq-item { border-bottom: 1px solid #ccc; padding: 15px 0; }
    .faq-question {
      display: flex; justify-content: space-between; align-items: center;
      cursor: pointer; background: none; border: none; font-size: 1.1rem;
      width: 100%; text-align: left;
    }
    .faq-answer { display: none; padding-top: 10px; color: #444; }
    .faq-item.active .faq-answer { display: block; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
    <ul class="menu">
      <li><a href="inicio.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feed.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comn.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faq.php" class="active"><i class="bx bx-question-mark"></i> FAQ</a></li>
    </ul>
    <div class="bottom-menu">
      <div class="admin"><i class="bx bx-user"></i> <?= $username ?></div>
      <div class="logout"><a href="backend/logout.php"><i class="bx bx-log-out"></i></a></div>
    </div>
  </div>

  <div class="main">
    <h1>Perguntas Frequentes</h1>
    <div id="faq-container" class="faq-container"></div>
  </div>

  <script>
    async function carregarFAQ() {
      const res = await fetch("backend/get_faq.php");
      if (!res.ok) {
        document.getElementById("faq-container").innerHTML = "<p>Erro ao carregar FAQ.</p>";
        return;
      }
      const faqs = await res.json();
      const container = document.getElementById("faq-container");
      if (!faqs.length) {
        container.innerHTML = "<p>Nenhuma pergunta encontrada.</p>";
        return;
      }
      container.innerHTML = "";
      faqs.forEach(f => {
        const div = document.createElement("div");
        div.className = "faq-item";
        div.innerHTML = `
          <button class="faq-question">${f.question}<i class="bx bx-chevron-down"></i></button>
          <div class="faq-answer">${f.answer}</div>
        `;
        div.querySelector(".faq-question").addEventListener("click", () => {
          div.classList.toggle("active");
        });
        container.appendChild(div);
      });
    }
    carregarFAQ();
  </script>
</body>
</html>
