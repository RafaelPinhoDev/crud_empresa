<?php

require('../conexao.php');

try {
    $id_produto = filter_input(INPUT_POST, 'id_produto', FILTER_SANITIZE_NUMBER_INT);
    $nome_produto = filter_input(INPUT_POST, 'nome_produto', FILTER_DEFAULT);
    $marca_produto = filter_input(INPUT_POST, 'marca_produto', FILTER_DEFAULT);
    $codigo_barras_produto = filter_input(INPUT_POST, 'codigo_barras_produto', FILTER_DEFAULT);
    $preco_input = filter_input(INPUT_POST, 'preco_produto', FILTER_DEFAULT);
    $preco_produto = str_replace(',', '.', $preco_input);

    $sql = "UPDATE `produtos` SET 
                `nome_produto` = '$nome_produto', 
                `marca_produto` = '$marca_produto', 
                `codigo_barras_produto` = '$codigo_barras_produto', 
                `preco_produto` = '$preco_produto' 
            WHERE `id_produto` = $id_produto";

    $statement = $pdo->prepare($sql);
    $statement->execute();

    header("Location: /crud_empresa/consultas/consulta_produto.php");
    exit;

} catch (PDOException $e) {
    echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}

