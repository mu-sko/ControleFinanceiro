<?php

require_once '../DAO/MovimentoDAO.php';
require_once '../DAO/CategoriaDAO.php';
require_once '../DAO/EmpresaDAO.php';
require_once '../DAO/ContaDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

$dao_categoria = new CategoriaDAO();
$dao_empresa = new EmpresaDAO();
$dao_conta = new ContaDAO();

if (isset($_POST['btn_salvar'])) {
    $tipo = $_POST['tipo'];
    $data = $_POST['data'];
    $valor = $_POST['valor'];
    $categoria = $_POST['categoria'];
    $empresa = $_POST['empresa'];
    $conta = $_POST['conta'];
    $obs = $_POST['obs'];

    $objdao = new MovimentoDAO();

    $ret = $objdao->RealizarMovimento($tipo, $data, $valor, $categoria, $empresa, $conta, $obs);
}
$categorias = $dao_categoria->ConsultarCategoria();
$empresas = $dao_empresa->ConsultarEmpresa();
$contas = $dao_conta->ConsultarConta();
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
                        <h2>Realizar Movimento</h2>
                        <h5>Aqui você poderá realizar seus movimentos de entrada e saída. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="realizar_movimento.php" method="post">
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Tipo do movimento*</label>
                            <select class="form-control" name="tipo" id="tipo">
                                <option value="">Selecione</option>
                                <option value="1">Entrada</option>
                                <option value="2">Saída</option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Data*</label>
                            <input type="date" name="data" class="form-control" placeholder="Coloque a data do movimento" id="data" />
                        </div>

                        <div class="form-group">
                            <label>Valor*</label>
                            <input class="form-control" name="valor" placeholder="Ex. Digite o endereço da empresa (Opcional)" id="valor" />
                        </div>

                    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Categoria*</label>
                            <select class="form-control" name="categoria" id="categoria">
                                <option>Selecione</option>
                                <?php foreach ($categorias as $item) { ?>
                                    <option value="<?= $item['id_categoria'] ?>">
                                        <?= $item['nome_categoria'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>


                        <div class="form-group">
                            <label>Empresa*</label>
                            <select class="form-control" name="empresa" id="empresa">
                                <option>Selecione</option>
                                <?php foreach ($empresas as $item) { ?>
                                    <option value="<?= $item['id_empresa'] ?>">
                                        <?= $item['nome_empresa'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Conta*</label>
                            <select class="form-control" name="conta" id="conta">
                                <option>Selecione</option>
                                <?php foreach ($contas as $item) { ?>
                                    <option value="<?= $item['id_conta'] ?>">
                                        <?= $item['banco_conta'] ?> - <?= $item['agencia_conta'] . ' / ' . $item['numero_conta'] . ' - Saldo: R$ ' . $item['saldo_conta'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>


                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Observação</label>
                            <textarea class="form-control" rows="3" name="obs"></textarea>
                        </div>

                        <button type="submit" name="btn_salvar" onclick="return validarMovimento()" class="btn btn-success">Finalizar lançamento</button>
                    </div>
                </form>
            </div>
        </div>



</body>

</html>