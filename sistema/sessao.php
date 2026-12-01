<?php
session_start();

// se não fez login volta pro login
if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] !== true) {
    header("Location: index.php");
    exit;
}

// 5 minutos (300 segundos) sem mexer no sistema a sessão expira
if (time() - $_SESSION["ultimo_acesso"] > 300) {
    session_unset();
    session_destroy();
    header("Location: index.php?expirada=1");
    exit;
}

$_SESSION["ultimo_acesso"] = time(); // renova o tempo a cada acesso
?>
