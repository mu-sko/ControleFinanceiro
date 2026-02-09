-- COMANDO PARA CONSULTAR (READ) -- 
-- select * from 'tabela'

select * from tb_usuario;

select * from tb_categoria;

select * from tb_conta;

select * from tb_empresa;

select * from tb_movimento;

                         select id_movimento,
                                tb_movimento.id_conta,
                                tipo_movimento, 
                                date_format(data_movimento, "%d/%m/%Y") as data_movimento,  
                                valor_movimento, 
                                nome_categoria, 
                                nome_empresa,  
                                banco_conta,
                                numero_conta,
                                agencia_conta,
                                obs_movimento
	                    from tb_movimento
                    inner join tb_categoria
	                    on tb_categoria.id_categoria = tb_movimento.id_categoria
                    inner join tb_empresa
	                    on tb_empresa.id_empresa = tb_movimento.id_empresa
                    inner join tb_conta
	                    on tb_conta.id_conta = tb_movimento.id_conta
                        where tb_movimento.id_usuario = 2 
                        and tb_movimento.data_movimento between '2021-01-01' and '2025-11-29' and tipo_movimento = 1;
                        
                        select count(email_usuario) as contar
							from tb_usuario
                            where email_usuario = ?;
                            
                            select count(email_usuario) as contar
							from tb_usuario
                            where email_usuario = ?
                            and id_usuario != ?;