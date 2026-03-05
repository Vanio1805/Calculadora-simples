<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora simples</title>
    <link rel="stylesheet" href="style.css">
</head>
<h1>Calculadora simples</h1>
<div>
    <form action="
    " method="POST">
    <input type="number" name="numero1"> <br>
    <input type="number" name="numero2"> <br>
    <select name="op" id="">
        <option value="soma">Somar</option>
        <option value="subtracao">Subtrair</option>
        <option value="multiplicacao">Multiplicar</option>
        <option value="divisao">Dividir</option>
    </select>
    <input type="submit" value="Calcular">
    
</form>
</div> 

<body>
    
</body>
</html>
<?php 
$num1 = $_POST["numero1"];
$num2 = $_POST["numero2"];
$op = $_POST["op"];
switch($op){
    case 'soma':
        $soma = $num1 + $num2;
        echo("O resultado da soma é: ".$soma);
        break;
    case 'subtracao':
        $subtracao = $num1 - $num2;    
        echo("O resultado da subtração é: ".$subtracao);
        break;
    case 'multiplicacao':
        $multiplicacao = $num1 * $num2;
        echo("O resultado da multiplicação é: ".$multiplicacao);
        break;
    case 'divisao':
        $divisao = $num1 / $num2;
        echo("O resultado da divisão é: ".$divisao);
        break;
}
?>