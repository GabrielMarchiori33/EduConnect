<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['is_admin'] != 1) {
    header("Location: index.html");
    exit;
}
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Controle de Alunos</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: #fdfdfd;
      flex-wrap: wrap;
    }

    /* Sidebar */
.sidebar {
  width: 240px;
  background: rgb(199, 216, 235);
  display: flex;
  flex-direction: column;
  padding: 20px 0;
  color: #000;
  flex-shrink: 0;
}

.sidebar .logo {
  text-align: center;
  margin-bottom: 20px;
}

.sidebar .logo img {
  width: 110px;
  max-width: 80%;
}

.sidebar .menu {
  list-style: none;
  padding: 0 20px;
  margin-top: 10px;
  flex-grow: 1;
}

.sidebar .menu li a {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px; /* mesmo do primeiro */
    font-size: 18px; /* mesmo do primeiro */
    transition: 0.3s;
    color: #000;
    border-radius: 10px;
    text-decoration: none;
}

.sidebar .menu li i {
    font-size: 26px; /* ícones maiores */
}

.sidebar .menu li a:hover {
  background-color: #7d96d0;
}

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
.main {
  flex: 1;
  padding: 40px;
  text-align: center;
  min-width: 0;
}
    .main h1 {
      font-size: clamp(28px, 5vw, 42px);
      margin-bottom: 10px;
    }

    .subtitle {
      font-size: clamp(14px, 2vw, 18px);
      margin-bottom: 30px;
      color: #333;
    }

    /* Container principal */
    .control-container {
      max-width: 850px;
      margin: 0 auto;
      text-align: center;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 25px;
    }

    /* Formulário */
    .form-group {
      display: flex;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .form-group input {
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      width: 260px;
      transition: border-color 0.2s;
    }

    .form-group input:focus {
      border-color: #7d96d0;
      outline: none;
    }

    .form-group button {
      background: #2e4b8a;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    .form-group button:hover {
      background: #476ab8;
    }

    /* Barra de pesquisa */
    .search-container {
      margin-bottom: 15px;
      display: flex;
      justify-content: center;
    }

    .search-container input {
      width: 320px;
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.2s;
    }

    .search-container input:focus {
      border-color: #7d96d0;
      outline: none;
    }

    /* Tabela */
    .student-list {
      border-radius: 8px;
      overflow: hidden;
      margin-top: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background-color: #2e4b8a;
      color: #fff;
    }

    th, td {
      padding: 12px 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
      font-size: 15px;
      transition: background-color 0.25s ease;
    }

    tr:hover td {
      background-color: #edf1fa;
    }

    .delete-btn {
      background: #e74c3c;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
      font-size: 14px;
    }

    .delete-btn:hover {
      background: #c0392b;
    }

    /* Paginação */
    .pagination {
      margin-top: 15px;
      display: flex;
      justify-content: center;
      gap: 6px;
      flex-wrap: wrap;
    }

    .pagination button {
      padding: 6px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      background: #fff;
      cursor: pointer;
      transition: 0.3s;
    }

    .pagination button.active {
      background: #2e4b8a;
      color: white;
      border-color: #2e4b8a;
    }

    .pagination button:hover {
      background: #7d96d0;
      color: white;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo">
      <img src="img/logo.png" alt="Logo ASN">
    </div>
    <ul class="menu">
      <li><a href="inicioadm.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feedadm.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faqadm.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
      <li><a href="controleadm.php" class="active"><i class="bx bx-group"></i> Controle</a></li>
    </ul>
    <div class="bottom-menu">
      <div class="admin"><i class="bx bx-user"></i>Admin</div>
      <div class="logout">
        <a href="backend/logout.php" aria-label="Sair"><i class="bx bx-log-out"></i></a>
      </div>
    </div>
  </div>

  <!-- Main -->
  <div class="main">
    <h1>Controle de Alunos</h1>
    <p class="subtitle" id="control-text"></p>

    <div class="control-container">
      <!-- Formulário -->
      <div class="form-group">
        <input type="text" id="nome" placeholder="Nome do aluno" maxlength="60" oninput="validarNome(this)">
        <input type="text" id="ra" placeholder="RA (5 dígitos)" maxlength="5" oninput="validarRA(this)">
        <button onclick="addAluno()">Adicionar</button>
      </div>

      <!-- Pesquisa -->
      <div class="search-container">
        <input type="text" id="search" placeholder="Pesquisar por nome ou RA..." onkeyup="filtrarAlunos()">
      </div>

      <!-- Lista -->
      <div class="student-list">
        <table id="tabela-alunos">
          <thead>
            <tr>
              <th>Nome</th>
              <th>RA</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody id="lista-alunos"></tbody>
        </table>
      </div>

      <!-- Paginação -->
      <div class="pagination" id="pagination"></div>
    </div>
  </div>

<script>
/* =========================
   Script completo e robusto
   ========================= */

/* ---- Texto animado ---- */
const text = "Administre os dados dos alunos de forma rápida e organizada.";
const element = document.getElementById("control-text");
let index = 0;
function typeWriter() {
  if (!element) return;
  if (index < text.length) {
    element.innerHTML += text.charAt(index);
    index++;
    setTimeout(typeWriter, 35);
  }
}

/* ---- Inicialização ---- */
window.addEventListener('DOMContentLoaded', () => {
  typeWriter();
  carregarAlunos();
});

/* ---- Config ---- */
const porPagina = 20;
let alunos = [];
let paginaAtual = 1;

/* ---- Validações de input ---- */
function validarRA(input) {
  input.value = input.value.replace(/\D/g, '').slice(0, 5);
}
function validarNome(input) {
  input.value = input.value.replace(/[^a-zA-ZÀ-ÿ\s]/g, '');
}

/* ---- Helpers para interpretar resposta do server (JSON ou texto) ---- */
async function parseResponse(resp) {
  const txt = await resp.text();
  try {
    return JSON.parse(txt);
  } catch (e) {
    return txt; // fallback: texto simples
  }
}

/* ---- Adicionar aluno ---- */
async function addAluno() {
  const nomeEl = document.getElementById("nome");
  const raEl = document.getElementById("ra");
  const nome = nomeEl.value.trim();
  const ra = raEl.value.trim();

  if (!nome || !ra) {
    return alert("Preencha todos os campos!");
  }
  if (!/^[\p{L}\s]+$/u.test(nome)) {
    return alert("Nome inválido — use apenas letras e espaços.");
  }
  if (!/^\d{5}$/.test(ra)) {
    return alert("O RA deve conter exatamente 5 números!");
  }

  try {
    console.log("Enviando:", { nome, ra });
    const resp = await fetch("backend/add_aluno.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8" },
      body: `nome=${encodeURIComponent(nome)}&ra=${encodeURIComponent(ra)}`
    });

    if (!resp.ok) {
      const body = await resp.text();
      console.error("HTTP error:", resp.status, body);
      return alert("Erro de rede/servidor. Veja o console (F12).");
    }

    const data = await parseResponse(resp);
    console.log("Resposta add_aluno:", data);

    // aceitar tanto objeto JSON quanto texto simples
    if (typeof data === "object") {
      if (data.success) {
        alert(data.message || "Aluno adicionado com sucesso!");
        nomeEl.value = "";
        raEl.value = "";
        carregarAlunos();
      } else {
        alert(data.message || data.error || "Erro ao adicionar aluno.");
      }
    } else {
      // texto simples
      alert(data);
      // se a mensagem indicar sucesso, recarregar (heurística)
      if (/sucesso|adicionado/i.test(String(data))) {
        nomeEl.value = "";
        raEl.value = "";
        carregarAlunos();
      }
    }
  } catch (err) {
    console.error("Falha no fetch addAluno:", err);
    alert("Erro ao conectar com o servidor. Verifique o console (F12) e o arquivo backend/add_aluno.php.");
  }
}

