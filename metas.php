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

$meta = "";
$valor_meta = "";
$valor_atual = "";
$prazo = "";
$edit_id = null;
$message = "";
if(isset($_GET['success'])){
    $message = 'Meta salva com sucesso!';
} elseif(isset($_GET['updated'])){
    $message = 'Meta atualizada com sucesso!';
}

if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $sql_edit = "SELECT id, nome_meta, valor_meta, valor_atual, prazo FROM metas WHERE id = ? AND usuario_id = ?";
    $stmt_edit = mysqli_prepare($conexao, $sql_edit);
    mysqli_stmt_bind_param($stmt_edit, "ii", $edit_id, $usuario_id);
    mysqli_stmt_execute($stmt_edit);
    mysqli_stmt_bind_result($stmt_edit, $eid, $enome_meta, $evalor_meta, $evalor_atual, $eprazo);
    if(mysqli_stmt_fetch($stmt_edit)){
        $meta = $enome_meta;
        $valor_meta = number_format((float) $evalor_meta, 2, ',', '.');
        $valor_atual = number_format((float) $evalor_atual, 2, ',', '.');
        $prazo = $eprazo;
    } else {
        $edit_id = null;
    }
    mysqli_stmt_close($stmt_edit);
}

if(isset($_POST['salvar'])){

    $meta = $_POST['meta'];
    $valor_meta = $_POST['valor_meta'];
    $valor_atual = $_POST['valor_atual'];
    $prazo_raw = trim($_POST['prazo']);
    $edit_id = isset($_POST['meta_id']) ? intval($_POST['meta_id']) : null;

    $valor_meta = str_replace(['.', ','], ['', '.'], $valor_meta);
    $valor_atual = str_replace(['.', ','], ['', '.'], $valor_atual);

    $valor_meta = floatval($valor_meta);
    $valor_atual = floatval($valor_atual);

    if(strpos($prazo_raw, '/') !== false){
        $parts = explode('/', $prazo_raw);
        if(count($parts) === 3){
            $prazo = sprintf('%04d-%02d-%02d', intval($parts[2]), intval($parts[1]), intval($parts[0]));
        } else {
            $prazo = '';
        }
    } else {
        $prazo = $prazo_raw;
    }

    $date = DateTime::createFromFormat('Y-m-d', $prazo);
    if(!$date || $date->format('Y-m-d') !== $prazo){
        $message = 'Formato de data inválido. Use dd/mm/aaaa ou yyyy-mm-dd.';
    } else {
        $prazo = $date->format('Y-m-d');
    }

    if(empty($message)){
        $stmt = false;
        if($edit_id){
            $sql = "UPDATE metas SET nome_meta = ?, valor_meta = ?, valor_atual = ?, prazo = ? WHERE id = ? AND usuario_id = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            if($stmt){
                mysqli_stmt_bind_param($stmt, "sddsii", $meta, $valor_meta, $valor_atual, $prazo, $edit_id, $usuario_id);
            } else {
                $message = "Erro na preparação da consulta: " . mysqli_error($conexao);
            }
        } else {
            $sql = "INSERT INTO metas(usuario_id,nome_meta,valor_meta,valor_atual,prazo) VALUES(?,?,?,?,?)";
            $stmt = mysqli_prepare($conexao, $sql);
            if($stmt){
                mysqli_stmt_bind_param($stmt, "isdds", $usuario_id, $meta, $valor_meta, $valor_atual, $prazo);
            } else {
                $message = "Erro na preparação da consulta: " . mysqli_error($conexao);
            }
        }

        if($stmt && mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            if($edit_id){
                header('Location: metas.php?updated=1');
                exit();
            } else {
                header('Location: metas.php?success=1');
                exit();
            }
        } elseif($stmt) {
            $message = "Erro ao salvar meta: " . mysqli_error($conexao);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Metas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <header class="site-header">
        <div class="site-brand">
            <a href="metas.php">Finanças Fáceis</a>
        </div>
        <div class="header-controls">
            <a href="dashboard.php" class="button-secondary">Voltar</a>
            <span class="status-badge">Painel de Metas</span>
        </div>
    </header>

<?php if($message): ?>
    <div class="message <?php echo strpos($message, 'Erro') === 0 ? 'error' : 'success'; ?>"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<header class="page-header">
    <div>
        <h2>Adicionar Metas Financeiras</h2>
        <p class="page-description">Registre sua meta, acompanhe o progresso e mantenha o foco no prazo certo.</p>
    </div>
</header>

<div class="metas-container">
    <section class="panel">
        <h3><?php echo $edit_id ? 'Editar Meta' : 'Nova Meta'; ?></h3>
        <form method="POST">

            <input type="text" name="meta" placeholder="Nome da Meta" value="<?php echo htmlspecialchars($meta); ?>" required>
            <input type="text" name="valor_meta" placeholder="Valor da Meta (ex: 300.000,00)" value="<?php echo htmlspecialchars($valor_meta); ?>" required>
            <input type="text" name="valor_atual" placeholder="Quanto já possui (ex: 20.000,00)" value="<?php echo htmlspecialchars($valor_atual); ?>" required>
            <input type="text" name="prazo" placeholder="dd/mm/aaaa" value="<?php echo htmlspecialchars($prazo); ?>" required>
            <?php if($edit_id): ?>
                <input type="hidden" name="meta_id" value="<?php echo $edit_id; ?>">
            <?php endif; ?>

            <button type="submit" name="salvar" class="button-primary"><?php echo $edit_id ? 'Atualizar Meta' : 'Salvar Meta'; ?></button>

        </form>
    </section>

    <section class="panel list-section">
        <h3>Suas Metas Salvas</h3>
        <?php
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
        if(count($metas_lista) > 0){
            foreach($metas_lista as $row){
                $id = $row['id'];
                echo "<div class=\"meta-item\">";
                echo "<strong>" . htmlspecialchars($row['nome_meta']) . "</strong>";
                echo "<div class=\"meta-details\">";
                echo "<span>Meta: R$ " . number_format((float) $row['valor_meta'], 2, ',', '.') . "</span>";
                echo "<span>Atual: R$ " . number_format((float) $row['valor_atual'], 2, ',', '.') . "</span>";
                echo "<span>Prazo: " . date('d/m/Y', strtotime($row['prazo'])) . "</span>";
                echo "</div>";
                echo "<div class=\"meta-actions\"><a href=\"metas.php?edit=" . $id . "\">Editar</a> | <a href=\"metas_salvas.php?delete=" . $id . "\">Excluir</a></div>";
                echo "</div>";
            }
        } else {
            echo "<p>Nenhuma meta salva ainda.</p>";
        }
        ?>

</section>
</div>
</div>

</body>
</html>