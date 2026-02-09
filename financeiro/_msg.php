<?php

if (isset($_GET['ret'])) {
  $ret = $_GET['ret'];
}

if (isset($ret)) {

  switch ($ret) {
    case 0:
      echo '<div class="alert alert-warning">
                                              Preencher o(s) campo(s) obrigatório(s)
                                            </div>';
      break;
    case 1:
      echo '<div class="alert alert-success">
                                              Ação Realizada com Sucesso
                                            </div>';
      break;
    case -1:
      echo '<div class="alert alert-danger">
                                              Ocorreu um erro na operação, tente mais tarde!
                                            </div>';
      break;
    case -2:
      echo '<div class="alert alert-danger">
                                              A senha deve conter no mínimo 6 caracteres
                                            </div>';
      break;
    case -3:
      echo '<div class="alert alert-danger">
                                              Repita as senhas iguais nos campos
                                            </div>';
    case -4:
      echo '<div class="alert alert-danger">
                                             Este registro não poderá ser excluído, pois está em uso!
                                            </div>';
      break;
    case -5:
      echo '<div class="alert alert-info">
                                             Não existe resultado para essa busca!
                                            </div>';
      break;
    case -6:
      echo '<div class="alert alert-danger">
                                             Este email já está cadastrado no sistema!
                                            </div>';
      break;
    case -7:
      echo '<div class="alert alert-danger">
              Usuário não encontrado!
                </div>';
      break;
  }


  // if (isset($ret)) {

  //     if ($ret == 0) {
  //         echo '<div class="alert alert-warning">
  //                       Preencher o(s) campo(s) obrigatório(s)
  //                     </div>';
  //     } else if ($ret == 1) {
  //         echo '<div class="alert alert-success">
  //                       Ação Realizada com Sucesso
  //                     </div>';
  //     } else if ($ret == -1) {
  //         echo '<div class="alert alert-danger">
  //                       Ocorreu um erro na operação, tente mais tarde!
  //                     </div>';
  //     }
  // }
}
