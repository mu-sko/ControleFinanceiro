<?php

class UtilDAO
{

    private static function iniciarSessao()
    {
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public static function CriarSessao($cod, $nome)
    {
        self::iniciarSessao();
        $_SESSION['cod'] = $cod;
        $_SESSION['nome'] = $nome;
    }

    public static function CodigoLogado()
    {
        self::iniciarSessao();
        return $_SESSION['cod'];
    }

    public static function NomeLogado()
    {
        self::iniciarSessao();
        return $_SESSION['nome'];
    }

    public static function Deslogar()
    {
        self::iniciarSessao();
        unset($_SESSION['cod']);
        unset($_SESSION['nome']);
        header('location: login.php');
        exit();
    }

    public static function VerificarLogado()
    {
        self::iniciarSessao();
        if (!isset($_SESSION['cod']) || $_SESSION['cod'] == '') {
            header('location: login.php');
            exit();
        }
    }

    public static function MostrarArray($array)
    {
        echo '<pre>';
        print_r($array);
        echo '</pre>';
    }
}
