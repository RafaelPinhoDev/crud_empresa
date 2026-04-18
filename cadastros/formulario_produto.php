<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <title>Cadastro de Produtos - RP Tech</title>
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
        <div class="container mt-5" style="max-width: 700px; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1);">

            <form action="../acoes/cadastrar_produto.php" method="post">
                <div class="text-center mb-4">
                    <h1 class="fw-bold text-dark fs-3 mb-2">Cadastro de Produtos</h1>
                </div>

                <div class="mb-3">
                    <label for="nome_produto" class="form-label">Nome do Produto:</label>
                    <input id="nome_produto" class="form-control" type="text" name="nome_produto" placeholder="Ex: Monitor Gamer 24 Pol" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="marca_produto" class="form-label">Marca:</label>
                        <input id="marca_produto" class="form-control" type="text" name="marca_produto" placeholder="Ex: Samsung" required>
                    </div>
                    <div class="col-md-6">
                        <label for="codigo_barras_produto" class="form-label">Código de Barras:</label>
                        <input id="codigo_barras_produto" class="form-control" type="text" name="codigo_barras_produto" placeholder="Ex: 7891011121314" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="preco_produto" class="form-label">Preço do Produto (R$):</label>
                    <input id="preco_produto" class="form-control" type="number" step="0.01" name="preco_produto" placeholder="0.00" required>
                </div>

                <div class="d-grid gap-2 mb-4">
                    <button type="submit" class="btn btn-success btn-lg">Cadastrar Produto</button>
                    <button type="reset" class="btn btn-warning  btn-lg w-100 text-dark fw-bold">Limpar Campos</button>
                </div>
            </form>
        </div>
    </main>
    <footer class="text-center py-4 text-white bg-dark fixed-bottom">
        <small>Desenvolvido por Rafael Souza de Pinho &copy; 2026</small>
    </footer>
</body>

</html>