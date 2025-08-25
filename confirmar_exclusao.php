<?php
session_start();

// Verifica se o usuário está logado e é admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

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

// Obtém o ID do registro a ser excluído
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consulta para obter os dados do registro
$sql = "SELECT name FROM atendimento WHERE id = $id";
$result = mysqli_query($conn, $sql);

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Confirmar Exclusão</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .confirmation-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .confirmation-box h1 {
            margin-top: 0;
            color: #dc3545;
        }
        .confirmation-box p {
            margin: 20px 0;
        }
        .confirmation-box button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin: 0 10px;
            transition: background-color 0.3s;
        }
        .confirmation-box button:hover {
            background-color: #0056b3;
        }
        .confirmation-box .btn-danger {
            background-color: #dc3545;
        }
        .confirmation-box .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="confirmation-box">
        <h1>Confirmar Exclusão</h1>
        <p>Você tem certeza que deseja excluir o registro de "<?php echo htmlspecialchars($row['name']); ?>"?</p>
        <form method="post" action="excluir.php?id=<?php echo $id; ?>">
            <button type="submit" class="btn-danger">Excluir</button>
            <a href="consulta.php" style="text-decoration: none;">
                <button type="button">Cancelar</button>
            </a>
        </form>
    </div>
</body>
</html>
