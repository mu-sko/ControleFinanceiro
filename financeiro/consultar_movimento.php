<?php


require_once '../DAO/MovimentoDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

$data_inicial = '';
$data_final = '';
$tipo = '';

if (isset($_POST['btnPesquisar'])) {

    $tipo = $_POST['tipo'];
    $data_inicial = $_POST['datainicial'];
    $data_final = $_POST['datafinal'];

    $dao = new MovimentoDAO();
    $movs = $dao->FiltrarMovimentos($tipo, $data_inicial, $data_final);

    if (count($movs) == 0) {

        $ret = -5;
    }
} else if (isset($_POST['btn_excluir'])) {

    $id_movimento = trim($_POST['cod']);
    $id_conta = trim($_POST['conta']);
    $tipo_movimento = trim($_POST['tipo']);
    $valor_movimento = trim($_POST['valor']);

    $dao = new MovimentoDAO();
    $ret = $dao->ExcluirMovimento($id_movimento, $id_conta, $tipo_movimento, $valor_movimento);

    header('location: consultar_movimento.php?ret=' . $ret);
    exit;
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
                        <?php include_once '_msg.php' ?>
                        <h2>Consultar Movimento</h2>
                        <h5>Aqui você pode consultar todos os movimentos em um determinado período. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form method="post" action="consultar_movimento.php">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tipo do movimento</label>
                            <select class="form-control" name="tipo">
                                <option value="0">Todos</option>
                                <option value="1" <?= $tipo == 1 ? 'selected' : '' ?>>Entrada</option>
                                <option value="2" <?= $tipo == 2 ? 'selected' : '' ?>>Saída</option>

                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data inicial*</label>
                            <input type="date" class="form-control" placeholder="Coloque a data do movimento" id="datainicial" name="datainicial" value="<?= $data_inicial ?>" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Data final*</label>
                            <input type="date" class="form-control" placeholder="Coloque a data do movimento" id="datafinal" name="datafinal" value="<?= $data_final ?>" />
                        </div>
                    </div>

                    <center>
                        <button class="btn btn-info" onclick="return validarConsultarPeriodo()" name="btnPesquisar"> Pesquisar </button>
                    </center>
                </form>
                <hr>
                <?php if (isset($movs) && count($movs) > 0) { ?>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Resultado Encontrado
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Categoria</th>
                                                    <th>Empresa</th>
                                                    <th>Conta</th>
                                                    <th>Valor</th>
                                                    <th>Observação</th>
                                                    <th>Ação</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $total = 0;
                                                for ($i = 0; $i < count($movs); $i++) {
                                                    if ($movs[$i]['tipo_movimento'] == 1) {
                                                        $total = $total + $movs[$i]['valor_movimento'];
                                                    } else {
                                                        $total = $total - $movs[$i]['valor_movimento'];
                                                    }

                                                ?>
                                                    <tr class="odd gradeX">
                                                        <td><?= $movs[$i]['data_movimento']; ?></td>
                                                        <td><?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saída'; ?></td>
                                                        <td><?= $movs[$i]['nome_categoria']; ?></td>
                                                        <td><?= $movs[$i]['nome_empresa']; ?></td>
                                                        <td><?= $movs[$i]['banco_conta'] . ' - ' . $movs[$i]['numero_conta'] . ' / ' . $movs[$i]['agencia_conta']; ?></td>
                                                        <td>R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.'); ?></td>
                                                        <td><?= $movs[$i]['obs_movimento']; ?></td>
                                                        <td>
                                                            <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalExcluir<?= $i ?>">Excluir</a>
                                                            <form method="post" action="consultar_movimento.php">

                                                                <input type="hidden" name="cod" value="<?= $movs[$i]['id_movimento'] ?>">
                                                                <input type="hidden" name="conta" value="<?= $movs[$i]['id_conta'] ?>">
                                                                <input type="hidden" name="tipo" value="<?= $movs[$i]['tipo_movimento'] ?>">
                                                                <input type="hidden" name="valor" value="<?= $movs[$i]['valor_movimento'] ?>">
                                                                <div class="modal fade" id="modalExcluir<?= $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                                                <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão:</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <center><b>Tem certeza que deseja excluir esse movimento? </b></center>
                                                                                <br><br>
                                                                                <b>Data do movimento: </b><?= $movs[$i]['data_movimento'] ?> <br>
                                                                                <b>Tipo do movimento: </b><?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saída'; ?></span> <br>
                                                                                <b>Categoria: </b><?= $movs[$i]['nome_categoria']; ?> <br>
                                                                                <b>Empresa: </b><?= $movs[$i]['nome_empresa']; ?> <br>
                                                                                <b>Conta: </b><?= $movs[$i]['banco_conta'] . ' - ' . $movs[$i]['numero_conta'] . ' / ' . $movs[$i]['agencia_conta']; ?> <br>
                                                                                <b>Valor: </b> R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.'); ?> <br>
                                                                                <b>Observação: </b><?= $movs[$i]['obs_movimento']; ?> <br>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                                                                                <button class="btn btn-danger" name="btn_excluir">Sim</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                        <center>
                                            <label style="color: <?= $total >= 0 ? 'green' : 'red' ?>;">TOTAL: R$ <?= number_format($total, 2, ',', '.'); ?></label>
                                        </center>
                                    </div>

                                </div>
                            </div>
                            <!--End Advanced Tables -->
                        </div>
                    </div>
                <?php } ?>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>