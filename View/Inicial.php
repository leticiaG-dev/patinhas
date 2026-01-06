<?php
 if (isset($_GET['pesquisa']) && !empty(trim($_GET['pesquisa']))) {
       $termo = trim($_GET['pesquisa']);
        try {
            header('Location: animal.php?idAdocao=' . $termo);
            exit;
        } catch (Exception $e) {
            echo "Erro na busca: " . $e->getMessage();
            return false;
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patinhas á vista - Guaíba</title>
    <link rel="stylesheet" type="text/css" href="styleIn.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
</head>
<body>
   <nav class="navegador">
         <a href="Inicial.php"><img src="Patinhas á vista Guaíba (1).png" class="navegador-inicio"></a> 
         <nav class="navegador-menu">
           <a href="queroAdotar.php" class="navegador-opcao">Quero Adotar</a>
           <a href="queroDoar.php" class="navegador-opcao">Quero Doar</a>
           <a href="ajudar.php" class="navegador-opcao">Como Posso ajuar?</a>
           <a href="blog.php" class="navegador-opcao">Blog</a>
           <nav class="navegador-pesquisar">
             <form action="" method="get">
                <input type="submit" value="🔍︎" class="botao-pesquisar"  name="botao-pesquisa" >              
                <input type="search" name="pesquisa" placeholder="ID"class="botao-pesquisa">
               </form>
           </nav>
           <a href="usuario.php">
             <img src="usuario-icon.png" class="navegador-usuario" width="40px" height="40px">
           </a>
        </nav> 
    </nav>    
    <main class="corpo">
        <div>
            <h1 class="corpo-titulo">Adote um animal!</h1>
            <p class="corpo-texto">O site patinhas a vista é uma iniciativa para o incentivo da adoção na região de Guíba.</p>
            <p class="corpo-texto">Sua jornada de amor e companheirismo começa aqui. 
                Centenas de patinhas estão ansiosas para encontrar um lar cheio de carinho.
                <b> Mude um destino. Adote.</b></p>
                <div class="corpo-opcoes">
                    <p class="corpo-subtitulo">Encontre um amigo ou divulgue um animal para adoção!</p>
                    <input type="button" id="adt" value="Adote" class="corpo-botao">
                    <input type="button" id="divu" value="Divulgue" class="corpo-botao" href="queroDoar.php">
                </div>
        </div>
        <script>
            document.getElementById('adt').addEventListener('click', function() {
                window.location.href = 'queroAdotar.php';  
            });
            document.getElementById('divu').addEventListener('click', function(){
                window.location.href = 'queroDoar.php';
            })
        </script>
        <div class="corpo-imagem">
                <img src="Patinhas.png">
            </div>
    </main>
    <footer class="rodape">
        <p>© 2024 Patinhas à vista - Guaíba - Todos os direitos reservados. Feito com amor para nossos amigos de quatro patas.</p>
    </footer>
</html>