<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <!-- Objetivo - 2 If - 1 for -->

    <!-- if -> Masculino - Feminino
    if -> produto maior ou menor quantidade
    if -> valor do produto 
    
    if -> Pizzaria -> Números de Pizzas feitas no mês >= 300 (Empresa Saudavel)
    if -> Pizzaria -> 
    for -> calcula a quantidade de pizza x o preço de cada uma -->

    <form method="post">
    <label>Digite seu nome: <input type="name" name="nome" required> </label>
    <p></p>
    <label>Digite seu CPF: <input type="text" name="cpf" required > </label>
    <p></p>
    <label>Quantas pizzas você quer? <input type="number" name="quantidadePizza" required> </label>
    <p></p>
    <select name="sabor1" required>
        <option>Sabores:</option>
        <option value="frango">Frango</option>
        <option value="marguerita">Marguerita</option>
        <option value="quatroqueijos">4 Queijos</option>
        <option value="fernando">Fernando</option>
        <option value="calabresa">Calabresa</option>
    </select>
    <p></p>

    <label>Deseja Escolher outro sabor? <br> Clique aqui -> <input type="radio" name="outroSabor" value="Sim">Sim<input type="radio" name="outroSabor" value="Não">Não</label>
    <p></p>

    <input type="submit" name="enviar">
    </form>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $quantidadePizza = $_POST['quantidadePizza'];
    $sabor1 = $_POST['sabor1'];

    $outroSabor = $_POST['outroSabor'];

    for ($i = 0; $i < $quantidadePizza; $i++) {

    ?>
    <!DOCTYPE html>
<html lang="pt-br">
    <select name="sabor2" required>
        <option>Sabores:</option>
        <option value="frango">Frango</option>
        <option value="marguerita">Marguerita</option>
        <option value="quatroqueijos">4 Queijos</option>
        <option value="fernando">Fernando</option>
        <option value="calabresa">Calabresa</option>
    </select>
    <p></p>

    <input type="submit" name="enviar">
    <p></p>
    </html>

    <?php
    
        }
         $sabor2 = $_POST['sabor2'];
        
    }




    // if ($outroSabor == 'Sim'){
        ?>
        <!-- Quantas pizzas você quer? <input type="number" name="quantidadePizza" required> </label>
    <p></p>
    <select name="sabor" required>
        <option>Sabores:</option>
        <option value="frango">Frango</option>
        <option value="marguerita">Marguerita</option>
        <option value="quatroqueijos">4 Queijos</option>
        <option value="fernando">Fernando</option>
        <option value="calabresa">Calabresa</option>
    </select>
    <p></p>

    <label>Deseja Escolher outro sabor? <br> Clique aqui -> <input type="radio" name="outroSabor" value="Sim">Sim<input type="radio" name="outroSabor" value="Não">Não</label>
    <p></p>

    <input type="submit" name="enviar">
    <p></p> -->

    <?php
    // }else{
    //     echo "Nome: $nome";
    //     echo "<br>CPF: $cpf";
    //     echo "<br>Quantidade de Pizzas: $quantidadePizza";
    //     echo "<br>Sabor: $sabor";
    // }


// }


?>