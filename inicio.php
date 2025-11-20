<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['username'])) {
    header("Location: index.html"); // ou a página de login
    exit;
}

// Protege contra XSS
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Usuário</title>
    <link rel="stylesheet" href="inicios.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" type="img/png" href="img/favicon.png">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="img/logo.png" alt="Logo ASN">
        </div>
        <ul class="menu">
            <li><a href="inicio.php"><i class="bx bx-home"></i> Início</a></li>
            <li><a href="feed.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
            <li><a href="comn.php"><i class="bx bx-bell"></i> Comunicados</a></li>
            <li><a href="faq.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
        </ul>
        <div class="bottom-menu">
            <div class="admin"><i class="bx bx-user"></i> <span><?= $username ?></span></div>
            <div class="logout">
                <a href="backend/logout.php" aria-label="Sair">
                    <i class="bx bx-log-out"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="main">
        <h1>Olá, <span><?= $username ?></span>!</h1>
        <p id="welcome-text"></p>

        <div class="cards">
            <div class="card">
                <h3>Total feedbacks</h3>
                <p class="number">0 <i class="bx bx-message-rounded"></i></p>
            </div>
            <div class="card">
                <h3>Média estrelas</h3>
                <p class="number">4,7 <i class="bx bxs-star" style="color: gold;"></i></p>
            </div>
        </div>
    </div>

<script>
    const text = "Bem-vindo ao seu dashboard de usuário.";
    const element = document.getElementById("welcome-text");
    let index = 0;

    function typeWriter() {
        if (index < text.length) {
            element.innerHTML += text.charAt(index);
            index++;
            setTimeout(typeWriter, 60);
        }
    }

    // Buscar estatísticas de feedback
    async function fetchFeedbackStats() {
        try {
            const response = await fetch('backend/get_feedback_stats.php');
            const data = await response.json();

            if (data.success) {
                const cards = document.querySelectorAll('.cards .card');
                // Atualiza total de feedbacks
                cards[0].querySelector('.number').innerHTML = 
                    `${data.total_feedbacks} <i class="bx bx-message-rounded"></i>`;
                // Atualiza média de estrelas
                cards[1].querySelector('.number').innerHTML = 
                    `${data.media_estrelas} <i class="bx bxs-star" style="color: gold;"></i>`;
            }
        } catch (err) {
            console.error("Erro ao buscar feedbacks:", err);
        }
    }

    // Ao carregar a página, roda o efeito digitando e busca os dados
    window.onload = function() {
        typeWriter();
        fetchFeedbackStats();
    };
</script>

</body>
</html>
