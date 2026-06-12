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

// "Voltar"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['voltar'])) {
  header("Location: home.php");
  exit();
}

// "Encerrar"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['encerrar'])) {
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
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libertinus+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }
        .card{
            width: 419px;
            height: 420px;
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

        .input-group-custom {
            position: relative;
            margin-bottom: 15px;
        }

        input{
            width: 100%;
            height: 40px;
            border: 2px solid #818181;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 30%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #002776;
            background: none;
            border: none;
            font-size: 18px;
            padding: 0;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 30px;
        }

        .btnEnviar{
            background-color: #E6C700;
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 8px;
            color: #002776;
            font-weight: bold;
        }

        .btnEnviar:hover{
            background-color: #d7ba00;
            transform: scale(0.99);
            transition: all 0.4s ease-in-out;
        }

        .btnEncerrar {
            background-color: #DC3545;
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
        }

        .btnEncerrar:hover {
            background-color: #c82333;
            transform: scale(0.99);
            transition: all 0.4s ease-in-out;
        }

        @media (min-width: 1529px) {
            .card{
                width: 519px;
                height: 450px;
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
                padding-right: 40px;
            }

            .button-group {
                margin-top: 25px;
            }

            .btnEnviar {
                height: 50px;
            }

            .btnEncerrar {
                height: 50px;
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
        <h2 class="libertinus-mono-regular" style="color: #002776;">Suas informações</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="isaque@gmail.com" readonly>

            <label for="senha">Senha</label>
            <div class="input-group-custom">
                <input type="password" id="senha" name="senha" value="isaque" readonly>
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <div class="button-group">
                <button type="submit" name="voltar" class="btnEnviar">
                    voltar
                </button>
                <button type="submit" name="encerrar" class="btnEncerrar">
                    encerrar
                </button>
            </div>
        </form>
    </div>
</div>

<h3 class="libertinus-mono-regular" style="color: #E6C700;">RUMO AO HEXA!</h3>

<script>
    function togglePassword() {
        const senhaInput = document.getElementById('senha');
        const toggleBtn = document.querySelector('.toggle-password i');
        
        if (senhaInput.type === 'password') {
            senhaInput.type = 'text';
            toggleBtn.classList.remove('fa-eye');
            toggleBtn.classList.add('fa-eye-slash');
        } else {
            senhaInput.type = 'password';
            toggleBtn.classList.remove('fa-eye-slash');
            toggleBtn.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>
