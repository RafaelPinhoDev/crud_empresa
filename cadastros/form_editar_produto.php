<?php
require('../conexao.php');

$id_produto = filter_input(INPUT_GET, 'id_produto', FILTER_SANITIZE_NUMBER_INT);

$sql = "SELECT * FROM `produtos` WHERE id_produto = :id";
$statement = $pdo->prepare($sql);
$statement->bindValue(':id', $id_produto);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    header("Location: ../consultas/consulta_produto.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <title>Atualizar Cadastro de Produtos - RP Tech</title>
</head>

<body class="bg-light">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/crud_empresa/index.php">RP Tech</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="/crud_empresa/index.php">Início</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Cliente</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_cliente.php">Consultar Clientes</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_cliente.php">Cadastrar Cliente</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Produto</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_produto.php">Consultar Estoque</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_produto.php">Cadastrar Produto</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Funcionário</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_funcionario.php">Consultar Funcionários</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_funcionario.php">Cadastrar Funcionário</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="container mt-5" style="max-width: 700px; background: #f8f9fa; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">

            <form action="../acoes/atualizar_produto.php" method="post">

                <input type="hidden" name="id_produto" value="<?= $result['id_produto'] ?>">

                <div class="text-center mb-4">
                    <h1 class="fw-bold text-dark fs-3 mb-2">Atualizar Produto</h1>
                </div>

                <div class="mb-3">
                    <label for="nome_produto" class="form-label">Nome do Produto:</label>
                    <input value="<?= trim($result['nome_produto']) ?>" id="nome_produto" class="form-control" type="text" name="nome_produto" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="marca_produto" class="form-label">Marca:</label>
                        <input value="<?= trim($result['marca_produto']) ?>" id="marca_produto" class="form-control" type="text" name="marca_produto" required>
                    </div>
                    <div class="col-md-6">
                        <label for="codigo_barras_produto" class="form-label">Código de Barras:</label>
                        <input value="<?= trim($result['codigo_barras_produto']) ?>" id="codigo_barras_produto" class="form-control" type="text" name="codigo_barras_produto" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="preco_produto" class="form-label">Preço do Produto (R$):</label>
                    <input value="<?= $result['preco_produto'] ?>" id="preco_produto" class="form-control" type="number" step="0.01" name="preco_produto" required>
                </div>

                <hr class="my-4">

                <div class="row mb-4">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-success btn-lg w-100">Atualizar Cadastro</button>
                    </div>
                    <div class="col-md-4">
                        <button type="reset" class="btn btn-warning btn-lg w-100 text-dark fw-bold">Limpar Campos</button>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="/crud_empresa/consultas/consulta_produto.php" class="btn btn-outline-danger">Voltar ao Estoque</a>
                </div>
            </form>
        </div>
    </main>
    <footer class="text-center py-4 text-white bg-dark fixed-bottom">
        <small>Desenvolvido por Rafael Souza de Pinho &copy; 2026</small>
    </footer>
</body>

</html>