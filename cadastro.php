<?php
include('config/conexao.php');

if(isset($_POST['cadastrar'])){

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $idade = $_POST['idade'];

    $sql = "INSERT INTO usuarios(nome,email,senha,idade)
            VALUES('$nome','$email','$senha','$idade')";

    mysqli_query($conexao, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header class="site-header">
        <div class="site-brand">
            <a href="cadastro.php">Finanças Fáceis</a>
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

    <section class="panel auth-card">
        <header class="page-header">
            <div>
                <h2>Cadastro de Aluno</h2>
                <p class="page-description">Crie sua conta e comece a organizar suas metas financeiras com facilidade.</p>
            </div>
        </header>

        <form class="auth-form" method="POST">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Nome" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Senha" required>
            </div>
            <div class="form-group">
                <label for="idade">Idade</label>
                <input type="number" id="idade" name="idade" placeholder="Idade" required>
            </div>

            <button type="submit" name="cadastrar" class="button-primary">Cadastrar</button>

            <div class="login-links">
                <a href="login.php">Já possui conta?</a>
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