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

// Configurações de paginação
$limit = 20; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filtros de pesquisa
$search_id = isset($_GET['search_id']) ? mysqli_real_escape_string($conn, $_GET['search_id']) : '';
$search_action = isset($_GET['search_action']) ? mysqli_real_escape_string($conn, $_GET['search_action']) : '';
$search_date = isset($_GET['search_date']) ? mysqli_real_escape_string($conn, $_GET['search_date']) : '';

// Consulta SQL para obter o histórico com filtros e paginação
$sql = "SELECT atendimento_id, acao, dados_anteriores, data_hora 
        FROM atendimento_historico 
        WHERE atendimento_id LIKE '%$search_id%' 
        AND acao LIKE '%$search_action%' 
        AND DATE(data_hora) LIKE '%$search_date%' 
        ORDER BY data_hora DESC 
        LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conn));
}

// Consulta para contar o total de registros
$sql_count = "SELECT COUNT(*) AS total 
              FROM atendimento_historico 
              WHERE atendimento_id LIKE '%$search_id%' 
              AND acao LIKE '%$search_action%' 
              AND DATE(data_hora) LIKE '%$search_date%'";
$result_count = mysqli_query($conn, $sql_count);
$total_records = mysqli_fetch_assoc($result_count)['total'];
$total_pages = ceil($total_records / $limit);

// Fecha a conexão
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Atendimentos</title>
    <link rel="shortcut icon" href="img/icon.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .header-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
        .header-actions a {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 10px;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .header-actions a:hover {
            background-color: #0056b3;
        }
        .filters {
            margin-bottom: 20px;
        }
        .filters form {
            display: flex;
            flex-wrap: wrap;
        }
        .filters input, .filters select {
            margin-right: 10px;
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        .filters button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .filters button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            color: #333;
        }
        th, td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .dados-anteriores {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px 0;
            padding: 10px;
        }
        .dados-anteriores table {
            width: 100%;
            border-collapse: collapse;
        }
        .dados-anteriores th {
            background-color: #e9ecef;
            font-weight: normal;
        }
        .dados-anteriores td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
        }
        .dados-anteriores tr:nth-child(even) {
            background-color: #f1f1f1;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            background-color: #007bff;
            color: #fff;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
        }
        .pagination a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Histórico de Atendimentos</h1>
        <div class="header-actions">
            <a href="consulta.php">Voltar para Consulta</a>
            <a href="logout.php">Sair</a>
        </div>

        <!-- Filtros de Pesquisa -->
        <div class="filters">
            <form method="get">
                <input type="text" name="search_id" placeholder="ID Atendimento" value="<?php echo htmlspecialchars($search_id); ?>">
                <input type="text" name="search_action" placeholder="Ação" value="<?php echo htmlspecialchars($search_action); ?>">
                <input type="text" name="search_defeito" placeholder="Defeito" value="<?php echo htmlspecialchars($search_defeito); ?>"> <!-- Remover se não usado -->
                <input type="date" name="search_date" placeholder="Data" value="<?php echo htmlspecialchars($search_date); ?>">
                <button type="submit">Pesquisar</button>
            </form>
        </div>

        <!-- Tabela de Dados -->
        <?php
        if (mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr><th>ID Atendimento</th><th>Ação</th><th>Dados Anteriores</th><th>Data e Hora</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                $dados_anteriores = json_decode($row["dados_anteriores"], true);
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["atendimento_id"]) . "</td>";
                echo "<td>" . htmlspecialchars(ucfirst($row["acao"])) . "</td>";
                // Remover a linha abaixo se 'defeito' não for necessário
                // echo "<td>" . htmlspecialchars($row["defeito"]) . "</td>"; 
                echo "<td class='dados-anteriores'>";
                
                if (!empty($dados_anteriores)) {
                    echo "<table>";
                    echo "<tr><th>Campo</th><th>Valor</th></tr>";
                    
                    foreach ($dados_anteriores as $campo => $valor) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($campo) . "</td>";
                        echo "<td>" . htmlspecialchars($valor) . "</td>";
                        echo "</tr>";
                    }
                    
                    echo "</table>";
                } else {
                    echo "Nenhum dado disponível.";
                }

                echo "</td>";
                echo "<td>" . htmlspecialchars($row["data_hora"]) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Nenhum registro de histórico encontrado.</p>";
        }
        ?>

        <!-- Paginação -->
        <div class="pagination">
            <?php
            if ($page > 1) {
                echo "<a href=\"?page=" . ($page - 1) . "&search_id=" . urlencode($search_id) . "&search_action=" . urlencode($search_action) . "&search_defeito=" . urlencode($search_defeito) . "&search_date=" . urlencode($search_date) . "\">&laquo; Anterior</a>";
            }
            if ($page < $total_pages) {
                echo "<a href=\"?page=" . ($page + 1) . "&search_id=" . urlencode($search_id) . "&search_action=" . urlencode($search_action) . "&search_defeito=" . urlencode($search_defeito) . "&search_date=" . urlencode($search_date) . "\">Próximo &raquo;</a>";
            }
            ?>
        </div>
    </div>
</body>
</html>
