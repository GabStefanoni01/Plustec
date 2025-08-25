<?php
session_start();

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

// Verifica se os dados foram enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = mysqli_real_escape_string($conn, $_POST['username']);
    $input_password = mysqli_real_escape_string($conn, $_POST['password']);

    // Consulta para encontrar o usuário admin
    $sql = "SELECT username, password, role FROM usuarios WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $input_username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifica a senha
        if ($input_password === $user['password']) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // Armazena o papel do usuário
            header("Location: consulta.php"); // Redireciona para a página de consulta
            exit();
        } else {
            echo "Credenciais inválidas.";
        }
    } else {
        echo "Usuário não encontrado.";
    }

    // Fecha a declaração e a conexão
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    header("Location: login.php");
    exit();
}
?>
