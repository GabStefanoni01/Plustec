<?php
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

// Verifica se os dados foram enviados pelo formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapa os dados recebidos para prevenir SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cpf = mysqli_real_escape_string($conn, $_POST['cpf']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $cep = mysqli_real_escape_string($conn, $_POST['cep']);
    $marca = mysqli_real_escape_string($conn, $_POST['marca']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $defeito = mysqli_real_escape_string($conn, $_POST['defeito']);
    $endereco = mysqli_real_escape_string($conn, $_POST['endereco']); // Adicionado endereco

    // Prepara a consulta SQL para inserção de dados
    $sql = "INSERT INTO atendimento (name, cpf, email, tel, cep, marca, status, defeito, endereco) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepara a declaração
    $stmt = mysqli_prepare($conn, $sql);

    // Verifica se a declaração foi preparada corretamente
    if ($stmt === false) {
        die("Erro na preparação da declaração: " . mysqli_error($conn));
    }

    // Vincula os parâmetros à declaração
    mysqli_stmt_bind_param($stmt, "sssssssss", $name, $cpf, $email, $tel, $cep, $marca, $status, $defeito, $endereco);

    // Executa a declaração
    if (mysqli_stmt_execute($stmt)) {
        // Exibe uma mensagem de sucesso e redireciona após alguns segundos
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Sucesso</title>
            <meta http-equiv="refresh" content="3;url=index.html" />
            <style>
                body {
                    font-family: Arial, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    background-color: #f4f4f4;
                }
                .message {
                    text-align: center;
                    padding: 20px;
                    border: 1px solid #d4edda;
                    border-radius: 5px;
                    background-color: #d4edda;
                    color: #155724;
                }
            </style>
        </head>
        <body>
            <div class="message">
                <h1>Solicitação enviada com sucesso!</h1>
                <p>Em breve entraremos em contato com você. Você será redirecionado para a página inicial.</p>
            </div>
        </body>
        </html>';
    } else {
        echo "Erro ao enviar solicitação: " . mysqli_stmt_error($stmt);
    }

    // Fecha a declaração
    mysqli_stmt_close($stmt);
}

// Fecha a conexão
mysqli_close($conn);
?>
