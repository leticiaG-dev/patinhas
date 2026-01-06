<?php
    require_once("../Model/conexao.class.php");
    require_once("../Model/usuario.class.php");
    require_once("../Model/ong.class.php");
    require_once("../Controller/usuarioDAO.class.php");
    require_once("../Controller/ongDAO.class.php");
    session_start();
    

    function inserir($ong){
            try{
                $sql = "INSERT INTO ong(email, telefone, nome, endereco, nomeResponsavel, cpf, razaoSocial, senha) 
                VALUES (:email, :telefone, :nome, :endereco, :nomeResponsavel, :cpf,:razaoSocial, :senha)";
                $p_sql = Conexao::getInstance()->prepare($sql);
                $p_sql->bindValue(':email', $ong->getEmail());
                $p_sql->bindValue(':telefone', $ong->getTelefone());  
                $p_sql->bindValue(':nome', $ong->getNome());  
                $p_sql->bindValue(':endereco', $ong->getEndereco());
                $p_sql->bindValue(':nomeResponsavel', $ong->getNomeResponsavel());
                $p_sql->bindValue(':cpf', $ong->getCpf());
                $p_sql->bindValue(':razaoSocial', $ong->getRazaoSocial());
                $p_sql->bindValue(':senha', $ong->getSenha());

                return $p_sql->execute();
            }catch(Exception $e){
                echo "Erro ao cadastrar animal: ".$e->getMessage();
            }
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['cidadao-nome']) && !empty($_POST['cidadao-nome']) &&
               isset($_POST['cidadao-dt']) && !empty($_POST['cidadao-dt']) &&
               isset($_POST['cidadao-telefone']) && !empty($_POST['cidadao-telefone']) &&
               isset($_POST['cidadao-email']) && !empty($_POST['cidadao-email']) &&
               isset($_POST['cidadao-cpf']) && !empty($_POST['cidadao-cpf']) &&
               isset($_POST['cidadao-bairro']) && !empty($_POST['cidadao-bairro']) &&
               isset($_POST['cidadao-senha']) && !empty($_POST['cidadao-senha'])) {
        

                    $usu = new Usuario();

                    $usu->setNome($_POST['cidadao-nome']);
                    $usu->setDt($_POST['cidadao-dt']);
                    $usu->setEndereco($_POST['cidadao-bairro']);
                    $usu->setTelefone($_POST['cidadao-telefone']);
                    $usu->setEmail($_POST['cidadao-email']);
                    $usu->setCpf($_POST['cidadao-cpf']);
                    $usu->setSenha($_POST['cidadao-senha']);

                    $dao = new usuarioDAO();

                    if($dao->inserir($usu) != NULL);
                
            
            }else if(isset($_POST['ong-nomeInst']) && !empty($_POST['ong-nomeInst'])
            && isset($_POST['ong-razao']) && !empty($_POST['ong-razao'])
            && isset($_POST['ong-telefone']) && !empty($_POST['ong-telefone'])
            && isset($_POST['ong-email']) && !empty($_POST['ong-email'])
            && isset($_POST['ong-bairro']) && !empty($_POST['ong-bairro'])
            && isset($_POST['ong-cpf']) && !empty($_POST['ong-cpf'])
            && isset($_POST['ong-nomeRes']) && !empty($_POST['ong-nomeRes'])
            && isset($_POST['ong-senha']) && !empty($_POST['ong-senha'])){
                    $ong = new Ong();

                    $ong->setEmail($_POST['ong-email']);
                    $ong->setEndereco( $_POST['ong-bairro']);
                    $ong->setTelefone($_POST['ong-telefone']);
                    $ong->setNome($_POST['ong-nomeInst']);
                    $ong->setNomeResponsavel($_POST['ong-nomeRes']);
                    $ong->setCpf($_POST['ong-cpf']);
                    $ong->setRazaoSocial($_POST['ong-razao']);
                    $ong->setSenha($_POST['ong-senha']);

                    inserir($ong);
            }
        }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadstro de usuário</title>
    <link rel="stylesheet" type="text/css" href="CadstroStyle.css">
    <link rel="stylesheet" type="text/css" href="styleMsg.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
</head>
<body>
    <div class="conteiner">
            <div class="content firt-content">
                <div class="primeira-coluna">
                    <h1 class="titulo">Bem-Vindo!</h1>
                    <p class="subtitulo">Esta é a opção de cadastro de ONG</p>
                    <p class="subtitulo sub1">Clique aqui para criar sua conta</p>
                    <input type="button" value="Cadastrar ONG" id="signci" class="btn">
                </div>
                <div class="segunda-coluna">
                    <div class="icon-fechar">
                        <h1>Cadastre uma Conta</h1>
                        <a href="index.php">
                           <img src="angulo-direito.png">
                       </a>
                    </div>
                    <h3 class="subtitulo-1">Cidadão</h3>
                    <p class="subtitulo-1">Preencha com suas informações os campos abaixo</p>

                    <form method="POST" action="#" class="formulario-cidadao"> 
                    <input type="text" name="cidadao-nome" class="campo" placeholder="Nome">
                    <input type="date" name="cidadao-dt" class="campo" placeholder="Data de Nascimento" >
                    <input type="number" name="cidadao-telefone" class="campo"  placeholder="Telefone">
                    <input type="email" name="cidadao-email" class="campo"  placeholder="E-mail">
                    <input type="number" name="cidadao-cpf" class="campo" placeholder="CPF">
                    <input type="text" name="cidadao-bairro" class="campo" placeholder="Bairro">
                    <input type="password" name="cidadao-senha" class="campo"  placeholder="Senha">
                    <div class="botoes-1">
                        <input type="submit" class="btn-op" value="Cadastrar">
                        <input type="reset" class="btn-op" value="Limpar">
                    </div>
                    </form>
                </div>
            </div>
            <div class="content second-content">
                <div class="primeira-coluna">            
                   <h1 class="titulo">Bem-Vindo!</h1>
                   <p class="subtitulo">Esta é a opção de cadastro de cidadão</p>
                   <p class="subtitulo sub1">Clique aqui para criar sua conta</p>
                   <input type="button" value="Cadastrar Cidadao" id="signon" class="btn">
                </div>
                <div class="segunda-coluna"> 
                    <div class="icon-fechar">
                       <h1>Cadastre uma Conta</h1>
                        <a href="index.php">
                           <img src="angulo-direito.png">
                        </a>
                    </div>
                    <p class="subtitulo-2">Preencha com suas informações os campos abaixo</p>
                      
                    <form action="#" method="POST" class="formulario-ong">
                      <input type="text" name="ong-nomeInst"  class="campo" placeholder="Nome da Instituoção">
                      <input type="text" name="ong-razao"  class="campo" placeholder="Razão social">
                      <input type="number" name="ong-telefone"  class="campo"  placeholder="Telefone">
                      <input type="email" name="ong-email"  class="campo"  placeholder="E-mail">
                      <input type="text" name="ong-bairro"  class="campo" placeholder="Bairro">
                      <input type="number" name="ong-cpf"  class="campo"  placeholder="CPF do responsável">
                      <input type="text" name="ong-nomeRes"  class="campo" placeholder="Nome do responsável">
                      <input type="password" name="ong-senha"  class="campo" placeholder="Senha">
                      <div class="botoes-2">
                      <input type="submit"  class="btn-op" value="Cadastrar">
                      <input type="reset"  class="btn-op" value="Limpar">
                    </div>
                    </form>
                </div>
            </div>  
        </div> 
    </div>
    <script src="app.js"></script>
</body>
</html>