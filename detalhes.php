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

// Consulta SQL para obter os detalhes
$sql = "SELECT id, name, cpf, email, tel, cep, marca, status, defeito, endereco, created_at FROM atendimento WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Registro não encontrado.");
}

$row = mysqli_fetch_assoc($result);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Registro</title>
    <link rel="shortcut icon" href="img/icon.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
        }
        .details-table th, .details-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .details-table th {
            background-color: #f8f9fa;
            text-align: left;
        }
        .details-table tr:nth-child(even) {
            background-color: #f1f1f1;
        }
        .action-buttons a {
            display: inline-block;
            margin-right: 10px;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .action-buttons a.back {
            background-color: #007bff;
            color: #fff;
        }
        .action-buttons a.back:hover {
            background-color: #0056b3;
        }
        .action-buttons a.edit {
            background-color: #28a745;
            color: #fff;
        }
        .action-buttons a.edit:hover {
            background-color: #218838;
        }
        .action-buttons a.delete {
            background-color: #dc3545;
            color: #fff;
        }
        .action-buttons a.delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detalhes do Registro</h1>
        <table class="details-table">
            <tr><th>ID</th><td><?php echo htmlspecialchars($row["id"]); ?></td></tr>
            <tr><th>Nome</th><td><?php echo htmlspecialchars($row["name"]); ?></td></tr>
            <tr><th>CPF</th><td><?php echo htmlspecialchars($row["cpf"]); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($row["email"]); ?></td></tr>
            <tr><th>Celular</th><td><?php echo htmlspecialchars($row["tel"]); ?></td></tr>
            <tr><th>CEP</th><td><?php echo htmlspecialchars($row["cep"]); ?></td></tr>
            <tr><th>Marca</th><td><?php echo htmlspecialchars($row["marca"]); ?></td></tr>
            <tr><th>Status</th><td><?php echo htmlspecialchars($row["status"]); ?></td></tr>
            <tr><th>Defeito</th><td><?php echo htmlspecialchars($row["defeito"]); ?></td></tr>
            <tr><th>Endereço</th><td><?php echo htmlspecialchars($row["endereco"]); ?></td></tr>
            <tr><th>Data e Hora</th><td><?php echo htmlspecialchars($row["created_at"]); ?></td></tr>
        </table>
        <div class="action-buttons">
            <a href="consulta.php" class="back"><i class="fas fa-arrow-left"></i> Voltar</a>
            <a href="editar.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="edit"><i class="fas fa-edit"></i> Editar</a>
            <a href="excluir.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="delete" onclick="return confirm('Tem certeza de que deseja excluir este registro?');"><i class="fas fa-trash"></i> Excluir</a>
        </div>
    </div>
</body>
</html>
