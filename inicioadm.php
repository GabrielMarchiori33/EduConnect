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
    <title>Dashboard Administrativo</title>
    <link rel="stylesheet" href="inicios.css"> 
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" type="img/png" href="img/favicon.png">
</head>
<body>
    <div class="sidebar">
        <div class="logo"><img src="img/logo.png" alt="Logo ASN"></div>
        <ul class="menu">
            <li><a href="inicioadm.php" class="active"><i class="bx bx-home"></i> Início</a></li>
            <li><a href="feedadm.php"><i class="bx bx-message-dots"></i> Feedbacks</a></li>
            <li><a href="comnadm.php"><i class="bx bx-bell"></i> Comunicados</a></li>
            <li><a href="faqadm.php"><i class="bx bx-question-mark"></i> FAQ</a></li>
            <li><a href="welcomeadm.php" class="active"><i class="bx bx-edit"></i>Controle</a></li>
        </ul>
        <div class="bottom-menu">
            <div class="admin"><i class="bx bx-user"></i> Admin</div>
            <div class="logout"><a href="index.html" aria-label="Sair"><i class="bx bx-log-out"></i></a></div>
        </div>
    </div>

    <div class="main">
        <h1 class="admin-title">Olá, admin!</h1> 
        <p id="welcome-text"></p>
        
        <div class="cards admin-cards-layout"> 
            
            <!-- Total de usuários -->
            <div class="card card-left">
                <h3>Total de usuários</h3>
                <p class="number" id="user-count">0 <i class="bx bx-user-plus"></i></p>
            </div>
            
            <!-- Total de feedbacks -->
            <div class="card card-right">
                <h3>Total feedbacks</h3>
                <p class="number" id="feedback-count">0 <i class="bx bx-message-rounded-dots"></i></p>
            </div>

            <!-- Média de estrelas -->
            <div class="card card-bottom">
                <h3>Média estrelas</h3>
                <p class="number">4,7 <i class="bx bxs-star" style="color: gold;"></i></p>
            </div>

            <!-- NOVO CARD: Feedbacks pendentes -->
            <div class="card card-pending">
                <h3>Feedbacks pendentes</h3>
                <p class="number" id="pending-feedbacks">0 <i class="bx bx-time"></i></p>
            </div>
        </div>
    </div>

<script>
    // Texto com efeito digitando
    const text = "Bem-vindo ao seu Dashboard administrativo.";
    const element = document.getElementById("welcome-text");
    let index = 0;

    function typeWriter() {
        if (index < text.length) {
            element.innerHTML += text.charAt(index);
            index++;
            setTimeout(typeWriter, 60);
        }
    }

    // Buscar o número total de usuários cadastrados
    async function fetchTotalUsers() {
        try {
            const response = await fetch('backend/count_users.php');
            const data = await response.json();

            const userCountElement = document.getElementById('user-count');
            if (data.success) {
                userCountElement.innerHTML = `${data.total} <i class="bx bx-user-plus"></i>`;
            } else {
                userCountElement.innerHTML = `Erro <i class="bx bx-error-circle"></i>`;
            }
        } catch (error) {
            document.getElementById('user-count').innerHTML = `Erro <i class="bx bx-error-circle"></i>`;
        }
    }

    // Buscar estatísticas gerais de feedbacks
    async function fetchFeedbackStats() {
        try {
            const response = await fetch('backend/get_feedback_stats.php');
            const data = await response.json();

            if (data.success) {
                document.getElementById('feedback-count').innerHTML =
                    `${data.total_feedbacks} <i class="bx bx-message-rounded-dots"></i>`;
                document.querySelector('.card-bottom .number').innerHTML =
                    `${data.media_estrelas} <i class="bx bxs-star" style="color: gold;"></i>`;
            }
        } catch (err) {
            console.error("Erro ao buscar feedbacks:", err);
        }
    }

    // Buscar feedbacks pendentes
    async function fetchPendingFeedbacks() {
    try {
        const response = await fetch('backend/count_pending_feedbacks.php');
        const text = await response.text(); // pega raw para debug
        console.log('Resposta raw de count_pending_feedbacks.php:', text);

        // tenta parsear JSON
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            document.getElementById('pending-feedbacks').innerHTML = `Erro: resposta inválida`;
            console.error('JSON parse error:', e);
            return;
        }

        const pendingEl = document.getElementById('pending-feedbacks');
        if (data.success) {
            pendingEl.innerHTML = `${data.pendentes} <i class="bx bx-time"></i>`;
        } else {
            pendingEl.innerHTML = `Erro <i class="bx bx-error-circle"></i>`;
            console.error('Erro do backend:', data.error || data);
        }
    } catch (error) {
        document.getElementById('pending-feedbacks').innerHTML = `Erro requisição <i class="bx bx-error-circle"></i>`;
        console.error('Erro fetch:', error);
    }
}

    // Ao carregar a página
    window.onload = function() {
        typeWriter();
        fetchTotalUsers();
        fetchFeedbackStats();
        fetchPendingFeedbacks();
    };
</script>

</body>
</html>
