<?php
require_once __DIR__ . '/backend/db.php';

// Buscar textos do banco e guardar em array associativo
$textos = [];
try {
    $stmt = $conn->query("SELECT chave, texto FROM conteudo_welcome");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $textos[$row['chave']] = $row['texto'];
    }
} catch (PDOException $e) {
    $textos = [
        'titulo_principal' => 'Erro ao carregar título',
        'texto_bem_vindo' => 'Erro ao carregar texto de boas-vindas.',
        'card_feedbacks' => 'Erro ao carregar texto do card feedback.',
        'card_comunicados' => 'Erro ao carregar texto do card comunicados.',
        'telefone' => '(00) 00000-0000'
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Início | Colégio ASN</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <link rel="icon" type="img/png" href="img/favicon.png">
  <style>
    /* ==================== RESET ==================== */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif; }
    html, body { scroll-behavior: smooth; background: linear-gradient(180deg, #eef3ff 0%, #f8f9ff 100%); color: #222; overflow-x: hidden; }
    a { text-decoration: none; color: inherit; }

    /* ==================== HEADER ==================== */
    header {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      background: rgb(199, 216, 235);
      backdrop-filter: blur(8px);
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 40px;
      z-index: 100;
      animation: fadeDown 1.2s ease;
    }

    .nav-links { display: flex; gap: 16px; align-items: center; }
    .nav-links a {
      font-weight: 500;
      color: #2a2a2a;
      position: relative;
      transition: color 0.3s ease, background 0.3s ease;
      padding: 6px 10px;
      border-radius: 8px;
    }
    .nav-links a:hover { color: #4a73ff; background: rgba(74,115,255,0.06); }

    .social-icons {
      display: flex; gap: 16px; align-items: center;
    }
    .social-icons a, .social-icons .telefone {
      color: #2a2a2a;
      font-size: 1.4rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 8px 10px;
      border-radius: 8px;
      background: rgba(255,255,255,0.4);
      transition: all 0.3s ease;
    }
    .social-icons a:hover {
      background: #4a73ff;
      color: #fff;
      transform: translateY(-3px);
    }
    .telefone span { font-size: 1rem; font-weight: 500; color: #2a2a2a; }

    @media (max-width: 720px) {
      header { flex-direction: column; gap: 10px; padding: 12px 16px; }
    }

    /* ==================== MAIN ==================== */
    main { margin-top: 120px; padding: 0 40px 120px; text-align: center; animation: fadeIn 1.6s ease; }
    h1 { font-size: 2.4rem; font-weight: 700; background: linear-gradient(90deg, #2a50ff, #4ab0ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 14px; }
    .intro { max-width: 800px; margin: 0 auto 40px; line-height: 1.8; font-size: 1.05rem; color: #444; opacity: 0.95; }

    /* ==================== VIDEO ==================== */
    .video-area {
      width: 100%; max-width: 880px; height: 420px; margin: 0 auto 50px;
      border-radius: 18px; background: linear-gradient(145deg, #ffffff, #e7ebff);
      box-shadow: 0 12px 30px rgba(0,0,0,0.08);
      overflow: hidden; position: relative;
      transition: transform 0.35s ease, box-shadow 0.35s ease;
    }
    .video-area:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,0.12); }
    .video-area video { width: 100%; height: 100%; object-fit: cover; display: block; background: #000; }
    .video-placeholder {
      z-index: 2; position: absolute; inset: 0; display: flex;
      align-items: center; justify-content: center; gap: 12px;
      color: #355fd1; font-weight: 600; font-size: 1.05rem; background: #fff;
    }

    /* ==================== CARDS ==================== */
    .cards { display: flex; justify-content: center; flex-wrap: wrap; gap: 28px; margin-top: 6px; }
    .card {
      width: 320px; background: #fff; border-radius: 16px; padding: 28px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.06);
      text-align: left; transition: transform 0.35s ease, box-shadow 0.35s ease;
      position: relative;
    }
    .card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.10); }
    .card h2 { font-size: 1.25rem; color: #2a50ff; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .card p { color: #555; line-height: 1.6; }

    .arrow-link {
      position: absolute; bottom: 16px; right: 16px;
      font-size: 1.6rem; color: #4a73ff;
      background: rgba(74,115,255,0.1); padding: 8px;
      border-radius: 50%; transition: all 0.3s ease;
    }
    .arrow-link:hover { background: #4a73ff; color: #fff; transform: translateY(-3px); }

    /* ==================== FOOTER ==================== */
    footer {
      background: linear-gradient(90deg, #4a73ff, #4ab0ff);
      color: #fff; text-align: center; padding: 40px 20px;
      margin-top: 40px; position: relative; overflow: hidden;
    }
    footer::before {
      content: ""; position: absolute; top: -40%; left: -40%;
      width: 200%; height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 60%);
      animation: shine 8s linear infinite;
    }
    footer h3 { font-size: 1.2rem; margin-bottom: 8px; }
    footer p { font-size: 0.95rem; opacity: 0.95; line-height: 1.5; }

    @keyframes fadeIn { from {opacity: 0; transform: translateY(20px);} to {opacity: 1; transform: translateY(0);} }
    @keyframes fadeDown { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
    @keyframes shine { to {transform: rotate(360deg);} }

    @media (max-width: 920px) {
      .video-area { height: 300px; max-width: 92%; }
      main { padding: 0 24px 80px; margin-top: 110px; }
      h1 { font-size: 2rem; }
    }
    @media (max-width: 520px) {
      .video-area { height: 220px; }
      .card { width: 92%; }
      .social-icons a, .social-icons .telefone { padding: 6px 8px; font-size: 1.2rem; }
      .telefone span { font-size: 0.9rem; }
    }
  </style>
</head>
<body>

  <header>
    <div class="nav-links">
      <a href="index.html">Login</a>
      <a href="cadastro.html">Cadastre-se</a>
    </div>

    <div class="social-icons">
      <a href="https://www.instagram.com/asnsedu" target="_blank" rel="noopener noreferrer" title="Instagram">
        <i class='bx bxl-instagram'></i>
      </a>
      <a href="mailto:colegioasn@gmail.com" title="Enviar e-mail">
        <i class='bx bx-envelope'></i>
      </a>
      <div class="telefone">
        <i class='bx bx-phone'></i> 
        <span><?php echo $textos['telefone'] ?? '(00) 00000-0000'; ?></span>
      </div>
    </div>
  </header>

  <main>
    <h1><?php echo $textos['titulo_principal'] ?? ''; ?></h1>
    <p class="intro"><?php echo $textos['texto_bem_vindo'] ?? ''; ?></p>

    <div class="video-area" id="videoArea">
      <video id="schoolVideo" autoplay muted loop poster="imagens/capa-escola.jpg">
        <source src="videos/videoEscola.mp4" type="video/mp4">
        Seu navegador não suporta vídeos.
      </video>
    </div>

    <div class="cards">
      <div class="card">
        <h2><i class='bx bx-message-dots'></i> Feedback</h2>
        <p><?php echo $textos['card_feedbacks'] ?? ''; ?></p>
        <a href="public_feeds.php" class="arrow-link" title="Ver feedbacks"><i class='bx bx-right-arrow-alt'></i></a>
      </div>

      <div class="card">
        <h2><i class='bx bx-bell'></i> Comunicados</h2>
        <p><?php echo $textos['card_comunicados'] ?? ''; ?></p>
        <a href="public_comns.php" class="arrow-link" title="Ver comunicados"><i class='bx bx-right-arrow-alt'></i></a>
      </div>
    </div>
  </main>

  <footer>
    <h3>Colégio ASN</h3>
    <p>Formando mentes brilhantes e inspirando futuros desde 1977.</p>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const video = document.getElementById('schoolVideo');
      video.addEventListener('error', () => {
        const area = document.getElementById('videoArea');
        area.innerHTML = `<div class="video-placeholder"><i class='bx bx-play-circle'></i><span>Vídeo institucional disponível em breve</span></div>`;
      });
    });
  </script>
</body>
</html>
