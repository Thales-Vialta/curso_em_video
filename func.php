<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Testando Funções aritméticas </title>
</head>
<body class="bg-gray-400 flex justify-center h-screen">
        <div class="rounded justify-content">
            <p><?php
                $v1 = $_GET["x"]; 
                $v2 = $_GET["y"];
            echo"<h5>Valores recebidos da url são: $v1 e $v2</h5>";
            echo"Valor absoluto de $v2 é " .abs($v2)."\n"; 
            echo "<br/>O valor de $v1<sup>$v2</sup> e ".pow($v1,$v2)?></p>
        </div>
        <br>
</body>
</html>