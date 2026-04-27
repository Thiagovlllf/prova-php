<?php
    session_start();
    include 'conexao.php';

    $erro = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = $_POST["usuario"];
        $senha = md5($_POST["senha"]);

        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = :senha";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':senha', $senha);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_OBJ);

        if ($user) {
            $_SESSION["usuario_id"] = $user->id;
            $_SESSION["usuario"] = $user->usuario;
            header("Location: index.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorretos!";
        }
    }
?>

<?php include 'layout.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card mt-5">
            <div class="card-header bg-primary text-white">Login do Sistema</div>
            <div class="card-body">
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                <?php endif; ?>
                <form action="login.php" method="post">
                    <div class="mb-3">
                        <label>Usuário</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

</div>
</body>
</html>