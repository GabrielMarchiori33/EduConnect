<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['is_admin'] != 1) {
  header("Location: index.html");
  exit;
}

require_once __DIR__ . '/backend/db.php';

// Carregar todos os textos
$stmt = $conn->query("SELECT * FROM conteudo_welcome");
$textos = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $textos[$row['chave']] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciar Página Inicial | Colégio ASN</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="faqi.css"> <!-- mantém o estilo do painel -->
  <link rel="icon" type="img/png" href="img/favicon.png">
  <style>
    .main {
      padding: 30px;
      max-width: 900px;
      margin: 0 auto;
    }
    form {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }
    textarea {
      width: 100%;
      height: 100px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #aaa;
      resize: vertical;
      font-family: "Poppins", sans-serif;
    }
    button {
      background: #2e4b8a;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px 15px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover { background: #1f3664; }
    .msg {
      text-align: center;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .sucesso { background: #d4edda; color: #155724; }
    .erro { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
    <ul class="menu">
      <li><a href="inicioadm.php"><i class="bx bx-home"></i> Início</a></li>
      <li><a href="feedadm.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
      <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
      <li><a href="faqadm.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
      <li><a href="welcomeadm.php" class="active"><i class="bx bx-edit"></i>Controle</a></li>
    </ul>
    <div class="bottom-menu">
      <div class="admin"><i class="bx bx-user"></i> Admin</div>
      <div class="logout"><a href="backend/logout.php"><i class="bx bx-log-out"></i></a></div>
    </div>
  </div>

  <div class="main">
    <h1>Gerenciar Página Inicial</h1>

    <?php if (isset($_GET['sucesso'])): ?>
      <div class="msg sucesso"><?php echo htmlspecialchars($_GET['sucesso']); ?></div>
    <?php elseif (isset($_GET['erro'])): ?>
      <div class="msg erro"><?php echo htmlspecialchars($_GET['erro']); ?></div>
    <?php endif; ?>

    <?php foreach ($textos as $chave => $item): ?>
      <form action="backend/admin_salvar_conteudo.php" method="POST">
        <h3><?php echo htmlspecialchars($item['descricao']); ?></h3>
        <input type="hidden" name="chave" value="<?php echo htmlspecialchars($chave); ?>">
        <textarea name="texto_novo" required><?php echo htmlspecialchars($item['texto']); ?></textarea>
        <button type="submit">Salvar Alteração</button>
      </form>
    <?php endforeach; ?>
  </div>
</body>
</html>
