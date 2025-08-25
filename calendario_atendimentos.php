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

// Consulta para obter o número de atendimentos por dia
$sql = "SELECT DATE(created_at) as date, COUNT(*) as total FROM atendimento GROUP BY DATE(created_at)";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conn));
}

// Formata os dados para a tabela
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'date' => $row['date'],
        'total' => $row['total']
    ];
}

// Fecha a conexão
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário de Atendimentos</title>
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
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
        }
        tr:nth-child(even) {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Atendimentos por Dia</h1>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Número de Atendimentos</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($events)) {
                    foreach ($events as $event) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($event['date']); ?></td>
                            <td><?php echo htmlspecialchars($event['total']); ?></td>
                        </tr>
                <?php }
                } else { ?>
                    <tr>
                        <td colspan="2">Nenhum atendimento registrado.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
