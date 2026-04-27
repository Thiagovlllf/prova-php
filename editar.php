<?php
    session_start();
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }

    include 'conexao.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST["id"];
        $titulo = $_POST["titulo"];
        $descricao = $_POST["descricao"];
        $status = $_POST["status"];

        $sql = "UPDATE tarefas SET titulo = :titulo, descricao = :descricao, status = :status WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM tarefas WHERE id = :id";
        $consultaUp = $conexao->prepare($sql);
        $consultaUp->bindParam(':id', $id);
        $consultaUp->execute();
        $tarefa = $consultaUp->fetch(PDO::FETCH_OBJ);
    }

    include 'layout.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">Editar Tarefa</div>
    <div class="card-body">
        <form action="editar.php" method="post">
            <input type="hidden" name="id" value="<?php echo $tarefa->id; ?>">
            
            <div class="mb-3">
                <label>Título</label>
                <input type="text" name="titulo" class="form-control" value="<?php echo $tarefa->titulo; ?>" required>
            </div>
            
            <div class="mb-3">
                <label>Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"><?php echo $tarefa->descricao; ?></textarea>
            </div>
            
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="pendente" <?php if($tarefa->status == 'pendente') echo 'selected'; ?>>Pendente</option>
                    <option value="concluida" <?php if($tarefa->status == 'concluida') echo 'selected'; ?>>Concluída</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

</div>
</body>
</html>