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

// Obtém o ID do registro a ser editado
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os dados do formulário
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cpf = mysqli_real_escape_string($conn, $_POST['cpf']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $cep = mysqli_real_escape_string($conn, $_POST['cep']);
    $endereco = mysqli_real_escape_string($conn, $_POST['endereco']);
    $marca = mysqli_real_escape_string($conn, $_POST['marca']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $defeito = mysqli_real_escape_string($conn, $_POST['defeito']);

    // Obtém dados anteriores para registrar no histórico
    $sql = "SELECT * FROM atendimento WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $dados_anteriores = mysqli_fetch_assoc($result);
    $dados_anteriores_json = json_encode($dados_anteriores);

    // Atualiza o registro
    $sql = "UPDATE atendimento SET name='$name', cpf='$cpf', email='$email', tel='$tel', cep='$cep', endereco='$endereco', marca='$marca', status='$status', defeito='$defeito' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        // Registra no histórico
        $sql_historico = "INSERT INTO atendimento_historico (atendimento_id, acao, dados_anteriores) VALUES ($id, 'editado', '$dados_anteriores_json')";
        mysqli_query($conn, $sql_historico);

        echo "Registro atualizado com sucesso!";
        header("Location: consulta.php");
        exit();
    } else {
        echo "Erro ao atualizar registro: " . mysqli_error($conn);
    }
}

// Consulta para obter os dados do registro
$sql = "SELECT * FROM atendimento WHERE id = $id";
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
    <link rel="shortcut icon" href="img/icon.png" type="image/x-icon" />
    <title>Editar Atendimento</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            max-width: 800px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #011e41;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: calc(100% - 20px);
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="text"], 
        input[type="email"], 
        input[type="tel"], 
        input[type="date"] {
            width: 100%;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.3s;
            margin-top: 20px;
            display: block;
            width: 100%;
        }
        button:hover {
            background-color: #0056b3;
            transform: scale(1.02);
        }
        button:focus {
            outline: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Atendimento</h1>
        <form method="post">
            <div>
                <label for="name">Nome Completo:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>
            <div>
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" value="<?php echo htmlspecialchars($row['cpf']); ?>" required>
            </div>
            <div>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            </div>
            <div>
                <label for="tel">Celular:</label>
                <input type="tel" id="tel" name="tel" value="<?php echo htmlspecialchars($row['tel']); ?>" required>
            </div>
            <div>
                <label for="cep">CEP:</label>
                <input type="text" id="cep" name="cep" value="<?php echo htmlspecialchars($row['cep']); ?>" required>
            </div>
            <div>
                <label for="endereco">Endereço:</label>
                <input type="text" id="endereco" name="endereco" value="<?php echo htmlspecialchars($row['endereco']); ?>" required>
            </div>
            <div>
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?php echo htmlspecialchars($row['marca']); ?>" required>
            </div>
            <div>
                <label for="status">Status:</label>
                <input type="text" id="status" name="status" value="<?php echo htmlspecialchars($row['status']); ?>" required>
            </div>
            <div>
                <label for="defeito">Defeito:</label>
                <input type="text" id="defeito" name="defeito" value="<?php echo htmlspecialchars($row['defeito']); ?>" required>
            </div>
            <button type="submit">Atualizar</button>
        </form>
    </div>
</body>
</html>
