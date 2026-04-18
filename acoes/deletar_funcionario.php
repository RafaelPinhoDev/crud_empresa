<?php

require('../conexao.php');

try {

    $id_funcionario = filter_input(INPUT_GET, 'id_funcionario', FILTER_SANITIZE_NUMBER_INT);

    if ($id_funcionario) {
        $sql = "DELETE FROM `funcionarios` WHERE `id_funcionario` = $id_funcionario";
        $statement = $pdo->prepare($sql);
        $statement->execute();
    }

  
    header("Location: /crud_empresa/consultas/consulta_funcionario.php");
    exit; 

} catch (PDOException $e) {
    echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}