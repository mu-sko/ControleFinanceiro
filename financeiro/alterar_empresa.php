<?php
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/EmpresaDAO.php';
$dao = new EmpresaDAO();
if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {



    $idEmpresa = $_GET['cod'];

    $dados = $dao->DetalharEmpresa($idEmpresa);

    if (count($dados) == 0) {
        header('location: consultar_empresa.php');
        exit();
    }
} else if (isset($_POST['btn_salvar'])) {
    $idEmpresa = trim($_POST['cod']);
    $nomeempresa = trim($_POST['nomeempresa']);
    $telefoneempresa = trim($_POST['telefonemepresa']);
    $enderecoempresa = trim($_POST['enderecoempresa']);

    $ret = $dao->AlterarEmpresa($idEmpresa, $nomeempresa, $telefoneempresa, $enderecoempresa);

    header('location: consultar_empresa.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btn_excluir'])) {
    $idEmpresa = trim($_POST['cod']);

    $ret = $dao->ExcluirEmpresa($idEmpresa);

    header('location: consultar_empresa.php?ret=' . $ret);
    exit;
} else {
    header('location: consultar_empresa.php');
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
                        <h2>Alterar Empresa</h2>
                        <h5>Aqui você poderá alterar ou excluir suas empresas. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_empresa.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_empresa'] ?>">
                    <div class="form-group">
                        <label>Nome da empresa *</label>
                        <input class="form-control" id="nome" placeholder="Digite o nome da empresa" name="nomeempresa" value="<?= $dados[0]['nome_empresa'] ?>" />
                    </div>
                    <div class="form-group">
                        <label>Telefone (Opcional)</label>
                        <input class="form-control" placeholder="Digite o telefone da empresa" name="telefonemepresa" value="<?= $dados[0]['telefone_empresa'] ?>" />
                    </div>
                    <div class="form-group">
                        <label>Endereço (Opcional)</label>
                        <input class="form-control" placeholder="Digite o endereço da empresa" name="enderecoempresa" value="<?= $dados[0]['endereco_empresa'] ?>" />
                    </div>
                    <button type="submit" onclick="return validarEmpresa()" class="btn btn-success" name="btn_salvar">Salvar</button>

                    <!-- Inicio da Modal -->
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>
                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão:</h4>
                                </div>
                                <div class="modal-body">
                                    <span>Tem certeza que deseja excluir a empresa:<b> <?= $dados[0]['nome_empresa'] ?> ? </b></span>                                  
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                                    <button class="btn btn-danger" name="btn_excluir">Sim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Fim da Modal   -->

                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>


</body>

</html>