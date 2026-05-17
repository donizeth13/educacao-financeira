<?php
session_start();
include('config/conexao.php');

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";

    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc($resultado);

        if(password_verify($senha, $usuario['senha'])){

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header('Location: dashboard.php');
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header class="site-header">
        <div class="site-brand">
            <a href="login.php">Finanças Fáceis</a>
        </div>
        <div class="header-controls theme-controls">
            <button type="button" id="theme-toggle" class="theme-control" title="Alternar tema">
                <span class="theme-icon">🌙</span>
                <span class="theme-text">Tema</span>
            </button>
            <button type="button" id="contrast-toggle" class="theme-control" title="Alternar alto contraste">
                <span class="theme-icon">⚡</span>
                <span class="theme-text">Contraste</span>
            </button>
        </div>
    </header>

    <section class="panel login-card">
        <form class="login-form" method="POST">
            <h2>Login</h2>
            <p>Entre para acessar seu painel financeiro e suas metas.</p>

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>

            <button type="submit" name="login" class="button-primary">Entrar</button>

            <div class="login-links">
                <a href="cadastro.php">Criar conta</a>
            </div>
        </form>
        </section>
    </div>

    <script>
        // Função para alternar tema escuro/claro
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.querySelector('#theme-toggle .theme-icon');
            const themeText = document.querySelector('#theme-toggle .theme-text');

            if (body.classList.contains('dark-theme')) {
                body.classList.remove('dark-theme');
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Tema';
                localStorage.setItem('theme', 'light');
            } else {
                body.classList.add('dark-theme');
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Claro';
                localStorage.setItem('theme', 'dark');
            }
        }

        // Função para alternar alto contraste
        function toggleContrast() {
            const body = document.body;
            const contrastIcon = document.querySelector('#contrast-toggle .theme-icon');
            const contrastText = document.querySelector('#contrast-toggle .theme-text');

            if (body.classList.contains('high-contrast')) {
                body.classList.remove('high-contrast');
                contrastIcon.textContent = '⚡';
                contrastText.textContent = 'Contraste';
                localStorage.setItem('contrast', 'normal');
            } else {
                body.classList.add('high-contrast');
                contrastIcon.textContent = '⚪';
                contrastText.textContent = 'Normal';
                localStorage.setItem('contrast', 'high');
            }
        }

        // Carregar preferências salvas
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme');
            const savedContrast = localStorage.getItem('contrast');

            if (savedTheme === 'dark') {
                document.body.classList.add('dark-theme');
                document.querySelector('#theme-toggle .theme-icon').textContent = '☀️';
                document.querySelector('#theme-toggle .theme-text').textContent = 'Claro';
            }

            if (savedContrast === 'high') {
                document.body.classList.add('high-contrast');
                document.querySelector('#contrast-toggle .theme-icon').textContent = '⚪';
                document.querySelector('#contrast-toggle .theme-text').textContent = 'Normal';
            }

            // Adicionar event listeners
            document.getElementById('theme-toggle').addEventListener('click', toggleTheme);
            document.getElementById('contrast-toggle').addEventListener('click', toggleContrast);
        });
    </script>
</body>
</html>