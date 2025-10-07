<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Testando básico do básico</title>
</head>
<body class="bg-gray-400 flex justify-center h-screen">
        <div class="rounded justify-content">
            <p class="font">olá, <?php 
                $nome = "thales"; 
                $idade = 18;  
                echo "meu nome é ".$nome." e tenho ".$idade. " anos";?>
            </p>
            <p class="text-color:[C6C6C6]"><?php
                $n1 = $_GET["a"]; 
                $n2 = $_GET["b"];
            echo"<h6 class='font-bold' >Valores recebidos da url são: $n1 e $n2</h6>";
            echo"Estudo programação a ".$n1+$n2." meses" ?></p>
        </div>
        <br>
</body>
</html>