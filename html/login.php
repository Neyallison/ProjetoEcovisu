<?php
session_start();

// arquivos de configuração e conexão
include('classes/config.php');
include('classes/mysql.php');

// Conecta ao banco de dados 
$pdo = MySql::conecter();

// Receber os dados do formulário
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Validação básica
if (empty($email) || empty($senha)) {
    die("Por favor, preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido.");
}

// Consulta ao banco
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$stmt->bindParam(':email', $email);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se o usuário existe e se a senha está correta
if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    header("Location: dashboard.php"); // Redireciona ao painel
    exit;
} else {
 
    $_SESSION['erro_login'] = "E-mail ou senha inválidos.";
    header("Location: index.php");
    exit;
}
?>
