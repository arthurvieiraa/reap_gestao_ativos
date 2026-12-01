<?php
require "sessao.php";
require "config/conexao.php";

$resultado = $conn->query("SELECT * FROM fornecedor ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>
    <div class="container">
        <div class="menu">
            <a href="principal.php">Início</a>
            <a href="fornecedores.php">Fornecedores</a>
            <a href="ativos.php">Ativos</a>
            <a href="sair.php" class="sair">Sair</a>
        </div>

        <h1>Fornecedores</h1>

        <a href="model/cadastrar_fornecedor.php" class="botao">+ Novo fornecedor</a>

        <table>
            <tr>
                <th>Nome</th>
                <th>CNPJ</th>
                <th>Telefone</th>
            </tr>
            <?php while ($row = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["nome"]); ?></td>
                    <td><?php echo htmlspecialchars($row["cnpj"]); ?></td>
                    <td><?php echo htmlspecialchars($row["telefone"]); ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
