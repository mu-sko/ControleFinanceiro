<?php

require_once '../DAO/ContaDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

$dao = new ContaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idConta = $_GET['cod'];
    $dados = $dao->DetalharConta($idConta);

    if (count($dados) == 0) {
        header('location: consultar_conta.php');
        exit;
    }
} else if (isset($_POST['btn_salvar'])) {
    $idConta = $_POST['cod'];
    $banco = $_POST['banco'];
    $agencia = $_POST['agencia'];
    $numero = $_POST['numero'];
    $saldo = $_POST['saldo'];

    $ret = $dao->AlterarConta($idConta, $banco, $agencia, $numero, $saldo);

    header('location: consultar_conta.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btn_excluir'])) {
    $idConta = $_POST['cod'];

    $ret = $dao->ExcluirConta($idConta);

    header('location: consultar_conta.php?ret=' . $ret);
    exit;
} else {
    header('location: consultar_conta.php');
}




?>


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<?php
include_once '_head.php';
?>

<body>
    <div id="wrapper">
        <?php
        include_once '_topo.php';
        include_once '_menu.php';
        ?>

        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Alterar Contas</h2>
                        <h5>Aqui você poderá alterar ou excluir suas contas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form method="post" action="alterar_conta.php">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_conta'] ?>" />
                    <div class="form-group">
                        <label>Nome da conta*</label>
                        <input class="form-control" id="banco" name="banco" placeholder="Digite o nome da conta" value="<?= $dados[0]['banco_conta'] ?>" />
                    </div>

                    <div class="form-group">
                        <label>Agência*</label>
                        <input class="form-control" id="agencia" name="agencia" placeholder="Digite a agência" value="<?= $dados[0]['agencia_conta'] ?>" />
                    </div>

                    <div class="form-group">
                        <label>Número da conta*</label>
                        <input class="form-control" id="numero" name="numero" placeholder="Digite o número da conta" value="<?= $dados[0]['numero_conta'] ?>" />
                    </div>

                    <div class="form-group">
                        <label>Saldo*</label>
                        <input class="form-control" id="saldo" name="saldo" placeholder="Digite o saldo da conta" value="<?= $dados[0]['saldo_conta'] ?>" />
                    </div>

                    <button type="submit" class="btn btn-success" onclick="return validarConta()" name="btn_salvar">Salvar</button>
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>
                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão:</h4>
                                </div>
                                <div class="modal-body">
                                    <span>Tem certeza que deseja excluir a conta:<b> <?= $dados[0]['banco_conta'] ?> / <?= $dados[0]['agencia_conta'] ?> - <?= $dados[0]['numero_conta'] ?> ? </b></span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                                    <button class="btn btn-danger" name="btn_excluir">Sim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>