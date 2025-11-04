<?php
define('HOST', 'db'); // NOME DO SERVIÇO MySQL no docker-compose
define('USER', 'root');
define('PASS', 'BoiDataBase');
define('DB', 'registro_carros');

$conn = mysqli_connect(HOST, USER, PASS, DB);

if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
