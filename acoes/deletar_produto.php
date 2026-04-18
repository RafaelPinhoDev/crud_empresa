<?php
require('../conexao.php');

try {

    $id_produto = filter_input(INPUT_GET, 'id_produto', FILTER_SANITIZE_NUMBER_INT);

    if ($id_produto) {
        $sql = "DELETE FROM `produtos` WHERE `id_produto` = $id_produto";
        $statement = $pdo->prepare($sql);
        $statement->execute();
    }

    header("Location: /crud_empresa/consultas/consulta_produto.php");
    exit;

} catch (PDOException $e) {
    echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}