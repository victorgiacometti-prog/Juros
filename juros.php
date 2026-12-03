<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juros</title>
</head>

<style>
    h3{
        
    }

    form, h1, p{
        
        display: flex;
        
        flex-direction: column;
        width: 400px;
        margin-left: 840px;
    }

    body{
        width: 600px;
    
    }
</style>

<body>
    <h1>Calculadora de Juros</h1>
    <form method="post">
        <label>Digite o valor principal: <input type="number" name="valorPrincipal" required></label>
        <p></p>
        <label>Digite a taxa de juros (%) por mês: <input type="float" name="taxaJuros" required></label>
        <p></p>
        <label>Digite o número de meses: <input type="number" name="meses" required></label>
        <p></p>
        <input type="submit" name="calcular" value="Calcular">
        <p></p>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valorPrincipal = $_POST['valorPrincipal'];
    $taxaJuros = $_POST['taxaJuros'];
    $meses = $_POST['meses'];

    $juros = $valorPrincipal * ($taxaJuros / 100) * $meses;

    $total = $juros + $valorPrincipal;

    for ($i = 1; $i <=$meses; $i++) {
        $jurosMensal = $valorPrincipal * ($taxaJuros / 100) * $i;
        echo"O Juros do $i mês é de: $jurosMensal";
        echo "<br>";
    }
    echo "<br>";
    echo "<hr>";
    echo "Valor Inicial: $valorPrincipal <br>";
    echo "Juros: $taxaJuros% ao mês<br>";
    echo "Rendimentos: $jurosMensal <br>";
    echo "<hr>";
    echo "Valor total retornado após o investimento = $total";
    echo "<br>";

    if($taxaJuros <= 0.8){
        echo "Sua taxa de Juros é baixa! <br>";
        echo "Saia da poupança, existem opções melhores como o Tesouro Direto.";
    } else{
        echo "Sua taxa de Juros é interessante!";
    }

    if($meses >= 1200)
        {
            echo "Número Inválido - É improvável que você deixe seu dinheiro rendendo por mais de 100 anos.";
        }

}
?>

