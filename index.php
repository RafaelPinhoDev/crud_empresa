<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>RP TECH</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/crud_empresa/index.php">RP Tech</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="/crud_empresa/index.php">Início</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Cliente</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_cliente.php">Consultar</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_cliente.php">Cadastrar</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Produto</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_produto.php">Consultar</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_produto.php">Cadastrar</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Funcionário</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/crud_empresa/consultas/consulta_funcionario.php">Consultar</a></li>
                                <li><a class="dropdown-item" href="/crud_empresa/cadastros/formulario_funcionario.php">Cadastrar</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container text-center">
        <h1 class="fw-bold display-5">Sistema de Cadastro</h1>
        <p class="intro-text">Sistema de Cadastro de Clientes, Produtos e Funcionários, utilizando em sua estrutura HTML, CSS, Bootstrap e JavaScript, Conexão com o Banco de Dados MYSQL utilizando PHP</p>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <h3>Funcionários</h3>
                    <a href="/crud_empresa/cadastros/formulario_funcionario.php">Cadastro</a>
                    <a href="/crud_empresa/consultas/consulta_funcionario.php">Consulta</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow h-100">
                    <h3>Clientes</h3>
                    <a href="/crud_empresa/cadastros/formulario_cliente.php">Cadastro</a>
                    <a href="/crud_empresa/consultas/consulta_cliente.php">Consulta</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow h-100">
                    <h3>Produtos</h3>
                    <a href="/crud_empresa/cadastros/formulario_produto.php">Cadastro</a>
                    <a href="/crud_empresa/consultas/consulta_produto.php">Consulta</a>
                </div>
            </div>
        </div>
    </main>
    <footer class="text-center py-4 text-white bg-dark fixed-bottom">
        <small>Desenvolvido por Rafael Souza de Pinho &copy; 2026</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>