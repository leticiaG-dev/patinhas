 <?php
    session_start();   
    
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

    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header("Location: /patinhas/View/index.php");
        exit(); 
    }

    $idUsuario = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null; 
    $tipoUsuario = isset($_SESSION['tipo_usuario']) ? $_SESSION['tipo_usuario'] : null; 

    require_once("../Model/conexao.class.php");
    require_once("../Model/animal.class.php");

    function inserir($animal){
            try{
                $sql = "INSERT INTO animal(nome, idade, porte, especie, endereco, sexo, raca, status, descricao, foto, usuario_id, tipo_usuario) 
        VALUES (:nome, :idade, :porte, :especie, :endereco, :sexo, :raca, :status, :descricao, :foto, :usuario_id, :tipo_usuario)";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':nome', $animal->getNome());
                $p_sql->bindValue(':idade', $animal->getIdade());
                $p_sql->bindValue(':especie', $animal->getEspecie());
                $p_sql->bindValue(':porte', $animal->getPorte());
                $p_sql->bindValue(':endereco', $animal->getEndereco());
                $p_sql->bindValue(':sexo', $animal->getSexo());
                $p_sql->bindValue(':raca', $animal->getRaca());
                $p_sql->bindValue(':status', $animal->getStatus());
                $p_sql->bindValue(':descricao', $animal->getDescricao());
                $p_sql->bindValue(':foto', $animal->getFoto());
                $p_sql->bindValue(':usuario_id', $animal->getUsuId());  
                $p_sql->bindValue(':tipo_usuario', $animal->getTipoUsu());
                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao cadastrar animal: ".$e->getMessage();
            }
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['nome']) && !empty($_POST['nome']) &&
               isset($_POST['especie']) && !empty($_POST['especie']) &&
               isset($_POST['sexo']) && !empty($_POST['sexo']) &&
               isset($_POST['idade']) && !empty($_POST['idade']) &&
               isset($_POST['porte']) && !empty($_POST['porte']) &&
               isset($_POST['bairro']) && !empty($_POST['bairro']) &&
               isset($_POST['raca']) && !empty($_POST['raca']) &&
               isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK &&
               isset($_POST['sobre']) && !empty($_POST['sobre'])) {

               $foto = $_FILES['foto'];
               $extensao = pathinfo($foto['name'], PATHINFO_EXTENSION);
               $novoNome = time() . "_" . uniqid() . "." . $extensao;
               $caminho = "uploads/" . $novoNome;
        
               if (move_uploaded_file($foto['tmp_name'], $caminho)) {
               $anima = new Animal();
               $anima->setNome($_POST['nome']);
               $anima->setEspecie($_POST['especie']);
               $anima->setSexo($_POST['sexo']);
               $anima->setIdade($_POST['idade']);
               $anima->setPorte($_POST['porte']);
               $anima->setEndereco($_POST['bairro']);
               $anima->setFoto($caminho);
               $anima->setDescricao($_POST['sobre']);
               $anima->setRaca($_POST['raca']);
               $anima->setStatus("Esperando");
               $anima->setTipoUsu($tipoUsuario);
               $anima->setUsuId($idUsuario);

               if(inserir($anima)){
                   ?>
                        <div id="mensagem" class="mensagem">
                             <p>Anuncio bem sucedido!</p>
                        </div>
                   <?php
               }else{
                 $_SESSION['mensagem'] = "Erro";
                $_SESSION['tipoMensagem'] = "Erro";
               }
            }
            }else{
                $_SESSION['mensagem'] = "Preencha todos os campos";
                $_SESSION['tipoMensagem'] = "Erro";
            }
        }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quero adotar</title>
    <link rel="stylesheet" type="text/css" href="doaStyle.css">
       <link rel="stylesheet" type="text/css" href="styleMsg.css">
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
    <div class="fundo">
        <h1>Cadastre um pet para adoção</h1>
        <p>Preencha os campos com as informações essenciais e obrigatórias (marcadas com *)</p>
        <div class="form">
            <form action="#" METHOD="POST" enctype="multipart/form-data">
                <div class="selecao op">
                    <label>Nome do pet*</label>
                    <div class="inpt">
                        <input type="text" name="nome" id="nome">
                    </div>
                </div>
                <div class="selecao">
                    <div class="selecao sub">
                        <label>Espécie*</label>
                        <div class="inpt">
                            <select name="especie" id="especie">
                                <option value=""> </option>
                                <option value="gato">Gato</option>
                                <option value="cachorro">Cachorro</option>
                                <option value="roedor">Roedor</option>
                            </select>                        
                        </div> 
                    </div>
                </div>
                 <div class="selecao op">
                    <label>Raça*</label>
                    <div class="inpt">
                        <input type="text" name="raca" id="raca">
                    </div>
                </div>
                <div class="selecao">
                    <div class="selecao sub">
                        <label>Sexo*</label>
                        <div class="inpt">
                            <select name="sexo" id="sexo">
                                <option value="0"> </option>
                                <option value="macho">Macho</option>
                                <option value="femea">Fêmea</option>
                            </select>                          
                        </div> 
                    </div>
                </div>
                <div class="selecao">
                    <div class="selecao sub">
                        <label>Idade*</label>
                        <div class="inpt">
                            <select name="idade" id="idade">
                                <option value=" "> </option>
                                <option value="0 a 6 Meses">0 a 6 Meses</option>
                                <option value="7 meses a 1 Ano">7 Meses a 1 Ano</option>
                                <option value="2 a 4 anos">2 a 4 anos</option>
                                <option value="5 a 8 anos">5 a 8 anos</option>
                                <option value="9 a 11 anos">9 a 11 anos</option>
                                <option value="+12 Anos">+12 Anos</option>
                            </select>                           
                        </div> 
                    </div>
                </div>
                <div class="selecao">
                    <div class="selecao sub">
                        <label>Porte*</label>
                        <div class="inpt">
                            <select name="porte" id="porte">
                                <option value="0"> </option>
                                <option value="pequeno">Pequeno</option>
                                <option value="medio">Médio</option>
                                <option value="grande">Grande</option>
                            </select>                 
                        </div> 
                    </div>
                </div>
                 <div class="selecao">
                    <div class="selecao sub">
                        <label>Bairro*</label>
                        <div class="inpt">
                            <select name="bairro" id="bairro">
                                <option value=""> </option>
                                <option value="Centro">Centro</option>
                                <option value="Cohab">Cohab</option>
                                <option value="Columbia City">Columbia City</option>
                                <option value="Parque 35">Parque 35</option>
                                <option value="Colina">Colina</option>
                                <option value="Santa Rita">Santa Rita</option>
                                <option value="Ipê">Ipê</option>
                                <option value="Pedras Brancas">Pedras Brancas</option>
                                <option value="Florida">Florida</option>
                                <option value="São Francisco">São Francisco</option>
                                <option value="Primavera">Primavera</option>
                                <option value="Bom Fim">Bom Fim</option>
                            </select>                 
                        </div> 
                    </div>
                </div>
                <div class="selecao">
                    <div class="selecao sub">
                        <label>Foto*</label>
                        <div class="inpt">
                            <input type="file" name="foto" id="foto" accept="image/*">            
                         </div> 
                    </div>
                </div>
                <div class="seg-secao">
                    <h4>Outras informações</h4>
                </div>
                 <div class="selecao">
                    <div class="selecao sub2">
                        <label>Sobre o pet</label>
                        <p>Insira informações adicionais como: temperamento, condições médicas e comportamento.</p>
                        <div class="inpt">
                            <textarea name="sobre" id="sobre"></textarea>          
                        </div> 
                    </div>
                </div>
                <button type="submit">Anunciar Doação</button>
            </form>
        </div>
        
    </div>
    <footer class="rodape">
        <p>© 2024 Patinhas à vista - Guaíba - Todos os direitos reservados. Feito com amor para nossos amigos de quatro patas.</p>
    </footer>
</body>
</html>