/* ---- Carregar alunos ---- */
async function carregarAlunos() {
  try {
    console.log("Carregando alunos...");
    const resp = await fetch("backend/get_alunos.php");
    if (!resp.ok) {
      const t = await resp.text();
      console.error("Erro HTTP get_alunos:", resp.status, t);
      return;
    }
    const data = await parseResponse(resp);
    // data deve ser array; se for texto, tenta logar e sair
    if (Array.isArray(data)) {
      alunos = data;
      paginaAtual = 1;
      renderTabela(alunos, paginaAtual);
    } else {
      console.warn("get_alunos retornou não-array:", data);
    }
  } catch (err) {
    console.error("Erro carregarAlunos:", err);
  }
}

/* ---- Excluir aluno ---- */
async function removerAluno(id) {
  if (!confirm("Deseja excluir este aluno?")) return;
  try {
    const resp = await fetch("backend/delete_aluno.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8" },
      body: `id=${encodeURIComponent(id)}`
    });
    if (!resp.ok) {
      const t = await resp.text();
      console.error("Erro HTTP delete:", resp.status, t);
      return alert("Erro ao excluir. Veja o console.");
    }
    const data = await parseResponse(resp);
    console.log("Resposta delete:", data);
    if (typeof data === "object") {
      if (data.success || /sucesso/i.test(String(data.message || data))) {
        alert(data.message || "Aluno removido com sucesso!");
        carregarAlunos();
      } else {
        alert(data.message || data.error || "Erro ao excluir aluno.");
      }
    } else {
      alert(data);
      if (/sucesso|excluído/i.test(String(data))) carregarAlunos();
    }
  } catch (err) {
    console.error("Falha removerAluno:", err);
    alert("Erro ao conectar com o servidor. Veja o console.");
  }
}

