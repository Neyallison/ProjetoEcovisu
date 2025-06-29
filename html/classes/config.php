<?php  


$print= function($class){
    if(file_exists('classes/'.$class.'.php')) {
    include_once('classes/'.$class.'.php');
    }
};


spl_autoload_register($print);

define('HOST','postgres:5432');
define('DATABASE','metabaseappdb');
define('USER','metabase');
define('PASSWORD','mysecretpassword');

?>