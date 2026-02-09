<?php

require_once '../DAO/ContaDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

if (isset($_POST['btn_salvar'])) {
    $nome = $_POST['nome'];
    $agencia = $_POST['agencia'];
    $numero = $_POST['numero'];
    $saldo = $_POST['saldo'];

    $objdao = new ContaDAO();

    $ret = $objdao->CadastrarConta($nome, $agencia, $numero, $saldo);
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

                        <?php
                        include_once '../financeiro/_msg.php'
                        ?>

                        <h2>Nova Conta</h2>
                        <h5>Aqui você poderá cadastrar todas as suas contas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form method="post" action="nova_conta.php">
                    <div class="form-group">
                        <label>Nome do banco*</label>
                        <input class="form-control" name="nome" id="banco" placeholder="Ex. Digite o nome do banco" />
                    </div>

                    <div class="form-group">
                        <label>Agência*</label>
                        <input class="form-control" name="agencia" id="agencia" placeholder="Ex. Digite a agência" />
                    </div>

                    <div class="form-group">
                        <label>Número da conta*</label>
                        <input class="form-control" name="numero" id="numero" placeholder="Ex. Digite o número da conta" />
                    </div>

                    <div class="form-group">
                        <label>Saldo da conta*</label>
                        <input class="form-control" name="saldo" id="saldo" placeholder="Ex. Digite o saldo da conta" />
                    </div>

                    <button type="submit" name="btn_salvar" onclick="return validarConta()" class="btn btn-success">Salvar</button>
                </form>

            </div>


            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>