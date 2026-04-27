<?php
    session_start();
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }

    include 'conexao.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $titulo = $_POST["titulo"];
        $descricao = $_POST["descricao"];
        $usuario_id = $_SESSION["usuario_id"];

        $sql = "INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (:titulo, :descricao, :usuario_id)";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }

    include 'layout.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-success text-white">Nova Tarefa</div>
    <div class="card-body">
        <form action="nova.php" method="post">
            <div class="mb-3">
                <label>Título (obrigatório)</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Salvar Tarefa</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

</div>
</body>
</html>