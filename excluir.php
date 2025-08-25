<?php
session_start();

// Verifica se o usuário está logado e é admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Verifica se o ID foi passado na URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

// Dados de conexão com o banco de dados
$servername = "mysql246.umbler.com";
$database = "atendimento5";
$username = "plustec5";
$password = "electrolux2024";

// Cria a conexão
$conn = mysqli_connect($servername, $username, $password, $database);

// Verifica a conexão
if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

// Consulta SQL para excluir o registro
$sql = "DELETE FROM atendimento WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
$success = mysqli_stmt_execute($stmt);

mysqli_close($conn);

if ($success) {
    header("Location: consulta.php?message=Registro excluído com sucesso.");
} else {
    die("Erro ao excluir o registro.");
}
?>
