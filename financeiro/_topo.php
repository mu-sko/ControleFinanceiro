<?php
require_once '../DAO/UsuarioDAO.php';
?>
<nav class="navbar navbar-default navbar-cls-top " role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="inicial.php">Financeiro</a> 
            </div>
  <div style="color: white;
padding: 15px 50px 5px 50px;
float: right;
font-size: 16px;">Olá, <?php echo UtilDAO::NomeLogado(); ?>! Dúvidas ligue para: (43) 99853-7020 <i class="fa fa-phone-solid fa-2x"></i> </div>
        </nav>