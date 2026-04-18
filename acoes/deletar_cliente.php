<?php
require('../conexao.php');

try {
    $id_cliente = filter_input(INPUT_GET, 'id_cliente', FILTER_SANITIZE_NUMBER_INT);

    if ($id_cliente) {
        $sql = "DELETE FROM `clientes` WHERE `id_cliente` = $id_cliente";
        $statement = $pdo->prepare($sql);
        $statement->execute();
    }

    header("Location: /crud_empresa/consultas/consulta_cliente.php");
    exit;

} catch (PDOException $e) {
    echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}