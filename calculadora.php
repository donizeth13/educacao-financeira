<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Financeira</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header class="site-header">
        <div class="site-brand">
            <a href="calculadora.php">Finanças Fáceis</a>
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
            <a href="dashboard.php" class="button-secondary">Voltar</a>
        </div>
    </header>

    <section class="panel calculator-panel">
        <header class="page-header">
            <div>
                <h2>Calculadora Financeira</h2>
                <p class="page-description">Descubra seu saldo mensal com base na renda e nos gastos. Ideal para planejar seu orçamento.</p>
            </div>
            <div class="header-controls">
                <span class="status-badge">🧮</span>
            </div>
        </header>

        <form method="POST">
            <div class="form-group">
                <label for="renda">Renda Mensal</label>
                <input type="number" id="renda" name="renda" placeholder="Digite sua renda" required>
            </div>
            <div class="form-group">
                <label for="gastos">Gastos Mensais</label>
                <input type="number" id="gastos" name="gastos" placeholder="Digite seus gastos" required>
            </div>
            <button type="submit" name="calcular" class="button-primary">Calcular</button>
        </form>

<?php
if(isset($_POST['calcular'])){

    $renda = floatval($_POST['renda']);
    $gastos = floatval($_POST['gastos']);

    $saldo = $renda - $gastos;

    echo "<div class='resultado'>";
    echo "<h3>Resultado Financeiro</h3>";
    echo "<p><strong>Renda:</strong> R$ " . number_format($renda, 2, ',', '.') . "</p>";
    echo "<p><strong>Gastos:</strong> R$ " . number_format($gastos, 2, ',', '.') . "</p>";
    echo "<p><strong>Saldo:</strong> R$ " . number_format($saldo, 2, ',', '.') . "</p>";

    if($saldo > 0){
        echo "<p class='positivo'>Parabéns! Você economizou dinheiro.</p>";
    } else {
        echo "<p class='negativo'>Atenção! Seus gastos estão maiores que sua renda.</p>";
    }

    echo "</div>";
}
?>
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