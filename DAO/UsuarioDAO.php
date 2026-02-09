<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class UsuarioDAO extends Conexao
{

    public function CarregarMeusDados()
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'select nome_usuario,
                            email_usuario
                            from tb_usuario
                            where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        // remove os index dentro do array, permanecendo somente com as colunas do BD
        $sql->setFetchMode(PDO::FETCH_ASSOC);


        $sql->execute();

        return $sql->fetchAll();
    }

    public function SalvarMeusDados($nome, $email)
    {
        if (trim($nome) == '' || trim($email) == '') {
            return 0;
        }


        if ($this->VerificarEmailDuplicadoAlteracao($email) > 0) {
            return -6;
        }

        $conexao = parent::retornaConexao();

        $comando_sql = 'update tb_usuario
                        set nome_usuario = ?,
                            email_usuario = ?
                            where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $email);
        $sql->bindValue(3, UtilDAO::CodigoLogado());

        try {
            // 6 passo: executar no BD
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }

    public function ValidarLogin($email, $senha)
    {
        if (trim($email) == '' || trim($senha) == '') {
            return 0;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'select id_usuario, nome_usuario
                            from tb_usuario
                            where email_usuario = ?
                            and senha_usuario = ?';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $email);
        $sql->bindValue(2, $senha);

        // remove os index dentro do array, permanecendo somente com as colunas do BD
        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        $id_usuario = $sql->fetchAll();
        if (count($id_usuario) == 0) {
            return -7;
        }

        $cod = $id_usuario[0]['id_usuario'];
        $nome = $id_usuario[0]['nome_usuario'];
        UtilDAO::CriarSessao($cod, $nome);
        header('location: inicial.php');
        exit();
    }

    public function CriarCadastro($nome, $email, $senha, $rsenha)
    {
        if (trim($nome) == '' || trim($email) == '' || trim($senha) == '' || trim($rsenha) == '') {
            return 0;
        }

        if (strlen($senha) < 6) {
            return -2;
        }

        if (trim($senha) != trim($rsenha)) {
            return -3;
        }

        if ($this->VerificarEmailDuplicadoCadastro($email) > 0) {
            return -6;
        }

        $conexao = parent::retornaConexao();
        $comando_sql = 'insert into tb_usuario
                            (nome_usuario,
                            email_usuario,
                            senha_usuario,
                            data_cadastro)
                        values
                            (?, ?, ?, ?)';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $email);
        $sql->bindValue(3, $senha);
        $sql->bindValue(4, date('Y-m-d'));

        try {
            // 6 passo: executar no BD
            $sql->execute();

            return 1;
        } catch (Exception $ex) {

            echo $ex->getMessage();
            return -1;
        }
    }

    private function VerificarEmailDuplicadoCadastro($email)
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'select count(email_usuario) as contar
							from tb_usuario
                            where email_usuario = ?;';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $email);

        // remove os index dentro do array, permanecendo somente com as colunas do BD
        $sql->setFetchMode(PDO::FETCH_ASSOC);


        $sql->execute();

        $contar = $sql->fetchAll();

        return $contar[0]['contar'];
    }

    private function VerificarEmailDuplicadoAlteracao($email)
    {
        $conexao = parent::retornaConexao();

        $comando_sql = 'select count(email_usuario) as contar
							from tb_usuario
                            where email_usuario = ?
                            and id_usuario != ?;';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $email);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        // remove os index dentro do array, permanecendo somente com as colunas do BD
        $sql->setFetchMode(PDO::FETCH_ASSOC);


        $sql->execute();

        $contar = $sql->fetchAll();

        return $contar[0]['contar'];
    }
}
