-- COMANDO PARA ATUALIZAR (UPDATE)

update tb_usuario
	set email_usuario = 'ana@hotmail.com', 
		senha_usuario = 'ana123'
	where id_usuario = 3;


update tb_empresa
                        set nome_empresa = '123',
                            telefone_empresa = '123',
                            endereco_empresa = '123'
                        where id_empresa = 6
                        and id_usuario = 2;