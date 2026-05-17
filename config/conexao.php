<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'sql301.infinityfree.com';
$user = 'if0_41903870';
$password = 'Pri675142';
$dbname = 'if0_41903870_P03';

$conexao = mysqli_connect($host, $user, $password, $dbname);

if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

?>