/* ---- Filtrar e renderizar ---- */
function filtrarAlunos() {
  const filtro = document.getElementById("search").value.toLowerCase();
  const filtrados = alunos.filter(a => 
    (a.nome && a.nome.toLowerCase().includes(filtro)) ||
    (a.ra && String(a.ra).includes(filtro))
  );
  renderTabela(filtrados, 1);
}

function renderTabela(lista, pagina) {
  const tbody = document.getElementById("lista-alunos");
  if (!tbody) return console.error("Elemento #lista-alunos não encontrado");
  tbody.innerHTML = "";

  const inicio = (pagina - 1) * porPagina;
  const fim = inicio + porPagina;
  const paginaAlunos = lista.slice(inicio, fim);

  paginaAlunos.forEach(aluno => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${escapeHtml(aluno.nome || "")}</td>
      <td>${escapeHtml(aluno.ra || "")}</td>
      <td><button class="delete-btn" onclick="removerAluno(${Number(aluno.id)})">Excluir</button></td>
    `;
    tbody.appendChild(tr);
  });

  renderPaginacao(lista.length, pagina);
}

/* ---- Paginação ---- */
function renderPaginacao(total, pagina) {
  const container = document.getElementById("pagination");
  if (!container) return;
  container.innerHTML = "";
  const totalPaginas = Math.max(1, Math.ceil(total / porPagina));

  for (let i = 1; i <= totalPaginas; i++) {
    const btn = document.createElement("button");
    btn.textContent = i;
    btn.className = i === pagina ? "active" : "";
    btn.onclick = () => {
      paginaAtual = i;
      renderTabela(alunos, paginaAtual);
    };
    container.appendChild(btn);
  }
}

/* ---- Pequena função de escape para evitar injeção de HTML ---- */
function escapeHtml(text) {
  const map = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  };
  return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
}

/* ---- Expõe funções ao escopo global para os on* inlines no HTML ---- */
window.validarRA = validarRA;
window.validarNome = validarNome;
window.addAluno = addAluno;
window.filtrarAlunos = filtrarAlunos;
window.removerAluno = removerAluno;
window.carregarAlunos = carregarAlunos;
</script>

</body>
</html>
