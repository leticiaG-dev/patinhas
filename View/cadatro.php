<?php
session_start();
require_once("../Model/conexao.class.php");
require_once("../Model/usuario.class.php");
require_once("../Model/ong.class.php");
require_once("../Controller/usuarioDAO.class.php");
require_once("../Controller/ongDAO.class.php");

/**
 * Mensagens para a interface
 */
$mensagem = '';
$tipoMensagem = ''; // 'Sucesso' ou 'Erro'

/**
 * Verifica se o email já existe em usuario ou ong
 */
function emailExiste(string $email): bool {
    $sql = "SELECT COUNT(*) as total FROM (
                SELECT email FROM usuario WHERE email = :email
                UNION ALL
                SELECT email FROM ong WHERE email = :email2
            ) AS u";
    $stmt = Conexao::getInstance()->prepare($sql);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':email2', $email, PDO::PARAM_STR);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return (isset($row['total']) && (int)$row['total'] > 0);
}

/**
 * Insere um usuário cidadão no banco (retorna true/false)
 */
function inserirUsuario(Usuario $usu): bool {
    try {
        $sql = "INSERT INTO usuario (nome, dtNascimento, endereco, telefone, email, cpf, senha)
                VALUES (:nome, :dtNascimento, :endereco, :telefone, :email, :cpf, :senha)";
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(':nome', $usu->getNome(), PDO::PARAM_STR);
        $p_sql->bindValue(':dtNascimento', $usu->getDt(), PDO::PARAM_STR);
        $p_sql->bindValue(':endereco', $usu->getEndereco(), PDO::PARAM_STR);
        $p_sql->bindValue(':telefone', $usu->getTelefone(), PDO::PARAM_STR);
        $p_sql->bindValue(':email', $usu->getEmail(), PDO::PARAM_STR);
        $p_sql->bindValue(':cpf', $usu->getCpf(), PDO::PARAM_STR);
        $p_sql->bindValue(':senha', $usu->getSenha(), PDO::PARAM_STR);
        return $p_sql->execute();
    } catch (Exception $e) {
        // Em produção, logar $e->getMessage() ao invés de exibir
        return false;
    }
}

/**
 * Insere uma ONG no banco (retorna true/false)
 */
