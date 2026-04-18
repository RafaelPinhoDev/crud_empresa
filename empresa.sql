Create Database Empresa
Default Character Set utf8mb4
Default Collate utf8mb4_general_ci;

Use Empresa;

create table funcionarios 
(
    id_funcionario INT PRIMARY KEY AUTO_INCREMENT,
    nome_funcionario VARCHAR(120) NOT NULL,
    data_nascimento_funcionario DATE NOT NULL,
    data_admissao_funcionario DATE NOT NULL, 
    cargo_funcionario varchar(120) Not Null,
    salario_funcionario NUMERIC(10,2) NOT NULL

);


create table clientes
(
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nome_cliente VARCHAR(120) NOT NULL,
    data_nascimento_cliente DATE NOT NULL,
    cpf_cliente VARCHAR(11) NOT NULL UNIQUE, 
    email_cliente VARCHAR(120) NOT NULL UNIQUE
);


create table produtos
(
    id_produto INT PRIMARY KEY AUTO_INCREMENT,
    nome_produto VARCHAR(120) NOT NULL,
    descricao_produto VARCHAR(300),
    marca_produto VARCHAR(120) NOT NULL,
    codigo_barras_produto VARCHAR(120) NOT NULL,
    preco_produto NUMERIC(10,2) NOT NULL
);



-- Desliga a verificação de chaves
SET FOREIGN_KEY_CHECKS = 0;
-- Liga a verificação de chaves
SET FOREIGN_KEY_CHECKS = 1;

select * from clientes
