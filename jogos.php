<?php
session_start();

$tempo_limite = 180;

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
  header("Location: index.php");
  exit();
}

if (time() - $_SESSION['inicio'] >= $tempo_limite) {
  session_unset();
  session_destroy();

  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jogos</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Libertinus+Mono&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Libertinus+Serif&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Libertinus+Sans&display=swap" rel="stylesheet">
  <style>
    .libertinus-mono-regular {
      font-family: "Libertinus Mono", monospace;
      font-weight: 400;
      font-style: normal;

    }

    .libertinus-serif-regular {
      font-family: "Libertinus Serif", serif;
      font-weight: 400;
      font-style: normal;
    }

    .libertinus-sans-regular {
      font-family: "Libertinus Sans", sans-serif;
      font-weight: 400;
      font-style: normal;
    }

    html, body {
      height: 100%;
    }

    body {
      background-image: url('imagens/Component\ 2\ \(1\).png');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center center;
      background-attachment: fixed;
      background-color: #002776;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      position: relative;
      border-bottom: 2px solid #ffff;
    }

    .navbar-nav {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 30px;
    }

    .link {
      font-size: 20px;
    }


    .perfil {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);

      display: flex;
      align-items: center;
      gap: 8px;

      color: white !important;
      text-decoration: none;
    }

    .linha::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -4px;
      width: 100%;
      height: 5px;
      background-color: #19AE47;
      border-radius: 10px;
    }

    .linha {
      position: relative;
      display: inline-block;
    }

    .main {
      text-align: center;
      padding-top: 50px;
      flex: 1;
    }

    .row-jogo {
      display: flex;
      justify-content: center;
      gap: 40px;
      margin-top: 50px;
      flex-wrap: wrap;
    }

    .card {
      height: 256px;
      width: 306px;
      background-color: #fff;
      border-radius: 15px;
      padding: 20px;
    }

    .linha-jogo {
      height: 2px;
      width: 40px;
      background-color: #131313;
      border-radius: 15px;
      margin-top: 11px;
      margin-right: 10px;
    }

    .linha-jogo-bolinha {
      width: 10px;
      height: 10px;
      background-color: #E6C700;
      border-radius: 50%;
      margin-top: 8px;
      margin-right: 10px;
    }

    .brasil{
      margin-left:10px;
    }

    .contra{
      margin-left: 25px;
    }
    
    .versos{
      margin-left:25px;
      margin-top:-15px;
    }
    
    footer {
      background-color: #001d57;
      border-top: 2px solid #E6C700;
      color: white;
      text-align: center;
      padding: 15px;
      width: 100%;
      margin-top: auto;
    }

    footer p{
      color: #ffffff;
      width: 520px;
      margin: 10px auto;
      text-align: center;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <a class="" href="#"><img src="imagens/logo seleção 1.png" width="40px" height="55px" alt=""></a>
    <div class="navbar-nav">
      <a class="nav-item nav-link link active libertinus-mono-regular" href="home.php">INICIO</a>
      <a class="nav-item nav-link link active libertinus-mono-regular" href="#" style="color:#E6C700;">JOGOS</a>
      <a class="nav-item nav-link link active libertinus-mono-regular" href="convocados.php" >JOGADORES</a>
    </div>
    <a class="nav-link perfil libertinus-mono-regular" href="informacao.php"><img src="imagens/Vector.svg" width="35px"
            height="35px" alt="">Torcedor</a>
  </nav>

  <div class="main">
    <h1 class="libertinus-serif-regular " style="color:#E6C700;">JOGOS RUMO A<span class="linha">O HEXA!</span></h1>
    <h4 class="libertinus-sans-regular " style="color: #fff;margin-top:20px;">Primeira fase da COPA DO MUNDO!</h4>

    <div class="row-jogo">
      <div class="card">
        <div class="row" style="justify-content: center;">
          <div class="linha-jogo"></div>
          <div class="linha-jogo-bolinha"></div>
          <h5 class="libertinus-sans-regular ">Primeiro Jogo</h5>
          <div class="linha-jogo-bolinha" style="margin-left: 10px;"></div>
          <div class="linha-jogo" style="margin-right: 10px;"></div>
        </div>
        <div class="row">
           <div>
            <img src="imagens/image 2.svg" class="brasil  " width="100px" height="110px">
            <h5 class="libertinus-sans-regular">BRASIL</h5>
           </div>
           <img src="imagens/x.svg"width="30px" class="versos">
           <div>
            <img src="imagens/Rectangle 45.svg" class="contra"  width="100px" height="110px">
            <h5 style="margin-left:10px;" class="libertinus-sans-regular">MARROCOS</h5>
           </div>
        </div>
        <p>15/06/2026</p>
        <p>21:00</p>
      </div>

      <div class="card">
        <div class="row" style="justify-content: center;">
          <div class="linha-jogo"></div>
          <div class="linha-jogo-bolinha"></div>
          <h5 class="libertinus-sans-regular ">Segundo Jogo</h5>
          <div class="linha-jogo-bolinha" style="margin-left: 10px;"></div>
          <div class="linha-jogo" style="margin-right: 10px;"></div>
        </div>
        <div class="row">
          <div>
            <img src="imagens/image 2.svg" class="brasil "  width="100px" height="110px">
            <h5 class="libertinus-sans-regular">BRASIL</h5>
           </div>
           <img src="imagens/x.svg"width="30px" class="versos">
           <div>
            <img src="imagens/Rectangle 47.svg" class="contra"  width="100px" height="110px">
            <h5 style="margin-left:10px;" class="libertinus-sans-regular">HAITI</h5>
           </div>
        </div>
        <p>15/06/2026</p>
        <p>21:00</p>
      </div>

      <div class="card">
        <div class="row" style="justify-content: center;">
          <div class="linha-jogo"></div>
          <div class="linha-jogo-bolinha"></div>
          <h5 class="libertinus-sans-regular ">Terceiro Jogo</h5>
          <div class="linha-jogo-bolinha" style="margin-left: 10px;"></div>
          <div class="linha-jogo" style="margin-right: 10px;"></div>
        </div>
        <div class="row">
          <div>
            <img src="imagens/image 2.svg"class="brasil" width="100px" height="110px">
            <h5 class="libertinus-sans-regular">BRASIL</h5>
           </div>
           <img src="imagens/x.svg"width="30px" class="versos">
           <div>
            <img src="imagens/Rectangle 49.svg" class="contra"  width="100px" height="110px">
            <h5 style="margin-left:10px;" class="libertinus-sans-regular">ESCÓCIA</h5>
           </div>
        </div>
        <p>15/06/2026</p>
        <p>21:00</p>
      </div>
    </div>
  </div>

  <footer>
    <p>© 2026 Jornada do Hexa Brasil. Todos os direitos reservados. Dúvidas ou sugestões? Entre em contato pelo e-mail: suporte@jornadadohexa.com Desenvolvido para os apaixonados pela Seleção Brasileira. 🇧🇷</p>
  </footer>

</body>

</html>