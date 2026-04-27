<?php
    $host = "127.0.0.1";
    $user = "root";
    $porta = "3306";
    $password = "root"; # Deixe vazio se for o padrão do XAMPP, ou coloque sua senha
    $db = "tarefas";

    $conexao = new PDO(
        'mysql:host='.$host.';port='.$porta.';dbname='.$db,
        $user,
        $password
    );
?>