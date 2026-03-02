<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8"/>
    <title> Atividade Conceitual </title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            margin: 20px auto;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        h2 {
            margin-top: 0;
            color: #333;
        }

        form {
            margin-top: 10px;
        }

        input {
            padding: 5px;
            margin: 5px 0;
            width: 100%;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background: #2b7cff;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }

        button:hover {
            background: #1f5fd6;
        }

        .resultado {
            margin-top: 10px;
            background: #f0f4ff;
            padding: 10px;
            border-radius: 6px;
        }
    </style>
</head>

<!-- Exercício 01 -->
<div class="card" ID="ex01">
<h2>Exercício 01</h2>
<br> Operações matemáticas básicas <br>
<form method="POST" action="#ex01">
    <input type="number" name="A" placeholder="Valor A">
    <input type="number" name="B" placeholder="Valor B">
    <button type="submit"> Calcular </button>
</form>
<div class="resultado">
<?php
if (isset($_POST["A"]) && isset($_POST["B"])){
    $A = $_POST["A"];
    $B = $_POST["B"];
echo "Adição: $A + $B = " . ($A+$B) . "<br>";
echo "Subtração: $A - $B = " . ($A-$B) . "<br>";
echo "Multiplicação: $A * $B = " . ($A*$B) . "<br>";
echo "Divisão: $A / $B = " . ($A/$B) . "<br>";
}
?>
</div>
</div>

<!-- Exercício 02 -->
<div class="card" ID="ex02">
<h2>Exercício 02</h2>
<br> Número antecessor e sucessor <br>
<form method="POST" action="#ex02">
    <input type="number" name="val_x">
    <button type="submit"> Calcular </button>
</form>
<div class="resultado">
<?php
if (isset($_POST["val_x"])){
    $val_x = $_POST["val_x"];
    echo "Valor digitado: " . $val_x . "<br>";
    echo "Antecessor: " . ($val_x - 1);
    echo "<br>";
    echo "Sucessor: " . ($val_x + 1);
} 
?>
</div>
</div>

<!-- Exercício 03 -->
<div class="card" ID="ex03">
<h2>Exercício 03</h2>
<br> Área do Quadrado e seu Perímetro <br>
<form method="POST" action="#ex03">
    <input type="number" name="lado">
    <button type="submit"> Calcular </button>
</form>
<div class="resultado">
<?php
if (isset($_POST["lado"])){
    $quadrado = $_POST["lado"];
    echo "Tamanho do quadrado: " . $quadrado . "<br>";
    echo "Área do quadrado: " . ($quadrado * $quadrado) . "<br>";
    echo "Perímetro do quadrado: " . ($quadrado * 4) . "<br>";
}
?>
</div>
</div>

<!-- Exercício 04 -->
<div class="card" ID="ex04">
<h2>Exercício 04</h2>
<br> Calcular a área de um triângulo <br>
<form method="POST" action="#ex04">
    <input type="number" name="base" placeholder="Base">
    <input type="number" name="altura" placeholder="Altura">
    <button type="submit"> Calcular </button>
</form>
<div class="resultado">
<?php
if(isset($_POST["base"]) && isset($_POST["altura"]) ){
    $base = $_POST["base"];
    $altura = $_POST["altura"];
    echo"Área do Triângulo: " . (($base * $altura)/2);

}
?>
</div>
</div>

<!-- Exercício 05 -->
<div class="card" ID="ex05">
<h2>Exercício 05</h2>
<br> Par ou Impar <br>
<form method="POST" action="#ex05">
    <input type="number" name="imp">
    <button type="submit"> Enviar </button>
</form>
<div class="resultado">
<?php
if(isset($_POST["imp"])){
    $imp = $_POST["imp"];
    if($imp % 2 == 0){
        echo"O número: ". $imp . " é par";}
        else {
            echo"O número: ". $imp . " é impar";
        }
    }
?>
</div>
</div>

<!-- Exercício 06 -->
<div class="card" ID="ex06">
<h2>Exercício 06</h2>
<br> Exibição do maior e menor número digitado <br>
<form method="POST" action="#ex06">
    <input type="number" name="x">
    <input type="number" name ="y">
    <input type="number" name ="z">
    <button type="submit"> Enviar </button>
</form>
<div class="resultado">
<?php
if(isset($_POST["x"]) && isset($_POST["y"]) && isset($_POST["z"])){
    $x = $_POST["x"];
    $y = $_POST["y"];
    $z = $_POST["z"];
    if ($x > $y && $y>$z) {
        echo "<br>" . $x . " Maior valor";
        echo "<br>" . $z . " Menor valor";
    }
    if ($x > $z && $z>$y) {
        echo "<br>" . $x . " Maior valor";
        echo "<br>" . $y . " Menor valor";
    }
    if ($y > $x && $x>$z) {
        echo "<br>" . $y . " Maior valor";
        echo "<br>" . $z . " Menor valor";
    }
    if ($y > $z && $z>$x) {
        echo "<br>" . $y . " Maior valor";
        echo "<br>" . $x . " Menor valor";
    }
    if ($z > $x && $x>$y) {
        echo "<br>" . $z . " Maior valor";
        echo "<br>" . $y . " Menor valor";
    }
    
    if ($z > $y && $y>$x) {
        echo "<br>" . $z . " Maior valor";
        echo "<br>" . $x . " Menor valor";
    }
    
}
?>
</div>
</div>

<!-- Exercício 07 -->
<div class="card" ID="ex07">
<h2>Exercício 07</h2>
<br> Média Aritmética <br>
<form method="POST" action="#ex07">
    <input type="number" name="nota_x" placeholder="Nota 01">
    <input type="number" name="nota_y" placeholder="Nota 02">
    <input type="number" name="nota_z" placeholder="Nota 03">
    <button type="submit"> Calcular </button>
</form>
<div class="resultado">
<?php
if(isset($_POST["nota_x"]) && isset($_POST["nota_y"]) && isset($_POST["nota_z"])){
    $nota_x = $_POST["nota_x"];
    $nota_y = $_POST["nota_y"];
    $nota_z = $_POST["nota_z"];

    $media = ($nota_x + $nota_y + $nota_z) / 3;


    if ($media  < 4){
        echo "Sua média foi: " . $media . "<br> Reprovado!";
    }
    if ($media >= 4 && $media < 6) {
        echo "Sua média foi: " . $media . "<br> Recuperação!";
    }
    if ($media >= 6){
        echo "Sua média foi: " . $media . "<br> Aprovado!";
    }

}
?>
</div>
</div>

<!-- Exercício 08 -->
<div class="card" ID="ex08">
<h2>Exercício 08</h2>
<br> Desconto salarial <br>
<form method="POST" action="#ex08">
    <input type="text" name="nome" placeholder="Digite seu nome">
    <input type="number" name="salario" placeholder="Digite seu salário" step="0.01" required>
    <button type="submit"> Enviar </button>
</form>
<div class="resultado">
<?php
    if(isset($_POST["nome"]) && isset($_POST["salario"])){
        $nome = $_POST["nome"];
        $salario = str_replace(",", ".", $_POST["salario"]);
        $salario = floatval($salario);
        

        if($salario <= 1621.00) {
            $inss = $salario*0.075;
            $liquido = $salario - $inss;
            $inss = round($inss, 2);
            $liquido = round($liquido, 2);
            echo "Salário Bruto R$: " . $salario . 
            "<br> Desconto do INSS R$: -" . $inss .
            "<br> Salário Líquido R$: " . $liquido;
        }
        if($salario >= 1621.01 && $salario <= 2902.84) {
            $inss = $salario*0.09;
            $liquido = $salario - $inss;
            $inss = round($inss, 2);
            $liquido = round($liquido, 2);
            echo "Salário Bruto R$: " . $salario . 
            "<br> Desconto do INSS R$: -" . $inss .
            "<br> Salário Líquido R$: " . $liquido;

    }
        if($salario >= 2902.85 && $salario <= 4354.27) {
            $inss = $salario*0.12;
            $liquido = $salario - $inss;
            $inss = round($inss, 2);
            $liquido = round($liquido, 2);
            echo "Salário Bruto R$: " . $salario . 
            "<br> Desconto do INSS R$: -" . $inss .
            "<br> Salário Líquido R$: " . $liquido;

}
        if($salario >= 4354.28) {
            $inss = $salario*0.14;
            $liquido = $salario - $inss;
            $inss = round($inss, 2);
            $liquido = round($liquido, 2);
            echo "Salário Bruto R$: " . $salario . 
            "<br> Desconto do INSS R$: -" . $inss .
            "<br> Salário Líquido R$: " . $liquido;
}
}
?>
</div>
</div>

</html>