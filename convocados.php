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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleção Brasileira</title>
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
            background-color: rgba(0, 39, 118, 0.8);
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

        .container-main {
            flex: 1;
            padding: 40px 20px;
        }

        .title-section {
            margin-bottom: 50px;
            text-align: center;
        }

        .title-text h1 {
            color: white;
            font-size: 48px;
            margin: 0;
            font-weight: bold;
            line-height: 1.2;
            font-family: "Libertinus Serif", serif;
        }

        .title-text p {
            color: #E6C700;
            font-size: 24px;
            margin: 10px 0 0 0;
            font-family: "Libertinus Mono", monospace;
        }

        .cbf-logo {
            width: 120px;
            height: auto;
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .player-card {
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .player-card:hover {
            transform: translateY(-5px);
        }

        .card-wrapper {
            width: 100%;
            aspect-ratio: 1 / 1.15;
            border: 2px solid #ffffff;
            border-radius: 12px;
            background: linear-gradient(180deg, #0d5c3a 0%, #1a7c4a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 4px;
            transition: transform 0.2s ease;
        }

        .player-card:hover .card-wrapper {
            transform: scale(1.02);
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .player-name {
            color: white;
            font-size: 16px;
            margin-top: 14px;
            font-weight: 500;
            font-family: "Libertinus Mono", monospace;
            width: 100%;
            text-align: center;
            letter-spacing: 0.3px;
        }

        footer {
            background-color: rgba(0, 39, 118, 0.9);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
            border-top: 2px solid #ffff;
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

        @media (max-width: 768px) {
            .cards-container {
                grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
                gap: 20px;
            }

            .title-text h1 {
                font-size: 36px;
            }

            .title-text p {
                font-size: 18px;
            }

            .player-name {
                font-size: 14px;
            }

        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <a class="" href="#"><img src="imagens/logo seleção 1.png" width="40px" height="55px" alt=""></a>
        <div class="navbar-nav">
            <a class="nav-item nav-link link active libertinus-mono-regular" href="home.php">INICIO</a>
            <a class="nav-item nav-link link active libertinus-mono-regular" href="jogos.php">JOGOS</a>
            <a class="nav-item nav-link link active libertinus-mono-regular" href="#" style="color:#E6C700;">JOGADORES</a>
        </div>
        <a class="nav-link perfil libertinus-mono-regular" href="informacao.php"><img src="imagens/Vector.svg" width="35px"
                height="35px" alt="">Torcedor</a>
    </nav>

    <div class="container-main">
        <div class="title-section">
            <div class="title-text">
                <h1>OS 26 CONVOCADOS:</h1>
                <p>Seleção Brasileira</p>
            </div>
        </div>

        <div class="cards-container">
            <!-- ROW 1 -->
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/alisson.png" alt="Alisson" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Alisson</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/ederson.png" alt="Ederson" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Ederson</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/weverton.png" alt="Weverton" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Weverton</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/AlexSandro.png" alt="Alex Sandro" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Alex Sandro</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/bremer.png" alt="Bremer" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Bremer</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/danilo.png" alt="Danilo" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Danilo</p>
            </div>  

            <!-- ROW 2 -->
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/DouglasSantos.png" alt="Douglas Santos" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Douglas Santos</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/GabrielMagalhaes.png" alt="G.Magalhães" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">G.Magalhães</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/Ibanez.png" alt="Ibañes" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Ibañes</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/LeoPereira.png" alt="Léo Pereira" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Léo Pereira</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/Marquinhos.png" alt="Marquinhos" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Marquinhos</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/Wesley.png" alt="Wesley" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Wesley</p>
            </div>

            <!-- ROW 3 -->
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/BrunoGuimaraes.png" alt="B.Guimarães" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">B.Guimarães</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/casemiro.png" alt="Casemiro" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Casemiro</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/DaniloSantos.png" alt="Danilo Santos" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Danilo Santos</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/fabinho.png" alt="Fabinho" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Fabinho</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/LucasPaqueta.png" alt="Lucas Paquetá" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Lucas Paquetá</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/endrick.png" alt="Endrick" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Endrick</p>
            </div>

            <!-- ROW 4 -->
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/GabrielMartinelli.png" alt="G.Martinelli" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">G.Martinelli</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/IgorThiago.png" alt="Igor Thiago" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Igor Thiago</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/LuizHenrique.png" alt="Luiz Henrique" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Luiz Henrique</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/MatheusCunha.png" alt="Matheus Cunha" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Matheus Cunha</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/neymar.png" alt="Neymar" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Neymar</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/raphinha.png" alt="Raphinha" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Raphinha</p>
            </div>

            <!-- ROW 5 -->
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/rayan.png" alt="Rayan" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Rayan</p>
            </div>
            <div class="player-card">
                <div class="card-wrapper">
                    <img src="imgconvocados/ViniJr.png" alt="Vinícius Jr" class="card-image">
                </div>
                <p class="player-name libertinus-mono-regular">Vinícius Jr</p>
            </div>
        </div>
    </div>

   <footer>
<p>© 2026 Jornada do Hexa Brasil. Todos os direitos reservados. Dúvidas ou sugestões? Entre em contato pelo e-mail: suporte@jornadadohexa.com Desenvolvido para os apaixonados pela Seleção Brasileira. 🇧🇷</p>
    </footer>
</body>

</html>