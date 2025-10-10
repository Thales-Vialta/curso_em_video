<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Testando Funções aritméticas </title>
</head>
<body class="bg-gray-400 flex justify-center h-screen">
        <div class=" bg-gray-100 h-fit border-4 border-indigo-600 rounded-sm justify-content hover:bg-sky-500 duration-200">
            <p><?php
                $v1 = $_GET["x"]; 
                $v2 = $_GET["y"];
            echo"<br/>Valores recebidos da url são: $v1 e $v2";
            echo"<br/>Valor absoluto de $v2 é " .abs($v2)."\n"; 
            echo "<br/>O valor de $v1<sup>$v2</sup> e ".pow($v1,$v2);
            echo "<br/>A raíz de $v1 é " .sqrt($v1)." ou arredondando: ".round(sqrt($v1));
            echo "<br/>O valor de $v1 em moeda seria: BRL". number_format($v1,2,',','.'); //ESSENCIAL PRA KCT, formata o número pra o padrão que tu quiser
            
            
            ?></p>
        </div>
        <br>
</body>
</html>