<?php


class Mysql {

    private static $pdo;

    public static function conecter() {
        if(self::$pdo == null) {
            try {
                self::$pdo = new PDO('pgsql:host=' . HOST . ';dbname=' . DATABASE, USER, PASSWORD, 
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                // self::$pdo->exec("SET NAMES 'utf8'");
            } catch(Exception $e) {
                echo '<h2 style="color:red;">Erro ao conectar com o banco de dados :(</h2>';
                echo $e;
            }
        }
        return self::$pdo;
    }
}

?>