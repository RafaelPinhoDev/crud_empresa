<?php
require('../conexao.php');

$id_funcionario = filter_input(INPUT_GET, 'id_funcionario', FILTER_SANITIZE_NUMBER_INT);

$sql = "SELECT * FROM `funcionarios` WHERE id_funcionario = :id";
$statement = $pdo->prepare($sql);
$statement->bindValue(':id', $id_funcionario);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    header("Location: ../consultas/consulta_funcionario.php");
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
    <title>Atualizar Cadastro de Funcionários - RP Tech</title>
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

            <form action="../acoes/atualizar_funcionario.php" method="post">

                <input type="hidden" name="id_funcionario" value="<?= $result['id_funcionario'] ?>">

                <div class="text-center mb-4">
                    <h1 class="fw-bold text-dark fs-3 mb-2">Atualizar Funcionários</h1>
                </div>

                <div class="mb-3">
                    <label for="nome_funcionario" class="form-label">Nome Completo:</label>
                    <input value="<?= $result['nome_funcionario'] ?>" id="nome_funcionario" class="form-control" type="text" name="nome_funcionario" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="data_nascimento_funcionario" class="form-label">Nascimento:</label>
                        <input value="<?= date('Y-m-d', strtotime(trim($result['data_nascimento_funcionario']))) ?>" id="data_nascimento_funcionario" class="form-control" type="date" name="data_nascimento_funcionario" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_admissao_funcionario" class="form-label">Data de Admissão:</label>
                        <input value="<?= date('Y-m-d', strtotime(trim($result['data_admissao_funcionario']))) ?>" id="data_admissao_funcionario" class="form-control" type="date" name="data_admissao_funcionario" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-3">
                    <label for="cargo_funcionario" class="form-label">Cargo Atual:</label>
                    <input value="<?= trim($result['cargo_funcionario']) ?>" id="cargo_funcionario" class="form-control" type="text" name="cargo_funcionario" required>
                </div>

                <div class="mb-4">
                    <label for="salario_funcionario" class="form-label">Salário Bruto (R$):</label>
                    <input value="<?= $result['salario_funcionario'] ?>" id="salario_funcionario" class="form-control" type="number" step="0.01" name="salario_funcionario" required>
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
                    <a href="/crud_empresa/consultas/consulta_funcionario.php" class="btn btn-outline-danger">Sair / Voltar</a>
                </div>
            </form>
        </div>
    </main>
    <footer class="text-center py-4 text-white bg-dark fixed-bottom">
        <small>Desenvolvido por Rafael Souza de Pinho &copy; 2026</small>
    </footer>
</body>
</html>