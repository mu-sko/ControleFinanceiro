<?php

require_once '../DAO/EmpresaDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

if(isset($_POST['btn_salvar'])) {

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    $objdao = new EmpresaDAO();

    $ret = $objdao->CadastrarEmpresa($nome, $telefone, $endereco);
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

                        <?php
                        include_once '../financeiro/_msg.php'
                        ?>

                        <h2>Nova Empresa</h2>
                        <h5>Aqui você poderá cadastrar todos os seus gastos e ganhos. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_empresa.php" method="post">
                    <div class="form-group">
                        <label>Nome da empresa *</label>
                        <input class="form-control" id="nome" name="nome" placeholder="Ex. Digite o nome da empresa" />
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input class="form-control" name="telefone" placeholder="Ex. Digite o telefone da empresa (Opcional)" />
                    </div>
                    <div class="form-group">
                        <label>Endereço</label>
                        <input class="form-control" name="endereco" placeholder="Ex. Digite o endereço da empresa (Opcional)" />
                    </div>
                    <button type="submit" onclick="return validarEmpresa()" name="btn_salvar" class="btn btn-success">Salvar</button>
                </form>

            </div>


            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>