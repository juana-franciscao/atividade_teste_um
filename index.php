<?php
 session_start();

 $host = 'localhost';
 $user = 'root';
 $pass = 'root';
 $db = "sistema_simples";

 $conn = new mysqli($host, $user, $pass, $db);

 if ($conn->connect_error) {
     echo " <script> console.log(' erro na conexão com banco de dado:'); </script>";
 }else{
     echo " <script> console.log('conexão com banco de dado realizada com sucesso:'); </script>";
    }
   

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>tela de login</title>
</head>
<body>
    
    <h1>Bem-vindo à tela de login</h1>

    <form method="POST">

    <label> Usuario</label>
    <input type="text" name="usuario">

    <label> Senha</label>
    <input type="password" name="senha">

    <button type="submit">Entrar</button>
    </form>

</body>
</html>