<?php
session_start();

// se não fez login volta pro login
if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] !== true) {
    header("Location: index.php");
    exit;
}
?>
