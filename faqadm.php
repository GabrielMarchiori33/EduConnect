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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar FAQ | Colégio ASN</title>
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
    .delete-btn {
      background: #c0392b; color: #fff; border: none;
      padding: 6px 10px; border-radius: 8px; margin-top: 8px;
      cursor: pointer; transition: 0.3s;
    }
    .delete-btn:hover { background: #922b21; }
    .faq-form {
      display: flex; flex-direction: column; gap: 10px;
      margin: 20px auto; max-width: 600px;
    }
    .faq-form input, .faq-form textarea {
      padding: 10px; border: 1px solid #aaa; border-radius: 8px;
      width: 100%;
    }
    .faq-form button {
      background: #2e4b8a; color: white; border: none;
      border-radius: 8px; padding: 10px 15px; cursor: pointer;
    }
    .faq-form button:hover { background: #1f3664; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
    <ul class="menu">
      <li><a href="inicioadm.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feedadm.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faqadm.php" class="active"><i class="bx bx-question-mark"></i> FAQ</a></li>
      <li><a href="welcomeadm.php" class="active"><i class="bx bx-edit"></i>Controle</a></li>
    </ul>
    <div class="bottom-menu">
      <div class="admin"><i class="bx bx-user"></i> Admin</div>
      <div class="logout"><a href="backend/logout.php"><i class="bx bx-log-out"></i></a></div>
    </div>
  </div>

  <div class="main">
    <h1>Gerenciar FAQ</h1>

    <div class="faq-form">
      <input type="text" id="pergunta" placeholder="Pergunta" required>
      <textarea id="resposta" placeholder="Resposta" required></textarea>
      <button id="add-btn">Adicionar</button>
    </div>

    <div id="faq-container" class="faq-container"></div>
  </div>

  <script>
    async function carregarFAQ() {
      const res = await fetch("backend/get_faq.php");
      const faqs = await res.json();
      const container = document.getElementById("faq-container");
      container.innerHTML = "";
      if (!faqs.length) {
        container.innerHTML = "<p>Nenhuma pergunta adicionada.</p>";
        return;
      }
      faqs.forEach((f, i) => {
        const div = document.createElement("div");
        div.className = "faq-item";
        div.innerHTML = `
          <button class="faq-question">${f.question}<i class="bx bx-chevron-down"></i></button>
          <div class="faq-answer">${f.answer}</div>
          <button class="delete-btn" data-index="${i}">Remover</button>
        `;
        div.querySelector(".faq-question").addEventListener("click", () => {
          div.classList.toggle("active");
        });
        div.querySelector(".delete-btn").addEventListener("click", async () => {
          await fetch("backend/delete_faq.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ index: i })
          });
          carregarFAQ();
        });
        container.appendChild(div);
      });
    }

    document.getElementById("add-btn").addEventListener("click", async () => {
      const question = document.getElementById("pergunta").value.trim();
      const answer = document.getElementById("resposta").value.trim();
      if (!question || !answer) return alert("Preencha todos os campos.");
      await fetch("backend/add_faq.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ question, answer })
      });
      document.getElementById("pergunta").value = "";
      document.getElementById("resposta").value = "";
      carregarFAQ();
    });

    carregarFAQ();
  </script>
</body>
</html>
