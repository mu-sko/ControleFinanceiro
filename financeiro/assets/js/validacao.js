function validarMeusDados() {
    var nome = document.getElementById("nome").value;
    var email = $("#email").val();

    if (nome.trim() == '') {
        alert('Preencher o campo NOME!');
        $("#nome").focus();
        return false;
    }

    if (email.trim() == '') {
        alert('Preencher o campo E-MAIL!');
        $("#email").focus();
        return false;
    }
}

function validarCategoria() {
    if ($("#nome").val().trim() == '') {
        alert('Preencher o campo NOME DA CATEGORIA!');
        $("#nome").focus();
        return false;
    }
}

function validarEmpresa() {
    if ($('#nome').val().trim() == '') {
        alert('Preencher o campo NOME DA EMPRESA!');
        $('#nome').focus();
        return false;
    }
}

function validarConta() {
    if ($('#banco').val().trim() == '') {
        alert('Preencher o campo NOME DO BANCO!');
        $('#banco').focus();
        return false;
    }
    if ($('#agencia').val().trim() == '') {
        alert('Preencher o campo AGENCIA!');
        $('#agencia').focus();
        return false;
    }

    if ($('#numero').val().trim() == '') {
        alert('Preencher o campo NÚMERO DA CONTA!');
        $('#numero').focus();
        return false;
    }

    if ($('#saldo').val().trim() == '') {
        alert('Preencher o campo SALDO!');
        $('#saldo').focus();
        return false;
    }
    return true
}

function validarMovimento() {
    if ($('#tipo').val() == '') {
        alert('Selecione o TIPO!');
        $('#tipo').focus();
        return false;
    }

    if ($('#data').val() == '') {
        alert('Selecione a DATA!');
        $('#data'); focus();
        return false;
    }

    if ($('#valor').val() == '') {
        alert('Selecione o VALOR!');
        $('#valor').focus();
        return false;
    }

    if ($('#categoria').val() == '') {
        alert('Selecione a CATEGORIA!');
        $('#categoria').focus();
        return false;
    }

    if ($('#empresa').val() == '') {
        alert('Selecione a EMPRESA!');
        $('#empresa').focus();
        return false;
    }

    if ($('#conta').val() == '') {
        alert('Selecione a CONTA!');
        $('#conta').focus();
        return false;
    }

    return true

}

function validarConsultarPeriodo() {
    if ($('#datainicial').val().trim() == '') {
        alert('Selecione a DATA INICIAL!')
        $('#datainicial').focus();
        return false;
    }

    if ($('#datafinal').val().trim() == '') {
        alert('Selecione a DATA FINAL!')
        $('#datafinal').focus();
        return false
    }
}

function validarLogin() {
    if ($('#email').val().trim() == '') {
        alert('Selecione a EMAIL!')
        $('#email').focus();
        return false;
    }

    if ($('#senha').val().trim() == '') {
        alert('Selecione a SENHA!')
        $('#senha').focus();
        return false;
    }
}

function validarCadastro() {
    if ($('#nome').val().trim() == '') {
        alert('Preencher o campo NOME!')
        $('#nome').focus();
        return false;
    }

    if ($('#email').val().trim() == '') {
        alert('Preencher o campo EMAIL!')
        $('#email').focus();
        return false;
    }

    if ($('#senha').val().trim() == '') {
        alert('Preencher o campo SENHA!')
        $('#senha').focus();
        return false;
    }

    if ($('#senha').val().trim().lenght < 6) {
        alert('a SENHA deverá ter no mínimo 6 caracteres!')
        $('#senha').focus();
        return false;
    }

    if ($('#rsenha').val().trim() == '') {
        alert('Reescreva sua senha!')
        $('#rsenha').focus();
        return false;
    }

    if ($('#senha').val().trim() != $('#rsenha').val().trim()) {
        alert('O campo SENHA e REPETIR SENHA deverão ser iguais')
        $('#rsenha').focus();
        return false;
    }

}