<?php

    // Executar PDO - Interface para acessar o banco de dados
    require('../conexao.php');


    // Forma moderna de passar as variavéis em php ele remove caracteres inapropriados de forma automática
    $nome_cliente = filter_input(INPUT_POST, 'nome_cliente', FILTER_DEFAULT);
    $data_nascimento_cliente = filter_input(INPUT_POST, 'data_nascimento_cliente', FILTER_DEFAULT);
    $cpf_cliente = filter_input(INPUT_POST, 'cpf_cliente', FILTER_DEFAULT);
    $email_cliente = filter_input(INPUT_POST, 'email_cliente', FILTER_SANITIZE_EMAIL);


    // Inserir as informações no banco de dados
    try{
        $sql = "INSERT INTO `clientes` (
        nome_cliente, 
        data_nascimento_cliente, 
        cpf_cliente, 
        email_cliente
    ) VALUES (
        '$nome_cliente', 
        '$data_nascimento_cliente', 
        '$cpf_cliente',  
        '$email_cliente')";

    $statement = $pdo -> query(query: $sql);
    header("Location: /crud_empresa/consultas/consulta_cliente.php?sucesso=1");
    exit;
    // Pega o erro
    }catch (PDOException $e) {
        // Exibe o erro
        echo "Erro ao acessar o banco de dados: " . $e->getMessage();

    }


