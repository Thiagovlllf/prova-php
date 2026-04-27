<?php
    session_start();
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }

    include 'conexao.php';
    include 'layout.php';

    $usuario_id = $_SESSION["usuario_id"];
    $sql = "SELECT * FROM tarefas WHERE usuario_id = :usuario_id";
    $consulta = $conexao->prepare($sql);
    $consulta->bindParam(':usuario_id', $usuario_id);
    $consulta->execute();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Minhas Tarefas</h2>
    <a href="nova.php" class="btn btn-success">Adicionar Nova Tarefa</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped m-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th colspan="3" class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($linha = $consulta->fetch(PDO::FETCH_OBJ)): ?>
                    <tr>
                        <td><?php echo $linha->id; ?></td>
                        <td><?php echo $linha->titulo; ?></td>
                        <td><?php echo $linha->descricao; ?></td>
                        <td>
                            <?php if($linha->status == 'concluida'): ?>
                                <span class="badge bg-success">Concluída</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="editar.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-primary">Editar</a>
                        </td>
                        <td class="text-center">
                            <?php if($linha->status == 'pendente'): ?>
                                <a href="concluir.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-success">Concluir</a>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="excluir.php?id=<?php echo $linha->id; ?>" class="btn btn-sm btn-danger">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</body>
</html>