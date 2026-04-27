<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sistema de Tarefas</a>
        <div class="d-flex text-white align-items-center">
            <?php if(isset($_SESSION["usuario"])): ?>
                <span class="me-3">Olá, <?php echo $_SESSION["usuario"]; ?></span>
                <a href="logout.php" class="btn btn-danger btn-sm">Sair</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">