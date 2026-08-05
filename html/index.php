<?php session_start(); ?>

<?php

//include('classes/config.php');
// include('classes/mysql.php');

//MySql::conecter();
            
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
    <title>Sistema de Gestão Ambiental</title>
    <link rel="stylesheet" href="form.css">
     <link rel="icon" type="image/x-icon" href="/img/ecoartia.webp">
</head>
<body>
    <div class="container">
        <div class="info-box">
            <!--<p>O Ecovisu é um site de gerenciamento e análise de dados de reflorestamento e resíduos sólidos especialmente em relação à coleta seletiva.</p> -->
        </div>
        

        <div class="login-box">
            <!-- Espaço reservado para a LOGO -->
            <img class="logo-placeholder" src="./img/ecoartia.webp" alt="logo da ecoartia"></img>

            <form method="post" action="ecovisu.php">
                
             <!-- mensagem de email e senha invalida, caso ocorra isso (a intancia do comando ta no arquivo login.php-->
    <?php if (isset($_SESSION['erro_login'])): ?>
        <div style="
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 5px;
            padding: 12px 16px;
            font-weight: bold;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        ">
            <div style="display: flex; align-items: center;">
                <span style="margin-right: 10px;">⚠️</span>
                <?= $_SESSION['erro_login']; ?>
            </div>
            <span style="cursor: default;">&times;</span>
        </div>
        <?php unset($_SESSION['erro_login']); ?>
    <?php endif; ?>



                <!-- <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required> -->

               

                <div class="botoes">
                    <button type="submit">Entrar</button>
                     <?php
                        //   echo '<a href="ecovisu.php" class="btn-cadastrar">Cadastrar</a>';
                        ?>

                </div>
            </form>

            <div class="contato">
                <p>Central de Atendimento<br>
                (74) 99999-9999<br>
                email@email.com</p>
            </div>
        </div>
    </div>

    <!-- Espaço reservado para os ícones na parte inferior -->
    <!-- <div class="icones-rodape">
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
    </div> -->
</body>
</html>