<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class EmpresaDAO extends Conexao
{
    public function CadastrarEmpresa($nome, $telefone, $endereco)
    {
        if (trim($nome) == '') {
            return 0;
        }

        // 1 passo: criar uma variável que receberá o método de conexão

        $conexao = parent::retornaConexao();

        // 2 passo: criar uma variável que receberá o texto do comando SQL que deverá ser executado no BD
        $comando_sql =  'insert into tb_empresa
                        (nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
                        values
                        (?, ?, ?, ?);';

        // 3 passo: criar um obj que será configurado e levado ao BD para ser executado
        $sql = new PDOStatement();

        // 4 passo: colocar dentro do obj $sql a conexão preparada para executar o comando_sql
        $sql = $conexao->prepare($comando_sql);

        // 5 passo: verificar se no comando_sql eu tenho ? para ser configurado. Se tiver, configurar os bindValues
        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $telefone);
        $sql->bindValue(3, $endereco);
        $sql->bindValue(4, UtilDAO::CodigoLogado());

        try {
            // 6 passo: executar no BD
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ConsultarEmpresa()
    {
        $conexao = parent::retornaConexao();

        $comando_sql =  'select id_empresa, nome_empresa, telefone_empresa, endereco_empresa
                        from tb_empresa
                        where id_usuario = ? order by nome_empresa asc;';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function DetalharEmpresa($idEmpresa)
    {
        $conexao = parent::retornaConexao();

        $comando_sql =  'select id_empresa, nome_empresa, telefone_empresa, endereco_empresa
                        from tb_empresa
                        where id_empresa = ?
                        and id_usuario = ?;';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idEmpresa);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function AlterarEmpresa($idEmpresa, $nomeempresa, $telefoneempresa, $enderecoempresa)
    {
        if (trim($nomeempresa) == '' || trim($idEmpresa) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql =  'update tb_empresa
                        set nome_empresa = ?,
                            telefone_empresa = ?,
                            endereco_empresa = ?
                        where id_empresa = ?
                        and id_usuario = ?;';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nomeempresa);
        $sql->bindValue(2, $telefoneempresa);
        $sql->bindValue(3, $enderecoempresa);
        $sql->bindValue(4, $idEmpresa);
        $sql->bindValue(5, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ExcluirEmpresa($idEmpresa)
    {
        if (trim($idEmpresa) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();

        $comando_sql =  'delete from tb_empresa
                        where id_empresa = ?
                        and id_usuario = ?;';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idEmpresa);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -4;
        }
    }
}