function inserirOng(Ong $ong): bool {
    try {
        $sql = "INSERT INTO ong (email, telefone, nome, endereco, nomeResponsavel, cpf, razaoSocial, senha)
                VALUES (:email, :telefone, :nome, :endereco, :nomeResponsavel, :cpf, :razaoSocial, :senha)";
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(':email', $ong->getEmail(), PDO::PARAM_STR);
        $p_sql->bindValue(':telefone', $ong->getTelefone(), PDO::PARAM_STR);
        $p_sql->bindValue(':nome', $ong->getNome(), PDO::PARAM_STR);
        $p_sql->bindValue(':endereco', $ong->getEndereco(), PDO::PARAM_STR);
        $p_sql->bindValue(':nomeResponsavel', $ong->getNomeResponsavel(), PDO::PARAM_STR);
        $p_sql->bindValue(':cpf', $ong->getCpf(), PDO::PARAM_STR);
        $p_sql->bindValue(':razaoSocial', $ong->getRazaoSocial(), PDO::PARAM_STR);
        $p_sql->bindValue(':senha', $ong->getSenha(), PDO::PARAM_STR);
        return $p_sql->execute();
    } catch (Exception $e) {
        // Em produção, logar $e->getMessage() ao invés de exibir
        return false;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---------- Cadastro Cidadão ----------
    if (
        isset($_POST['cidadao-nome'], $_POST['cidadao-dt'], $_POST['cidadao-telefone'],
              $_POST['cidadao-email'], $_POST['cidadao-cpf'], $_POST['cidadao-bairro'], $_POST['cidadao-senha'])
    ) {
        $nome = trim($_POST['cidadao-nome']);
        $dt = trim($_POST['cidadao-dt']);
        $telefone = trim($_POST['cidadao-telefone']);
        $email = trim($_POST['cidadao-email']);
        $cpf = trim($_POST['cidadao-cpf']);
        $bairro = trim($_POST['cidadao-bairro']);
        $senha = $_POST['cidadao-senha'];

        // Validações básicas
        if ($nome === '' || $dt === '' || $telefone === '' || $email === '' || $cpf === '' || $bairro === '' || $senha === '') {
            $mensagem = "Preencha todos os campos do cadastro de cidadão.";
            $tipoMensagem = "Erro";
        } elseif (strlen($senha) < 8) {
            $mensagem = "Escolha uma senha com pelo menos 8 caracteres.";
            $tipoMensagem = "Erro";
        } elseif (emailExiste($email)) {
            $mensagem = "Email já cadastrado.";
            $tipoMensagem = "Erro";
        } else {
            // Monta objeto e insere
            $usu = new Usuario();
            $usu->setNome($nome);
            $usu->setDt($dt);
            $usu->setEndereco($bairro);
            $usu->setTelefone($telefone);
            $usu->setEmail($email);
            $usu->setCpf($cpf);
            $usu->setSenha($senha); // será hasheada na função inserirUsuario

            $ok = inserirUsuario($usu);
            if ($ok) {
                $mensagem = "Cadastro de cidadão realizado com sucesso.";
                $tipoMensagem = "Sucesso";
                // Redirecionar para login (opcional)
                header("Location: index.php");
                exit;
            } else {
                $mensagem = "Erro ao cadastrar cidadão. Tente novamente.";
                $tipoMensagem = "Erro";
            }
        }
    }
    // ---------- Cadastro ONG ----------
    elseif (
        isset($_POST['ong-nomeInst'], $_POST['ong-razao'], $_POST['ong-telefone'],
              $_POST['ong-email'], $_POST['ong-bairro'], $_POST['ong-cpf'],
              $_POST['ong-nomeRes'], $_POST['ong-senha'])
    ) {
        $nomeInst = trim($_POST['ong-nomeInst']);
        $razao = trim($_POST['ong-razao']);
        $telefone = trim($_POST['ong-telefone']);
        $email = trim($_POST['ong-email']);
        $bairro = trim($_POST['ong-bairro']);
        $cpf = trim($_POST['ong-cpf']);
        $nomeRes = trim($_POST['ong-nomeRes']);
        $senha = $_POST['ong-senha'];

        // Validações básicas
        if ($nomeInst === '' || $razao === '' || $telefone === '' || $email === '' || $bairro === '' || $cpf === '' || $nomeRes === '' || $senha === '') {
            $mensagem = "Preencha todos os campos do cadastro de ONG.";
            $tipoMensagem = "Erro";
        } elseif (strlen($senha) < 8) {
            $mensagem = "Escolha uma senha com pelo menos 8 caracteres.";
            $tipoMensagem = "Erro";
        } elseif (emailExiste($email)) {
            $mensagem = "Email já cadastrado.";
            $tipoMensagem = "Erro";
        } else {
            $ong = new Ong();
            $ong->setEmail($email);
            $ong->setEndereco($bairro);
            $ong->setTelefone($telefone);
            $ong->setNome($nomeInst);
            $ong->setNomeResponsavel($nomeRes);
            $ong->setCpf($cpf);
            $ong->setRazaoSocial($razao);
            $ong->setSenha($senha); // será hasheada na função inserirOng

            $ok = inserirOng($ong);
            if ($ok) {
                $mensagem = "Cadastro de ONG realizado com sucesso.";
                $tipoMensagem = "Sucesso";
                // Redirecionar para login (opcional)
                header("Location: index.php");
                exit;
            } else {
                $mensagem = "Erro ao cadastrar ONG. Tente novamente.";
                $tipoMensagem = "Erro";
            }
        }
    } else {
        // Nenhum dos formulários com todos os campos foi submetido (pode ser envio parcial)
        // Não setamos mensagem para não sobrescrever mensagens válidas já definidas.
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuário</title>
    <link rel="stylesheet" type="text/css" href="CadstroStyle.css">
    <link rel="stylesheet" type="text/css" href="styleMsg.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
</head>
<body>
    <div class="conteiner">
        <?php if ($mensagem !== ''): ?>
            <div id="mensagem" class="mensagem <?php echo htmlspecialchars($tipoMensagem); ?> show">
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            </div>
        <?php endif; ?>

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
                       <img src="angulo-direito.png" alt="fechar">
                   </a>
                </div>
                <h3 class="subtitulo-1">Cidadão</h3>
                <p class="subtitulo-1">Preencha com suas informações os campos abaixo</p>
                <form method="POST" action="#" class="formulario-cidadao" autocomplete="off"> 
                    <input type="text" name="cidadao-nome" class="campo" placeholder="Nome" required>
                    <input type="date" name="cidadao-dt" class="campo" placeholder="Data de Nascimento" required>
                    <input type="text" name="cidadao-telefone" class="campo"  placeholder="Telefone" required>
                    <input type="email" name="cidadao-email" class="campo"  placeholder="E-mail" required>
                    <input type="text" name="cidadao-cpf" class="campo" placeholder="CPF" required>
                    <select name="cidadao-bairro" Class="campo" required>
                                <option value="">Bairro</option>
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
                    <input type="password" name="cidadao-senha" class="campo"  placeholder="Senha" required>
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
                       <img src="angulo-direito.png" alt="fechar">
                    </a>
                </div>
                <p class="subtitulo-2">Preencha com suas informações os campos abaixo</p>
                <form action="#" method="POST" class="formulario-ong" autocomplete="off">
                  <input type="text" name="ong-nomeInst"  class="campo" placeholder="Nome da Instituição" required>
                  <input type="text" name="ong-razao"  class="campo" placeholder="Razão social" required>
                  <input type="text" name="ong-telefone"  class="campo"  placeholder="Telefone" required>
                  <input type="email" name="ong-email"  class="campo"  placeholder="E-mail" required>
                   <select name="ong-bairro" Class="campo" required>
                                <option value="">Bairro</option>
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
                  <input type="text" name="ong-cpf"  class="campo"  placeholder="CPF do responsável" required>
                  <input type="text" name="ong-nomeRes"  class="campo" placeholder="Nome do responsável" required>
                  <input type="password" name="ong-senha"  class="campo" placeholder="Senha" required>
                  <div class="botoes-2">
                      <input type="submit"  class="btn-op" value="Cadastrar">
                      <input type="reset"  class="btn-op" value="Limpar">
                  </div>
                </form>
            </div>
        </div>  
    </div> 
    <script src="app.js"></script>

    <script>
        // Esconde a mensagem automaticamente após 3s
        const msg = document.getElementById('mensagem');
        if (msg && msg.classList.contains('show')) {
            setTimeout(() => {
                msg.classList.add('hide');
                setTimeout(() => {
                    msg.style.display = 'none';
                }, 500);
            }, 3000);
        }
    </script>
</body>
</html>