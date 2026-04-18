<?php

    require('../conexao.php');

    $nome_produto = filter_input(INPUT_POST, 'nome_produto', FILTER_DEFAULT);
    $marca_produto = filter_input(INPUT_POST, 'marca_produto', FILTER_DEFAULT);
    $codigo_barras_produto = filter_input(INPUT_POST, 'codigo_barras_produto', FILTER_DEFAULT);

    $preco_c_input = filter_input(INPUT_POST, 'preco_produto', FILTER_DEFAULT);
    $preco_produto = str_replace(',', '.', $preco_c_input);


    try {
        $sql = "INSERT INTO produtos (
            nome_produto, 
            marca_produto, 
            codigo_barras_produto, 
            preco_produto

        ) VALUES (
            '$nome_produto', 
            '$marca_produto', 
            '$codigo_barras_produto', 
            '$preco_produto'
    
        );";

        $pdo->query($sql);
        header("Location: /crud_empresa/consultas/consulta_produto.php?sucesso=1");
        exit;
    } catch (PDOException $e) {
         echo "Erro ao acessar o banco de dados: " . $e->getMessage();
    }
