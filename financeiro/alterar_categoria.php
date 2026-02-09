<?php

require_once '../DAO/CategoriaDAO.php';
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

$dao = new CategoriaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {

    $idCategoria = $_GET['cod'];
    $dados = $dao->DetalharCategoria($idCategoria);
    //Se tem alguma Coisa dentro do ARRAY $dados



    if (count($dados) == 0) {
        header('location: consultar_categoria.php');
        exit;
    }
} else if (isset($_POST['btn_salvar'])) {
    $idCategoria = $_POST['cod'];
    $nomecategoria = $_POST['nomecategoria'];
    $ret = $dao->AlterarCategoria($nomecategoria, $idCategoria);

    echo $ret;

    header('location: consultar_categoria.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btn_excluir'])) {
    $idCategoria = $_POST['cod'];
    $ret = $dao->ExcluirCategoria($idCategoria);

    header('location: consultar_categoria.php?ret=' . $ret);
    exit;
} else {
    header('location: consultar_categoria.php');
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

                        <?php
                        include_once '../financeiro/_msg.php'
                        ?>

                        <h2>Alterar categoria</h2>
                        <h5>Aqui você poderá alterar ou excluir suas categorias. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_categoria.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_categoria'] ?>">
                    <div class="form-group">
                        <label>Nome da categoria</label>
                        <input class="form-control" name="nomecategoria" id="nome" maxlength="35" placeholder="Ex. Conta de Luz" value="<?= $dados[0]['nome_categoria'] ?>" />
                    </div>
                    <button type="submit" name="btn_salvar" class="btn btn-success" onclick="return validarCategoria()">Salvar</button>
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
                                    <span>Tem certeza que deseja excluir essa categoria:<b> <?= $dados[0]['nome_categoria'] ?> ? </b></span>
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