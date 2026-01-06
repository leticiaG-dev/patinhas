<?php
Class Conexao{
    public static $instance;

    public static function getInstance(){
        try{
            self::$instance = new PDO('mysql:host=localhost; dbname=patinhas','root', '');
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return self::$instance;
        }catch(Exception $e){
            echo "Erro de conexão: ".$e->getMessage();
        }
    }
}
?>