<?php

require('../conexao.php');

try {
    $id_cliente = filter_input(INPUT_POST, 'id_cliente', FILTER_SANITIZE_NUMBER_INT);
    $nome_cliente = filter_input(INPUT_POST, 'nome_cliente', FILTER_DEFAULT);
    $data_nasc = filter_input(INPUT_POST, 'data_nascimento_cliente', FILTER_DEFAULT);
    $cpf_cliente = filter_input(INPUT_POST, 'cpf_cliente', FILTER_DEFAULT);
    $email_cliente = filter_input(INPUT_POST, 'email_cliente', FILTER_DEFAULT);

    $sql = "UPDATE `clientes` SET 
                `nome_cliente` = '$nome_cliente', 
                `data_nascimento_cliente` = '$data_nasc', 
                `cpf_cliente` = '$cpf_cliente', 
                `email_cliente` = '$email_cliente' 
            WHERE `id_cliente` = $id_cliente";

    $statement = $pdo->prepare($sql);
    $statement->execute();

    header("Location: /crud_empresa/consultas/consulta_cliente.php");
    exit;

} catch (PDOException $e) {
     echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}

