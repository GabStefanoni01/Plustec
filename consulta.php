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

// Paginação
$results_per_page = 10; // Número de resultados por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $results_per_page;

// Ordenação
$sort_column = isset($_GET['sort']) ? mysqli_real_escape_string($conn, $_GET['sort']) : 'id';
$sort_direction = isset($_GET['direction']) ? mysqli_real_escape_string($conn, $_GET['direction']) : 'ASC';
$valid_columns = ['id', 'name'];

// Valida a coluna de ordenação
if (!in_array($sort_column, $valid_columns)) {
    $sort_column = 'id';
}

// Valida a direção de ordenação
if ($sort_direction !== 'ASC' && $sort_direction !== 'DESC') {
    $sort_direction = 'ASC';
}

// Consulta para obter o total de resultados
$total_sql = "SELECT COUNT(*) as total FROM atendimento";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_results = $total_row['total'];
$total_pages = ceil($total_results / $results_per_page);

// Consulta SQL com limitação, deslocamento e ordenação
$sql = "SELECT id, name, created_at FROM atendimento ORDER BY $sort_column $sort_direction LIMIT $offset, $results_per_page";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conn));
}

// Função para verificar se o selo 'Novo' deve ser exibido
function isNewBadgeVisible($created_at) {
    $current_time = new DateTime();
    $created_time = new DateTime($created_at);
    $interval = $current_time->diff($created_time);
    return $interval->h < 2 && $interval->days == 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Dados</title>
    <link rel="shortcut icon" href="img/icon.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
    <style>
      body {
    font-family: Arial, sans-serif;
    background-image: url('img/jpg (2).jpg');
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    background-color: rgba(255, 255, 255, 0.6);
    padding: 2em;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 80%;
    margin: 20px auto;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

.header-actions {
    text-align: right;
    margin-bottom: 20px;
}

.header-actions a {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 4px;
    color: #fff;
    text-decoration: none;
    background-color: #28a745;
    margin-left: 10px;
}

.header-actions a:hover {
    background-color: #218838;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 16px;
    text-align: left;
    background-color: rgba(255, 255, 255, 0.7);
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: rgba(248, 249, 250, 0.7);
    cursor: pointer;
}

th.sorted-asc::after {
    content: " ↑";
}

th.sorted-desc::after {
    content: " ↓";
}

tr:nth-child(even) {
    background-color: rgba(241, 241, 241, 0.7);
}

.action-buttons a {
    display: inline-block;
    margin-right: 10px;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 14px;
    color: #fff;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

.action-buttons a.view {
    background-color: #007bff;
}

.action-buttons a.view:hover {
    background-color: #0056b3;
}

.pagination {
    text-align: center;
    margin-top: 20px;
}

.pagination a {
    display: inline-block;
    padding: 10px 15px;
    margin: 0 5px;
    border-radius: 4px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
}

.pagination a:hover {
    background-color: #0056b3;
}

.pagination .current {
    background-color: #0056b3;
    color: #fff;
    cursor: default;
}

.new-badge {
    display: inline-block;
    padding: 4px 8px;
    font-size: 12px;
    color: #fff;
    background-color: #dc3545;
    border-radius: 4px;
    margin-left: 10px;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}

.modal-content {
    background-color: #fefefe;
    margin: 15% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover, .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

#loading {
    display: none;
    text-align: center;
    font-size: 18px;
}

/* Dark Mode */
body.dark-mode {
    background-color: #333;
    color: #fff;
}

table.dark-mode {
    background-color: rgba(255, 255, 255, 0.1);
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Consulta de Dados</h1>
        <div id="loading">Carregando dados, por favor aguarde...</div>
        <div class="header-actions">
            <button id="theme-toggle">Modo Escuro</button>
            <a href="logout.php">Sair</a>
            <a href="exportar.php">Exportar para EXCEL</a>
            <a href="javascript:void(0);" onclick="exportTableToPDF()">Exportar para PDF</a>
            <a href="historico.php">Histórico de Atendimentos</a>
            <a href="calendario_atendimentos.php">Atendimentos Diários</a>
        </div>
        <input type="text" id="search" placeholder="Buscar por nome ou ID">

        <?php
        if (mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr>";
            echo "<th><a href='?sort=id&direction=" . ($sort_direction == 'ASC' ? 'DESC' : 'ASC') . "' class='" . ($sort_column == 'id' ? "sorted-$sort_direction" : "") . "'>ID</a></th>";
            echo "<th><a href='?sort=name&direction=" . ($sort_direction == 'ASC' ? 'DESC' : 'ASC') . "' class='" . ($sort_column == 'name' ? "sorted-$sort_direction" : "") . "'>Nome</a></th>";
            echo "<th>Ações</th>";
            echo "</tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["name"]);
                if (isNewBadgeVisible($row['created_at'])) {
                    echo " <span class='new-badge'>Novo</span>";
                }
                echo "</td>";
                echo "<td class='action-buttons'>
                        <a href='detalhes.php?id=" . $row["id"] . "' class='view'>Ver Detalhes</a>
                        <a href='javascript:void(0);' class='delete' data-id='" . $row["id"] . "'>Excluir</a>
                      </td>";
                echo "</tr>";
            }
            echo "</table>";

            // Paginação
            echo "<div class='pagination'>";
            for ($i = 1; $i <= $total_pages; $i++) {
                echo "<a href='?page=$i&sort=$sort_column&direction=$sort_direction'" . ($i == $page ? " class='current'" : "") . ">$i</a>";
            }
            echo "</div>";
        } else {
            echo "<p>Nenhum resultado encontrado.</p>";
        }

        // Fechar a conexão com o banco de dados
        mysqli_close($conn);
        ?>
    </div>

    <!-- Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="modal-text">Carregando...</p>
            <button id="confirm-delete">Excluir</button>
        </div>
    </div>

    <script>
        // Alternar tema claro/escuro
        document.getElementById('theme-toggle').addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            this.textContent = document.body.classList.contains('dark-mode') ? 'Modo Claro' : 'Modo Escuro';
        });

        // Pesquisa dinâmica
        document.getElementById('search').addEventListener('keyup', function () {
            const filter = this.value.toUpperCase();
            const rows = document.querySelectorAll('table tr:not(:first-child)');
            
            rows.forEach(row => {
                const columns = row.getElementsByTagName('td');
                const id = columns[0].innerText.toUpperCase();
                const name = columns[1].innerText.toUpperCase();
                
                if (id.indexOf(filter) > -1 || name.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Modal para visualização
        document.querySelectorAll('.view').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                const url = this.href;
                fetch(url)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('modal-text').innerHTML = data;
                        document.getElementById('myModal').style.display = "block";
                    });
            });
        });

        // Modal para exclusão
        let deleteId = null;

        document.querySelectorAll('.delete').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                deleteId = this.getAttribute('data-id');
                document.getElementById('modal-text').innerHTML = 'Tem certeza que deseja excluir este registro?';
                document.getElementById('myModal').style.display = "block";
            });
        });

        document.getElementById('confirm-delete').addEventListener('click', function () {
            if (deleteId) {
                fetch(`delete.php?id=${deleteId}`, { method: 'GET' })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            alert('Erro ao excluir o registro.');
                        }
                    });
            }
        });

        document.querySelector('.close').addEventListener('click', function () {
            document.getElementById('myModal').style.display = "none";
        });

        // Exportar para PDF
        function exportTableToPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            doc.text("Consulta de Dados", 10, 10);
            doc.autoTable({ html: 'table' });
            
            doc.save('consulta_dados.pdf');
        }

        // Exibir indicador de carregamento
        document.addEventListener("DOMContentLoaded", function () {
            const table = document.querySelector('table');
            const loading = document.getElementById('loading');
            
            loading.style.display = 'block'; // Mostra o loading ao iniciar o carregamento

            window.addEventListener('load', () => {
                loading.style.display = 'none'; // Esconde o loading após o carregamento da página
                table.style.display = 'table';  // Exibe a tabela
            });
        });
    </script>
</body>
</html>
