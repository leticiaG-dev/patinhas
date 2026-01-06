<?php
    require_once("../Model/conexao.class.php");
  
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esqueceu sua senha?</title>
    <link rel="stylesheet" type="text/css" href="esqueceuStyle.css">
    <link rel="stylesheet" type="text/css" href="styleMsg.css">
    <link rel="stylesheet" type="text/css" href="troque.css">
     <link rel="stylesheet" type="text/css" href="ult.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
</head>
<body class="conteint">
    <div class="conteiner">
        <div class="primeira-coluna">
            <img src="papel-senha (1).png">
        </div>
        <div class="segunda-coluna">
            <div class="icon-fechar">
                <a href="index.php">
                    <img src="angulo-esquerdo.png">
                </a>
            </div>
            <div class="texto">
                <h1>Recupere sua Senha</h1>
            </div>
            <form action="#" method="POST" id="form-forgot">
                <div class="formulario">
                    <input type="email" name="email" placeholder="E-mail" class="campos" required>
                    <input type="submit" value="Recuperar senha" class="botao">   
                </div>
            </form> <div class="mesagem">
            <p id="msg"></p>
        </div>
        </div>
       
        <script>
                document.getElementById('form-forgot').onsubmit = async function(event) {
                event.preventDefault();
                let email = this.email.value;
                let resp = await fetch('recupereSenha.php', {
                        method: 'POST',
                        headers: {"Content-Type": "application/x-www-form-urlencoded"},
                        body: "email=" + encodeURIComponent(email)
                });
                let txt = await resp.text();
                document.getElementById('msg').innerText = txt;
                }
        </script>
    </div>
</body>
</html>
