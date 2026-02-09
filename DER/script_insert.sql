-- COMANDO PARA INSERIR --
-- insert into nome_da_tabela (colunas) values (valores)

insert into tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
values 
('Ana Maria','ana@gmail.com','senha123','2021-02-21');

insert into tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
values 
('Carlos Junior','carlos@gmail.com','44510','2021-02-25');

insert into tb_categoria
(nome_categoria, id_usuario)
values
('Alimentação', 2);

insert into tb_categoria
(nome_categoria, id_usuario)
values
('Viagens', 3);

insert into tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
values
('Empresa Colchão', '43999267020', 'Rua das Laranjeiras', 2);

insert into tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
values
('Empresa Comer Bem', '43999802931', 'Rua dos Restaurantes', 4);

insert into tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
values
('Santander','1122','12233-7',4500.20,2);

insert into tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
values
('Itaú','1660','33445-5',7000.50,3);

insert  into tb_movimento
(tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_conta, id_categoria, id_usuario, id_empresa)
values
(1,'2021-01-10',45,null,1,1,2,1);

insert  into tb_movimento
(tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_conta, id_categoria, id_usuario, id_empresa)
values
(2,'2021-01-15',34.50,'Pagamento Adiantado',2,4,4,4);