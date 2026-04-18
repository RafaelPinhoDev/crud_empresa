<?php

require('../conexao.php');

try {
    $id_funcionario = filter_input(INPUT_POST, 'id_funcionario', FILTER_SANITIZE_NUMBER_INT);
    $nome_funcionario = filter_input(INPUT_POST, 'nome_funcionario', FILTER_DEFAULT);
    $cargo_funcionario = filter_input(INPUT_POST, 'cargo_funcionario', FILTER_DEFAULT);
    $data_nascimento = filter_input(INPUT_POST, 'data_nascimento_funcionario', FILTER_DEFAULT);
    $data_admissao = filter_input(INPUT_POST, 'data_admissao_funcionario', FILTER_DEFAULT);
    $salario_input = filter_input(INPUT_POST, 'salario_funcionario', FILTER_DEFAULT);
    $salario_funcionario = str_replace(',', '.', $salario_input);

  
    $sql = "UPDATE `funcionarios` SET 
                `nome_funcionario` = '$nome_funcionario', 
                `cargo_funcionario` = '$cargo_funcionario', 
                `data_nascimento_funcionario` = '$data_nascimento', 
                `data_admissao_funcionario` = '$data_admissao',
                `salario_funcionario` = '$salario_funcionario'
            WHERE `id_funcionario` = $id_funcionario";

    $statement = $pdo->prepare($sql);
    $statement->execute();

    header("Location: /crud_empresa/consultas/consulta_funcionario.php");
    exit;

} catch (PDOException $e) {
     echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}