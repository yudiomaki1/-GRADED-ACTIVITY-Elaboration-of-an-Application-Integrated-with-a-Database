<?php 
// Força o PHP a exibir erros na tela
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "../inc/dbinfo.inc";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Portfólio</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .container { max-width: 600px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input[type="text"], input[type="number"], input[type="date"] { width: 100%; padding: 8px; margin: 8px 0 15px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #45a049; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h1>Registro de Ativos</h1>

    <?php
    /* Desliga a quebra fatal da página para podermos ver o erro real */
    mysqli_report(MYSQLI_REPORT_OFF);

    $connection = mysqli_init();
    @mysqli_real_connect($connection, DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE, 3306, NULL, MYSQLI_CLIENT_SSL);

    // Se der erro na conexão, ele exibe aqui
    if (mysqli_connect_errno()) {
        echo "<div style='background: #ffebee; padding: 15px; border-left: 5px solid #f44336; margin-bottom: 20px;'>";
        echo "<h3 style='color: #d32f2f; margin-top: 0;'>Erro de Conexão com o RDS</h3>";
        echo "<p><strong>Detalhe:</strong> " . mysqli_connect_error() . "</p>";
        echo "<p style='font-size: 14px;'>Verifique se a senha/usuário no <code>dbinfo.inc</code> estão corretos, ou se o Security Group do RDS permite acesso na porta 3306.</p>";
        echo "</div>";
    } else {
        /* Se conectar com sucesso, processa o envio do formulário */
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ticker = htmlentities($_POST['TICKER']);
            $valor = htmlentities($_POST['VALOR']);
            $data = htmlentities($_POST['DATA']);

            if (strlen($ticker) && strlen($valor) && strlen($data)) {
                $stmt = $connection->prepare("INSERT INTO INVESTIMENTOS (codigo_ticker, valor_investido, data_aquisicao) VALUES (?, ?, ?)");
                $stmt->bind_param("sds", $ticker, $valor, $data);

                if ($stmt->execute()) {
                    echo "<p style='color: green;'><strong>$ticker</strong> adicionado com sucesso!</p>";
                } else {
                    echo "<p style='color: red;'>Erro ao registrar: " . $connection->error . "</p>";
                }
                $stmt->close();
            }
        }
    }
    ?>

    <?php if (!mysqli_connect_errno()): ?>
        <form action="<?php echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
            <label>Código do Ticker (ex: WZAD11, VALE3):</label>
            <input type="text" name="TICKER" maxlength="10" required>

            <label>Valor Investido (R$):</label>
            <input type="number" step="0.01" name="VALOR" placeholder="1500.50" required>

            <label>Data de Aquisição:</label>
            <input type="date" name="DATA" required>

            <input type="submit" value="Registrar Ativo">
        </form>

        <hr style="margin: 30px 0;">

        <h2>Carteira Atual</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Ticker</th>
                <th>Valor (R$)</th>
                <th>Data</th>
            </tr>
            <?php
            $result = mysqli_query($connection, "SELECT * FROM INVESTIMENTOS");
            if ($result) {
                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id_ativo'] . "</td>";
                    echo "<td><strong>" . $row['codigo_ticker'] . "</strong></td>";
                    echo "<td>" . number_format($row['valor_investido'], 2, ',', '.') . "</td>";
                    echo "<td>" . date('d/m/Y', strtotime($row['data_aquisicao'])) . "</td>";
                    echo "</tr>";
                }
                mysqli_free_result($result);
            } else {
                echo "<tr><td colspan='4'>Tabela não encontrada! Lembre de criá-la no terminal. Erro: " . mysqli_error($connection) . "</td></tr>";
            }
            mysqli_close($connection);
            ?>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
