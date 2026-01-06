<?php
    require_once("../Model/conexao.class.php");
    require_once("../Model/ong.class.php");
    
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

    function ongCard(){
      try{
            $sql = "SELECT * FROM ong WHERE chavePix IS NOT NULL AND chavepix != ''";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->execute();
            $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
                
            return $lista;
        }catch(Exception $e){
            echo "Erro na busca do código: ".$e->getMessage();
        }
   }

   $ongs = ongCard();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="styleAj.css">
    <title>Como posso ajudar</title>
</head>
<body>
   <nav class="navegador">
         <a href="Inicial.php"><img src="Patinhas á vista Guaíba (1).png" class="navegador-inicio"></a> 
         <nav class="navegador-menu">
           <a href="" class="navegador-opcao">Quero Adotar</a>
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
    <div class="titulo">
        <h1>Ajude ONGs parceiras</h1>
        <div class="text">
           <p class="p1">O Brasil enfrenta um grave desafio com o abandono animal: cerca de 30 milhões de cães e gatos estão nas ruas, representando aproximadamente 25% dos cães e 26% dos gatos no país. Além disso, 185 mil pets vivem em abrigos com recursos limitados.</p>
           <p class="p2">Com mais de 20 milhões de cães e 10 milhões de gatos abandonados, sua contribuição pode fazer uma diferença real, salvando vidas e proporcionando lares amorosos para esses animais.</p>
        </div>
        <img src="gatinho.png" >
    </div>
    <div class="ongs">
        <p>Você pode doar valores monetários para auxiliar as ONGs, utilizando a chave PIX divulgada, ou fazer doações de itens físicos entrando em contato com o número de telefone. </p>    
        <div class="anuncio">
        <?php if ($ongs): ?> 
                <?php foreach ($ongs as $row): ?>
                    <div class="card">
                        <div class="descricao">
                           <h1><?php echo htmlspecialchars($row['nome']); ?></h1>  
                           <h6><?php echo htmlspecialchars($row['razaoSocial']); ?></h6> 
                           <div class="dsc">
                              <h4>Chave Pix: <?php echo htmlspecialchars($row['chavePix']); ?></h4>
                              <h4>Telefone para contato: <?php echo htmlspecialchars($row['telefone']); ?></h4> 
                              <p><?php echo htmlspecialchars($row['endereco']); ?></p> 
                           </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhuma ONG disponível no momento.</p>
            <?php endif; ?>
        </div>
    </div>
     <footer class="rodape">
        <p>© 2024 Patinhas à vista - Guaíba - Todos os direitos reservados. Feito com amor para nossos amigos de quatro patas.</p>
    </footer>
</body>
</html>