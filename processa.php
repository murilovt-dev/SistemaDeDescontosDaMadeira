<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php

// pegando os dados que vieram do formulário
$nome = $_POST["txtNome"];
$valorCompra = $_POST["txtValorCompra"];
$formaPagamento = $_POST["cmbPag"];

// desconto começa em zero, vai mudar dependendo do pagamento
$desconto = 0;

// verifico qual forma de pagamento foi escolhida e calculo o desconto certo
if ($formaPagamento == "deposito") {
    $desconto = $valorCompra * 0.10; // depósito tem 10% de desconto

} elseif ($formaPagamento == "boleto") {
    $desconto = $valorCompra * 0.08; // boleto tem 8% de desconto

} elseif ($formaPagamento == "cartaoCredito") {
    $desconto = 0; // cartão não tem desconto nenhum
}

// calculo o valor final subtraindo o desconto
$valorFinal = $valorCompra - $desconto;

// mostro o resultado para o usuário
echo "<h1>Madeira e Cia Ltda.</h1>";
echo "<h2>Resultado da compra</h2>";

echo "<p><strong>Cliente:</strong> $nome</p>";
echo "<p><strong>Valor original:</strong> R$ " . number_format($valorCompra, 2, ',', '.') . "</p>";
echo "<p><strong>Desconto:</strong> R$ " . number_format($desconto, 2, ',', '.') . "</p>";
echo "<p><strong>Valor final:</strong> R$ " . number_format($valorFinal, 2, ',', '.') . "</p>";

echo "<br>";
echo "<a href='index.html'>← Voltar ao formulário</a>";

?>

</div>

</body>
</html>

<?php
/*
    COMENTÁRIO REFLEXIVO:

    No código original, os percentuais de desconto estavam trocados:
    o boleto estava com 10% e o depósito com 8%, sendo que devia ser o contrário.
    Corrigi isso colocando 0.10 para depósito e 0.08 para boleto.

    Outro erro era que a mensagem não mostrava o valor final depois do desconto.
    Resolvi criando a variável $valorFinal = $valorCompra - $desconto
    e exibindo ela junto com os outros dados.

    Usei o number_format() para formatar os valores com 2 casas decimais
    e com vírgula como separador decimal, que é o padrão aqui no Brasil.
*/
?>