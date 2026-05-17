<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

$nome = isset($_SESSION["nome"]) ? htmlspecialchars($_SESSION["nome"], ENT_QUOTES, "UTF-8") : "Usuário";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="site-brand">
            <a href="dashboard.php">Finanças Fáceis</a>
        </div>
        <div class="header-controls">
            <span class="status-badge">Conectado</span>
            <a href="logout.php" class="button-secondary">Sair</a>
        </div>
    </header>

    <main class="container dashboard">
        <header class="dashboard-header">
            <div class="dashboard-title">
                <span class="subtitle">Olá, <?php echo $nome; ?></span>
                <h1>Bem-vindo ao seu painel</h1>
            </div>
            <div class="header-controls">
                <span class="status-badge">Conectado</span>
            </div>
        </header>

        <div class="hero">
            <div class="hero-text">
                <p class="intro">Use as opções abaixo para controlar suas metas financeiras e fazer cálculos rápidos.</p>
                <p class="hero-note">Acesse seus objetivos e veja o caminho para uma vida financeira mais organizada.</p>
            </div>
        </div>

        <div class="cards">
            <a class="card" href="metas.php">
                <span class="card-icon">📌</span>
                <h2>Minhas metas</h2>
                <p>Organize e acompanhe suas metas de economia e investimentos.</p>
            </a>
            <a class="card" href="metas_salvas.php">
                <span class="card-icon">💾</span>
                <h2>Metas salvas</h2>
                <p>Veja suas metas já registradas e edite quando precisar.</p>
            </a>
            <a class="card" href="calculadora.php">
                <span class="card-icon">🧮</span>
                <h2>Calculadora</h2>
                <p>Calcule prazos, valor futuro e orçamento com facilidade.</p>
            </a>
            <a class="card card-logout" href="logout.php">
                <span class="card-icon">🚪</span>
                <h2>Sair</h2>
                <p>Encerrar sua sessão com segurança.</p>
            </a>
        </div>
    </main>

</body>
</html>
