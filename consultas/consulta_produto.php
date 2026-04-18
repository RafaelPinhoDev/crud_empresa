<?php
// Abrindo conexão
require('../conexao.php');
$sql = "SELECT * FROM `produtos`";
$statement = $pdo->query($sql);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <title>Consulta de Estoque - RP Tech</title>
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

    <main class="container mt-5">
        <div class="card shadow-sm p-4 bg-white">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-dark fs-4 mb-2">Estoque de Produtos</h1>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Marca</th>
                            <th>Código</th>
                            <th>Preço</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result as $produto): ?>
                            <tr>
                                <td><?= $produto['id_produto'] ?></td>
                                <td class="fw-bold"><?= $produto['nome_produto'] ?></td>
                                <td><?= $produto['marca_produto'] ?></td>
                                <td><span class="badge bg-secondary"><?= $produto['codigo_barras_produto'] ?></span></td>
                                <td>R$ <?= number_format($produto['preco_produto'], 2, ',', '.') ?></td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="../cadastros/form_editar_produto.php?id_produto=<?= $produto['id_produto'] ?>"
                                            class="btn btn-sm btn-warning">Editar</a>

                                        <a href="../acoes/deletar_produto.php?id_produto=<?= $produto['id_produto'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Deseja remover este produto do estoque?')">Excluir</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <a href="/crud_empresa/cadastros/formulario_produto.php" class="btn btn-primary shadow-sm">
                    + Novo Produto
                </a>
            </div>
        </div>
    </main>
    <footer class="text-center py-4 text-white bg-dark fixed-bottom">
        <small>Desenvolvido por Rafael Souza de Pinho &copy; 2026</small>
    </footer>
</body>

</html>