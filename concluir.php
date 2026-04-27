<?php
    session_start();
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }

    include "conexao.php";

    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $status = "concluida";
        
        $sql = "UPDATE tarefas SET status = :status WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    header("Location: index.php");
    exit;
?>