<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Sistema de Coleta Seletiva</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="container">
        <div class="info-box">
            <p>bemmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm vindooooo.</p>
        </div>

        <div class="login-box">
            <div class="logo-placeholder"></div>

            <form method="post">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

                <div class="botoes">
                    <?php
                          echo '<a href="index.php" class="btn-voltar">Voltar</a>';
                        ?>
                    <button type="submit" name="acao">Cadastrar</button>
                    
                </div>
            </form>

           
        </div>
    </div>

    <div class="icones-rodape">
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
        <div class="icone-placeholder"></div>
    </div>
</body>
</html>
