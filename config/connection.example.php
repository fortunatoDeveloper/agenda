<?php 
    $host = '127.0.0.1';
    $dbname = 'agenda';
    $user = 'seu_usuario';
    $pass = 'sua_senha';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch(PDOException $e) {
        $error = $e->getMessage();
        echo "Erro: $error";
    }
?>