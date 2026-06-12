<?php
session_start();
 $Email_conta_1="isaque@gmail.com";
   $senha_conta_1="isaque";
$mensagem="";

if(isset($_POST['submit'])){
  $email=$_POST['email'];
  $senha=$_POST['senha'];

  if($email === $Email_conta_1 && $senha=== $senha_conta_1){
    $_SESSION['logado']=true;
    $_SESSION['inicio'] = time();
    header('location:home.php');

  }
  else{

  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libertinus+Mono&display=swap" rel="stylesheet">
<style>
    .libertinus-mono-regular {
  font-family: "Libertinus Mono", monospace;
  font-weight: 400;
  font-style: normal;
  
}
body{
   background-image: url('imagens/Component\ 2\ \(1\).png');
    background-size: cover;               
    background-repeat: no-repeat;          
    background-position: center center;     
    background-attachment: fixed;   
    background-color: #002776; 
min-height: 100vh;
display: flex;
   flex-direction: column; 
    align-items: center;   
    
}

.logo{
    display: block;
margin-bottom: 15px;
width:85px;
 height:114px;
}
.heder{
    flex-direction: column;
    justify-items: center;
  margin-top: 30px;
}.card{
   width: 419px;
   height: 370px;
  margin-top: 20px;
  margin-bottom:30px;
   border-radius: 20px;
   text-align: center;
     box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
}

form{
    padding: 10px;
}

label{
    display: block;
    text-align: left;
    margin-bottom: 5px;
    color: #002776;
    font-weight: bold;
}

input{
    width: 100%;
    height: 40px;
    border: 2px solid #818181;
    border-radius: 5px;
    margin-bottom: 15px;
    padding-left: 10px;
}

.btnEnviar{
    background-color: #E6C700;
    width: 100%;
    height: 45px;
    border: none;
    border-radius: 8px;
    color: #002776;
    font-weight: bold;
    margin-top:30px;
}

.btnEnviar:hover{
    background-color: #d7ba00;
  transform: scale(0.99);
  transition: all 0.4s ease-in-out;
}



@media (min-width: 1529px) {
.card{
   width: 519px;
   height: 395px;
   margin-top: 30px;
}

form{
    padding: 20px;
}

label{
    margin-bottom: 10px;
}

input{
    height: 45px;
    border: 2px solid #818181;
    border-radius: 5px;
    margin-bottom: 20px;
    padding-left: 10px;
}

.btnEnviar{
    height: 50px;
    margin-top:25px;
}

.logo{
width:95px;
 height:124px;
}
h3{
    font-size:30px;
    margin-top:10px;
}
}
</style>
</head>
<body>
<div class="heder">
    <img class="logo" src="imagens/logo seleção 1.png" >
    <h1 class="libertinus-mono-regular" style="color: #E6C700;">Seleção Brasileira</h1>
   
    </div>
    <div class="card">
        <div class="card-body">
            <h2 class="libertinus-mono-regular" style="color: #002776;">Login</h2>
   <form action="index.php" method="post">

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required>

    <label for="senha">Senha</label>
    <input type="password" id="senha" name="senha" required>

    <button type="submit" name="submit" class="btnEnviar">
        Entrar
    </button>
</form>
        </div>
    </div>

     <h3 class="libertinus-mono-regular" style="color: #E6C700;">RUMO AO HEXA!</h3>
</body>
</html>