
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juros</title>
</head>

<style>
     h3{
        padding: 0px;
        margin: 0px;
    } 

    hr{
        border: 1px solid #4CAF50;
    }

    label{
        font-size:18px;
    }

    .container-form{
        display: flex;
        justify-content: center;
        align-items: center;

    }

    .filho-border{
        border: 2px solid black;
        border-radius: 10px;
        height: auto;
        padding-top: 20px;
        padding-left: 20px;
        padding-right: 20px;
        padding-bottom: 20px;
        background-color: #dae9c0;
    }

     .filho-caixas{
     border: 1px gray solid;
     border-radius: 10px;
     padding: 5px;
        
    } 

    label,{
        display: flex;
        justify-content: left;
        padding: 10px;
    }

    .submit-button{
        display: flex;
        justify-content: center;
        margin-left: 244px;
        margin-right: 244px;
        background-color: #4CAF50;
        border: 1px solid #4CAF50;
        border-radius: 10px;
        transition: 0.2s;
        cursor: pointer;
        color: white;
        padding: 5px;
        font-size: 18px;
    }
    .submit-button:hover{
        background-color: #ffffff;
        transition: 0.2s;
        color: black;
    }

</style>

<body>
    <div class="container-form">
        
    <h1>Calculadora de Juros</h1>
    </div class="container-form">
    
    <div class="container-form">
    
    <div class="filho-border">
    <form method="post">
        <label>Digite o valor principal: <input class="filho-caixas" type="float" name="valorPrincipal" required></label>
        <p></p>
        <label>Digite a taxa de juros (%) por mês: <input class="filho-caixas" type="float" name="taxaJuros" required></label>
        <p></p>
        <label>Digite o número de meses: <input class="filho-caixas" type="number" name="meses" required></label>
        <p></p>
            <input class="submit-button" type="submit" name="calcular" value="Calcular">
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

    echo "<hr>";

    for ($i = 1; $i <=$meses; $i++) {
         $jurosMensal = $valorPrincipal * ($taxaJuros / 100) * $i;
        echo"<h3>O Juros do $i mês é de: $jurosMensal</h3>";
        
    }
    echo "<br>";
    echo "<hr>";
    echo "Valor Inicial: R$ $valorPrincipal <br>";
    echo "Juros: $taxaJuros% ao mês<br>";
    echo "Rendimentos: R$ $jurosMensal <br>";
    echo "<hr>";
    echo "Valor total retornado após o investimento = R$ $total";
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
