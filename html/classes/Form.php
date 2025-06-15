<?php

class Form {

    public static function alert($tipo, $mensagem) {
        if ($tipo == 'erro') {
            echo '<div style="color: red;">' . $mensagem . '</div>';
        } elseif ($tipo == 'sucesso') {
            echo '<div style="color: green;">' . $mensagem . '</div>';
        }
    }

    public static function cadastrar($nome, $data_nasc, $email, $senha) {
        try {
            $pdo = MySql::conecter();

            // Verifica se o e-mail já está cadastrado
            $verifica = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $verifica->execute([$email]);

            if ($verifica->rowCount() > 0) {
                self::alert('erro', 'Este e-mail já está cadastrado.');
                return;
            }

            // Insere novo usuário 
            $sql = $pdo->prepare("INSERT INTO usuarios (usuario_nome, data_nascimento, email, senha) VALUES (?, ?, ?, ?)");
            $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);
            $sql->execute([$nome, $data_nasc, $email, $senhaCriptografada]);

            self::alert('sucesso', 'Usuário cadastrado com sucesso!');

        } catch (PDOException $e) {
            self::alert('erro', 'Erro ao cadastrar: ' . $e->getMessage());
        }
    }
           












}
?>
