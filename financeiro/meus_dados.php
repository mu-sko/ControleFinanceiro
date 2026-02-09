<?php

require_once '../DAO/UsuarioDAO.php';

require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();

$objdao = new UsuarioDAO();


if (isset($_POST['btn_salvar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    // instaciou a classe e criou o objeto

    // consumindo um método e o ret armazena o retorno
    $ret = $objdao->SalvarMeusDados($nome, $email);
}

$dados = $objdao -> CarregarMeusDados();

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

                        <h2>Meus Dados</h2>
                        <h5>Nesta página, você poderá alterar seus dados. </h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form method="post" action="meus_dados.php">
                    <div class="form-group">
                        <label>Nome</label>
                        <input class="form-control" placeholder="Digite o seu nome" id="nome" name="nome" value='<?= $dados[0]['nome_usuario'] ?>'/>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input class="form-control" placeholder="Digite o seu email" type="email" id="email" name="email" value='<?= $dados[0]['email_usuario'] ?>'/>
                    </div>

                    <button type="submit" class="btn btn-success" name="btn_salvar" onclick="return validarMeusDados()">Salvar</button>
                </form>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>

</body>

</html>