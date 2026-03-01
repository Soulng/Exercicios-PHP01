<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8"/>
    <title> Atividade Conceitual </title>
</head>



<!-- Exercício 01 -->
<br> <center><h2>Exercício 01 <br></h2></center>
<br> Operações matemáticas básicas <br>
<form method="POST">
    <input type="number" name="A" placeholder="Valor A">
    <input type="number" name="B" placeholder="Valor B">
    <button type="submit"> Calcular </button>
</form>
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


<!-- Exercício 02 -->
<br> <center><h2><br> Exercício 02 <br></h2></center>
<br> Número antecessor e sucessor <br>
<form method="POST">
    <input type="number" name="val_x">
    <button type="submit"> Calcular </button>
</form>
<?php
if (isset($_POST["val_x"])){
    $val_x = $_POST["val_x"];
    echo "Valor digitado: " . $val_x . "<br>";
    echo "Antecessor: " . ($val_x - 1);
    echo "<br>";
    echo "Sucessor: " . ($val_x + 1);
} 
?>


<!-- Exercício 03 -->
<br> <center><h2><br> Exercício 03 <br></h2></center>
<br> Área do Quadrado e seu Perímetro <br>
<form method="POST">
    <input type="number" name="lado">
    <button type="submit"> Calcular </button>
</form>

<?php
if (isset($_POST["lado"])){
    $quadrado = $_POST["lado"];
    echo "Área do quadrado: " . ($quadrado * $quadrado) . "<br>";
    echo "Perímetro do quadrado: " . ($quadrado * 4) . "<br>";
}
?>

<!-- Exercício 04 -->
<br> <center><h2><br> Exercício 04 <br></h2></center>
<br> Calcular a área de um triângulo <br>
<form method="POST">
    <input type="number" name="base" placeholder="Base">
    <input type="number" name="altura" placeholder="Altura">
    <button type="submi"> Calcular </button>
</form>

<?php
if(isset($_POST["base"]) && isset($_POST["altura"]) ){
    $base = $_POST["base"];
    $altura = $_POST["altura"];
    echo"Área do Triângulo: " . (($base * $altura)/2);

}
?>

<!-- Exercício 05 -->
<br> <center><h2><br> Exercício 05 <br></h2></center>
<br> Par ou Impar <br>
<form method="POST">
    <input type="number" name="imp">
    <button type="submit"> Enviar </button>
</form>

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

<!-- Exercício 06 -->
<br> <center><h2><br> Exercício 06 <br></h2></center>
<br> Exibição do maior e menor número digitado <br>
<form method="POST">
    <input type="number" name="x">
    <input type="number" name ="y">
    <input type="number" name ="z">
    <button type="submit"> Enviar </button>
</form>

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

<!-- Exercício 07 -->
<center><h2><br> Exercício 07 <br></h2></center>
<br> Média Aritmética <br>
<form method="POST">
    <input type="number" name="nota_x" placeholder="Nota 01">
    <input type="number" name="nota_y" placeholder="Nota 02">
    <input type="number" name="nota_z" placeholder="Nota 03">
    <button type="submit"> Calcular </button>
</form>

<?php
if(isset($_POST["nota_x"]) && isset($_POST["nota_y"]) && isset($_POST["nota_z"])){
    $nota_x = $_POST["nota_x"];
    $nota_y = $_POST["nota_y"];
    $nota_z = $_POST["nota_z"];

    $media = ($nota_x + $nota_y + $nota_z) / 3;


    if ($media  < 4){
        echo "Sua média foi: " . $media . " Reprovado!";
    }
    if ($media >= 4 && $media < 6) {
        echo "Sua média foi: " . $media . " Recuperação!";
    }
    if ($media >= 6){
        echo "Sua média foi: " . $media . " Aprovado!";
    }

}
?>

<!-- Exercício 08 -->
<center><h2><br> Exercício 08 <br></h2></center>
<br> Desconto salarial <br>
<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome">
    <input type="number" name="salario" placeholder="Digite seu salário" step="0.01" required>
    <button type="submit"> Enviar </button>
</form>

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
</html>