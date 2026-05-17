<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include('config/conexao.php');

if(!isset($_SESSION['id'])){
    header('Location: login.php');
    exit();
}

$usuario_id = $_SESSION['id'];

if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $sql_delete = "DELETE FROM metas WHERE id = ? AND usuario_id = ?";
    $stmt_delete = mysqli_prepare($conexao, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "ii", $delete_id, $usuario_id);
    mysqli_stmt_execute($stmt_delete);
    mysqli_stmt_close($stmt_delete);
    header('Location: metas_salvas.php?deleted=1');
    exit();
}

$message = "";
if(isset($_GET['deleted'])){
    $message = "Meta excluída com sucesso!";
}

$sql_list = "SELECT id, nome_meta, valor_meta, valor_atual, prazo FROM metas WHERE usuario_id = ?";
$stmt_list = mysqli_prepare($conexao, $sql_list);
mysqli_stmt_bind_param($stmt_list, "i", $usuario_id);
mysqli_stmt_execute($stmt_list);
mysqli_stmt_bind_result($stmt_list, $lid, $lnome_meta, $lvalor_meta, $lvalor_atual, $lprazo);
$metas_lista = [];
while(mysqli_stmt_fetch($stmt_list)){
    $metas_lista[] = [
        'id' => $lid,
        'nome_meta' => $lnome_meta,
        'valor_meta' => $lvalor_meta,
        'valor_atual' => $lvalor_atual,
        'prazo' => $lprazo,
    ];
}
mysqli_stmt_close($stmt_list);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Metas Salvas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <header class="page-header">
        <div>
            <h2>Minhas Metas Salvas</h2>
            <p class="page-description">Veja suas metas registradas, edite ou exclua com facilidade.</p>
        </div>
        <div class="header-controls">
            <button type="button" id="theme-toggle" class="theme-control" title="Alternar tema">
                <span class="theme-icon">🌙</span>
                <span class="theme-text">Tema</span>
            </button>
            <button type="button" id="contrast-toggle" class="theme-control" title="Alternar alto contraste">
                <span class="theme-icon">⚡</span>
                <span class="theme-text">Contraste</span>
            </button>
            <span class="status-badge">Minhas Metas</span>
        </div>
    </header>

    <?php if($message): ?>
        <div class="message success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <section class="panel list-section">
    <?php
    if(count($metas_lista) > 0){
        foreach($metas_lista as $row){
            echo "<div class=\"meta-item\">";
            echo "<strong>" . htmlspecialchars($row['nome_meta']) . "</strong>";
            echo "<div class=\"meta-details\">";
            echo "<span>Meta: R$ " . number_format((float) $row['valor_meta'], 2, ',', '.') . "</span>";
            echo "<span>Atual: R$ " . number_format((float) $row['valor_atual'], 2, ',', '.') . "</span>";
            echo "<span>Prazo: " . date('d/m/Y', strtotime($row['prazo'])) . "</span>";
            echo "</div>";
            echo "<div class=\"meta-actions\"><a href=\"metas.php?edit=" . $row['id'] . "\">Editar</a> | <a href=\"metas_salvas.php?delete=" . $row['id'] . "\" onclick=\"return confirm('Excluir esta meta?');\">Excluir</a></div>";
            echo "</div>";
        }
    } else {
        echo "<p>Nenhuma meta salva ainda.</p>";
    }
    ?>
    </section>

    <div class="footer-links">
        <a href="metas.php" class="link-button">Adicionar nova meta</a>
        <a href="dashboard.php" class="link-button">Voltar ao painel</a>
    </div>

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
