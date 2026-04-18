<?php

    require('../conexao.php');

    $nome_funcionario = filter_input(INPUT_POST, 'nome_funcionario', FILTER_DEFAULT);
    $data_nascimento_funcionario = filter_input(INPUT_POST, 'data_nascimento_funcionario', FILTER_DEFAULT);
    $data_admissao_funcionario = filter_input(INPUT_POST, 'data_admissao_funcionario', FILTER_DEFAULT);
    $cargo_funcionario  = filter_input(INPUT_POST, 'cargo_funcionario', FILTER_DEFAULT);

    // Tratamento especial para o Salário (NUMERIC 10,2)
    $salario_bruto = filter_input(INPUT_POST, 'salario_funcionario', FILTER_DEFAULT);
    // Remove pontos de milhar e troca vírgula por ponto para o banco aceitar
    $salario_funcionario = str_replace(',', '.', $salario_bruto);


    try{
        $sql = "INSERT INTO `funcionarios`(
            nome_funcionario,
            data_nascimento_funcionario,
            data_admissao_funcionario,
            salario_funcionario,
            cargo_funcionario
        ) VALUES (
            '$nome_funcionario',
            '$data_nascimento_funcionario',
            '$data_admissao_funcionario',
            '$salario_funcionario',
            '$cargo_funcionario'
        
        );";

        $statement = $pdo -> query(query: $sql);
        header("Location: /crud_empresa/consultas/consulta_funcionario.php?sucesso=1");
        exit;

    }catch (PDOException $e) {
        echo "Erro ao acessar o banco de dados: " . $e->getMessage();
        
    }


