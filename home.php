<?php
session_start();

$tempo_limite = 180; 

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: index.php");
    exit();
}

if ( time() - $_SESSION['inicio'] >= $tempo_limite) {
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}
?><!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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

        body {
            background-image: url('imagens/fundo 1.png');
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

        .section {
            margin-top: 90px;
            margin-left: 50px;
            display: flex;
            flex-direction: column;
            width: 240px;
            text-align: center;
            align-items: center;
        }

        .section h1 {
            text-align: center;
        }

        .section img {
            align-items: center;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .section img:hover {
            transform: scale(1.05);
        }

        .section p {
            font-size: 20px;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            margin-top: 20px;
        }

        .linha-divisor {
            width: 3px;
            height: 650px;
            background: #001d57;

            border-radius: 10px;
            margin: 20px 30px;
        }

        .conteudo {
            padding-top: 10px;
        }

        .linha {
            position: relative;
            display: inline-block;
        }
.card{
  height:256px;
  width:306px;
  background-color: #ffff;
  border: 1px solid #E6C700;
}
        .titulo-card {
            color: #002776;
            width: 220px;
            margin: 10px auto;
            text-align: center;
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


        footer {
            background-color: #001d57;
            border-top: 2px solid #E6C700;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
            width: 100%;
            height: auto;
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
            <a class="nav-item nav-link link active libertinus-mono-regular" href="#" style="color:#E6C700;">INICIO</a>
            <a class="nav-item nav-link link active libertinus-mono-regular" href="jogos.php">JOGOS</a>
            <a class="nav-item nav-link link active libertinus-mono-regular" href="convocados.php"">JOGADORES</a>
        </div>
        <a class="nav-link perfil libertinus-mono-regular" href="informacao.php"><img src="imagens/Vector.svg" width="35px"
                height="35px" alt="">Torcedor</a>
    </nav>
    <div class="main">

        <div class="section">
            <a href="convocados.php" style="text-decoration: none;">
                <img src="imagens/logo seleção 1.svg" width="200" height="300" alt="">
            </a>
            <h1 class="libertinus-mono-regular" style="color:#E6C700;">BRASIL</h1>
            <p class="libertinus-mono-regular" style="color:white;">Seleção Brasileira</p>
        </div>
        <div class="linha-divisor">
        </div>
        <div class="conteudo">

            <h1 class="libertinus-serif-regular " style="color:white;">
                RUMO A<span class="linha">O HEXA!</span>
            </h1>

            <h3 class="libertinus-sans-regular  " style="color:white;margin-top:20px;margin-bottom:50px;">
                Acompanhe tudo da Seleção Brasileira
            </h3>


            <div class="row">
                <div class="card"
                   style="margin-left:20px;">

                    <img src="imagens/neymar-selecao 1.png" width="304px">
                    <h6 class="libertinus-sans-regular titulo-card" style="color: #002776;">Neymar Junior Volta a
                        Seleção Brasileira, Boa sorte Craque!! TRAZ ESSA TAÇA MLK</h6>
                </div>
                <div class="card"
                   style="margin-left:80px;">

                    <img src="imagens/endrickseleção 1.png" width="304px">
    <h6 class="libertinus-sans-regular titulo-card" style="color: #002776;">Menino Endrick, entra e muda o jogo contra a Croacia, com uma assistencia e um penalti!!</h6>
               
                </div>
                <div class="card"
                   style="margin-left: 80px;">

                    <img src="imagens/image 1.png" width="304px">
                        <h6 class="libertinus-sans-regular titulo-card" style="color: #002776;">Joias da Seleção entram e mudam o jgo novamente, Brasil Aplica uma Goleada de 6X2!!</h6>
               
                </div>
            </div>

            <h2 class="libertinus-serif-regular" style="color:#E6C700;margin-top:60px; margin-bottom:20px;">SOBRE O NOSSO
                SITE:</h2>


            <h5 class="libertinus-sans-regular" style="color:white; max-width:800px;">
                Este site é dedicado exclusivamente à Seleção Brasileira e tem como objetivo acompanhar sua trajetória
                rumo ao hexacampeonato da Copa do Mundo. Nele, os torcedores podem visualizar partidas, resultados,
                estatísticas, classificação e informações sobre o elenco, acompanhando cada etapa da campanha do Brasil
                de forma simples, organizada e interativa.
            </h5>
        </div>

    </div>

    <footer>
<p>© 2026 Jornada do Hexa Brasil. Todos os direitos reservados. Dúvidas ou sugestões? Entre em contato pelo e-mail: suporte@jornadadohexa.com Desenvolvido para os apaixonados pela Seleção Brasileira. 🇧🇷</p>
    </footer>
</body>

</html> 