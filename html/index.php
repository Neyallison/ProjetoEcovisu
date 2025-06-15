

<?php

include('classes/config.php');
include('classes/mysql.php');

MySql::conecter();
            
require_once('classes/Form.php');
 // Certifique-se de que esse arquivo existe com as funções alert() e cadastrar()
if (isset($_POST['acao']) && $_POST['form'] == 'f_form') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if ($nome == '') {
        Form::alert('erro', 'O nome ficou vazio!');
    } elseif ($email == '') {
        Form::alert('erro', 'O E-mail ficou vazio!');
    } elseif ($senha == '') {
        Form::alert('erro', 'A Senha ficou vazia!');
    } else {
        Form::cadastrar($nome, $email, $senha);
        Form::alert('sucesso', 'Usuário ' . $nome . ' cadastrado com sucesso!');
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Coleta Seletiva</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="container">
        <div class="info-box">
            <p>A ***** é um site de gerenciamento e análise de dados de resíduos sólidos especialmente em relação à coleta seletiva.</p>
        </div>

        <div class="login-box">
            <!-- Espaço reservado para a LOGO -->
            <div class="logo-placeholder"></div>

            <form method="post" action="login.php">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

               

                <div class="botoes">
                    <button type="submit">Entrar</button>
                     <a href="cadastrar.html" class="btn-cadastrar">Cadastrar</a>
                </div>
            </form>

            <div class="contato">
                <p>Central de Atendimento<br>
                (85) 3101-7801 / 4541 / 3847<br>
                atendimento@seplag.ce.gov.br</p>
            </div>
        </div>
    </div>

    <!-- Espaço reservado para os ícones na parte inferior -->
    <div class="icones-rodape">
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
    </div>
</body>
</html>