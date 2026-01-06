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
$idUsuario = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null; 
$tipoUsuario = isset($_SESSION['tipo_usuario']) ? $_SESSION['tipo_usuario'] : null; 

require_once("../Model/conexao.class.php");
require_once("../Model/animal.class.php");

function buscarUsuario($id, $tipo){
    if($tipo == "cidadao"){
        try{
            $sql = "SELECT * FROM usuario WHERE id = :id"; 
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(":id", $id, PDO::PARAM_INT);
            $p_sql->execute();
            $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
            return $lista;
        } catch (Exception $e) {
            echo "Erro na busca: " . $e->getMessage();
            return []; 
        }
    } elseif ($tipo == "ong") {
        try {
            $sql = "SELECT * FROM ong WHERE id = :id"; 
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(":id", $id, PDO::PARAM_INT);
            $p_sql->execute();
            $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
            return $lista;
        } catch (Exception $e) {
            echo "Erro na busca: " . $e->getMessage();
            return []; 
       }
    }
    return [];
}

$res = buscarUsuario($idUsuario, $tipoUsuario);
if (empty($res)) {
    $usu = null; 
} else {
    $usu = $res[0];
}

function seusAnimais($id, $tipo){
    try{
        $sql = "SELECT * FROM animal WHERE usuario_id = :id AND tipo_usuario = :tipo"; 
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(":id", $id, PDO::PARAM_INT);
        $p_sql->bindValue(":tipo", $tipo, PDO::PARAM_STR);
        $p_sql->execute();
        $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
        return $lista;
    } catch (Exception $e) {
        echo "Erro na busca: " . $e->getMessage();
        return [];  
    }
}
function atualizarUsuario($id, $tipo, $dados) {
    try {
         if ($tipo == "cidadao") {
            $sql = "UPDATE usuario SET nome = :nome, endereco = :endereco, cpf = :cpf, telefone = :telefone, dtNascimento = :dtNascimento, email = :email, senha = :senha WHERE id = :id";
        } elseif ($tipo == "ong") {
            $sql = "UPDATE ong SET nome = :nome, endereco = :endereco, cpf = :cpf, telefone = :telefone, chavepix = :chavepix, razaoSocial = :razaoSocial, nomeResponsavel = :nomeResponsavel WHERE id = :id";
        } else {
            return false; 
        }
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(':id', $id, PDO::PARAM_INT);
        $p_sql->bindValue(':nome', $dados['nome']);
        $p_sql->bindValue(':endereco', $dados['endereco']);
        $p_sql->bindValue(':cpf', $dados['cpf']);
        $p_sql->bindValue(':telefone', $dados['telefone']);
        if ($tipo == "cidadao") {
            $p_sql->bindValue(':dtNascimento', $dados['dtNascimento']);
            $p_sql->bindValue(':email', $dados['email']);
            $p_sql->bindValue(':senha', $dados['senha']);
        } elseif ($tipo == "ong") {
            $p_sql->bindValue(':chavepix', $dados['chavepix']);
            $p_sql->bindValue(':razaoSocial', $dados['razaoSocial']);
            $p_sql->bindValue(':nomeResponsavel', $dados['nomeResponsavel']);
        }
        return $p_sql->execute();
    } catch (Exception $e) {
        error_log("Erro ao atualizar: " . $e->getMessage());
        return false;
    }
}

function atualizarAnimal($id, $dados) {
    try {
        $sql = "UPDATE animal SET nome = :nome, sexo = :sexo, idade = :idade, porte = :porte, raca = :raca, endereco = :endereco, descricao = :descricao WHERE idAdocao = :id";
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(':id', $id, PDO::PARAM_INT);
        $p_sql->bindValue(':nome', $dados['nome']);
        $p_sql->bindValue(':sexo', $dados['sexo']);
        $p_sql->bindValue(':idade', $dados['idade']);
        $p_sql->bindValue(':porte', $dados['porte']);
        $p_sql->bindValue(':raca', $dados['raca']);
        $p_sql->bindValue(':endereco', $dados['endereco']);
        $p_sql->bindValue(':descricao', $dados['descricao']);
        return $p_sql->execute();
    } catch (Exception $e) {
        error_log("Erro ao atualizar animal: " . $e->getMessage());
        return false;
    }
}

if (isset($_GET['excluir_animal'])) {
    $idAnimal = intval($_GET['excluir_animal']);
    try {
        $sql = "DELETE FROM animal WHERE idAdocao = :id AND usuario_id = :usuario_id AND tipo_usuario = :tipo_usuario";
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(':id', $idAnimal, PDO::PARAM_INT);
        $p_sql->bindValue(':usuario_id', $idUsuario, PDO::PARAM_INT);
        $p_sql->bindValue(':tipo_usuario', $tipoUsuario, PDO::PARAM_STR);
        if ($p_sql->execute()) {
            header("Location: usuario.php");
            exit;
        } else {
            echo "Erro ao excluir animal.";
        }
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar_usuario'])) {
    $dados = [
        'nome' => filter_var($_POST['nome'], FILTER_SANITIZE_STRING),
        'endereco' => filter_var($_POST['endereco'], FILTER_SANITIZE_STRING),
        'cpf' => filter_var($_POST['cpf'], FILTER_SANITIZE_NUMBER_INT),
        'telefone' => filter_var($_POST['telefone'], FILTER_SANITIZE_NUMBER_INT),
        'dtNascimento' => filter_var($_POST['data'], FILTER_SANITIZE_STRING), 
        'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
        'senha' => $_POST['senha'], 
        'chavepix' => isset($_POST['chavepix']) ? filter_var($_POST['chavepix'], FILTER_SANITIZE_STRING) : '',
        'razaoSocial' => isset($_POST['razao']) ? filter_var($_POST['razao'], FILTER_SANITIZE_STRING) : '', 
        'nomeResponsavel' => isset($_POST['nomeResponsavel']) ? filter_var($_POST['nomeResponsavel'], FILTER_SANITIZE_STRING) : ''
    ];
    if (atualizarUsuario($idUsuario, $tipoUsuario, $dados)) {
        header("Location: usuario.php"); 
        exit;
    } else {
        echo "Erro ao editar usuario";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar_animal'])) {
    $idAnimal = intval($_POST['idAdocao']);
    $dados = [
        'nome' => filter_var($_POST['nome'], FILTER_SANITIZE_STRING),
        'sexo' => filter_var($_POST['sexo'], FILTER_SANITIZE_STRING),
        'idade' => filter_var($_POST['idade'], FILTER_SANITIZE_STRING),
        'porte' => filter_var($_POST['porte'], FILTER_SANITIZE_STRING),
        'raca' => filter_var($_POST['raca'], FILTER_SANITIZE_STRING),
        'endereco' => filter_var($_POST['endereco'], FILTER_SANITIZE_STRING),
        'descricao' => filter_var($_POST['sobre'], FILTER_SANITIZE_STRING)
    ];
    if (atualizarAnimal($idAnimal, $dados)) {
        echo "Animal atualizado com sucesso!";
        $_SESSION['update_animal_success'] = true;
        header("Location: usuario.php"); 
        exit;
    } else {
       echo "Erro ao atualizar animal. Tente novamente.";
    }
}

$result = seusAnimais($idUsuario, $tipoUsuario) ?: [];  
$animais = $result;  

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu perfil</title>
    <link rel="stylesheet" type="text/css" href="inStyle.css">
    <link rel="stylesheet" type="text/css" href="doStyle.css">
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
                    <input type="submit" value="🔍︎" class="botao-pesquisar" name="botao-pesquisa">              
                    <input type="search" name="pesquisa" placeholder="ID" class="botao-pesquisa">
                </form>
            </nav>
            <a href="usuario.php">
                <img src="usuario-icon.png" class="navegador-usuario" width="40px" height="40px">
            </a>
        </nav> 
    </nav>    
    <div class="conteine">
        <div class="perfil">
            <img src="usuario-icon2.png">
        </div>
        <div class="descri">
            <h1><?php echo (is_array($usu) && isset($usu['nome'])) ? htmlspecialchars($usu['nome']) : 'Nome não encontrado'; ?></h1>
            <button id="editarBotao">Editar suas informações</button>
        </div>
    </div>
    <div class="animais">
        <h1>Seus animais</h1>
    </div>
    <div class="cardAnimais">
        <div class="content-dois">
            <?php if (is_array($animais) && !empty($animais)): ?> 
                <?php foreach ($animais as $row): ?> 
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($row['foto']); ?>">
                        <div class="descricao">
                            <h2><?php echo htmlspecialchars($row['nome']); ?></h2>  
                            <?php 
                            if ($row['sexo'] == "femea") { 
                                $imgS = 'uploads/venus.png';
                            } elseif ($row['sexo'] == "macho") {
                                $imgS = 'uploads/marte.png';
                            }?>
                            <img src="<?php echo htmlspecialchars($imgS); ?>" class="sx">
                        </div>
                        <div class="btns">
                            <button class="editar-animal" 
                            data-id="<?php echo htmlspecialchars($row['idAdocao'] ?? ''); ?>" 
                            data-nome="<?php echo htmlspecialchars($row['nome'] ?? ''); ?>" 
                            data-raca="<?php echo htmlspecialchars($row['raca'] ?? ''); ?>" 
                            data-sexo="<?php echo htmlspecialchars($row['sexo'] ?? ''); ?>" 
                            data-idade="<?php echo htmlspecialchars($row['idade'] ?? ''); ?>" 
                            data-porte="<?php echo htmlspecialchars($row['porte'] ?? ''); ?>" 
                            data-endereco="<?php echo htmlspecialchars($row['endereco'] ?? ''); ?>" 
                            data-descricao="<?php echo htmlspecialchars($row['descricao'] ?? ''); ?>" 
                            data-especie="<?php echo htmlspecialchars($row['especie'] ?? ''); ?>">
                            Editar</button>
                            <button class="excluir-animal" data-id="<?php echo htmlspecialchars($row['idAdocao']); ?>">Excluir</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Você não possui nenhum animal no momento.</p>
            <?php endif; ?>
        </div>
    </div>
    <div id="editarPopup" class="popup-ed">
         <div class="popup-conteudo">
            <h1>Suas Informações</h1>
            <form method="POST" action="usuario.php"> 
            <div class="inpt-filt">
                <label>Nome:</label>
                <input type="text" name="nome" value="<?php echo (is_array($usu) && isset($usu['nome'])) ? htmlspecialchars($usu['nome']) : ''; ?>" required>
            </div>
            <div class="inpt-filt">
                <label>Endereço:</label>
                <input type="text" name="endereco" value="<?php echo (is_array($usu) && isset($usu['endereco'])) ? htmlspecialchars($usu['endereco']) : ''; ?>" required>
            </div>
            <div class="inpt-filt">
                <label>CPF:</label>
                <input type="number" name="cpf" value="<?php echo (is_array($usu) && isset($usu['cpf'])) ? htmlspecialchars($usu['cpf']) : ''; ?>" required>
            </div>
            <div class="inpt-filt">
                <label>Telefone:</label>
                <input type="number" name="telefone" value="<?php echo (is_array($usu) && isset($usu['telefone'])) ? htmlspecialchars($usu['telefone']) : ''; ?>" required>
            </div>
              <?php if ($tipoUsuario == "cidadao"): ?> 
                <div class="inpt-filt">
                <label>Data de Nascimento:</label>
                <input type="date" name="data" value="<?php echo (is_array($usu) && isset($usu['dtNascimento'])) ? htmlspecialchars($usu['dtNascimento']) : ''; ?>" required>
            </div>
            <?php endif; ?>
             
             <div class="inpt-filt">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo (is_array($usu) && isset($usu['email'])) ? htmlspecialchars($usu['email']) : ''; ?>" required>
            </div>
             <div class="inpt-filt">
                <label>Senha:</label>
                <input type="text" name="senha" value="<?php echo (is_array($usu) && isset($usu['senha'])) ? htmlspecialchars($usu['senha']) : ''; ?>" required>
            </div>
            <?php if ($tipoUsuario == "ong"): ?> 
                <div class="inpt-filt">
                    <label>Chave Pix:</label>
                    <input type="text" name="chavepix" value="<?php echo (is_array($usu) && isset($usu['chavePix'])) ? htmlspecialchars($usu['chavePix']) : ''; ?>" placeholder="Ex: email@exemplo.com ou CPF">
                </div>
                <p>*Ao adicionar uma Chave Pix vc está autorizando a divulgação dos seus dados como ONG</p>
                <div class="inpt-filt">
                    <label>Razão Social:</label>
                    <input type="text" name="razao" value="<?php echo (is_array($usu) && isset($usu['razaoSocial'])) ? htmlspecialchars($usu['razaoSocial']) : ''; ?>" placeholder="Ex: email@exemplo.com ou CPF">
                </div>
                <div class="inpt-filt">
                    <label>Nome do Responsável:</label>
                    <input type="text" name="nomeResponsavel" value="<?php echo (is_array($usu) && isset($usu['nomeResponsavel'])) ? htmlspecialchars($usu['nomeResponsavel']) : ''; ?>" placeholder="Ex: email@exemplo.com ou CPF">
                </div>
            <?php endif; ?>
            <input type="hidden" name="editar_usuario" value="1"> 
            <div class="botoes-popup">
                <button type="submit">Salvar</button>
                <button type="button" id="fecharEditarPopup">Cancelar</button>
            </div>
        </form>
    </div>
    </div>
    <div id="editarAnimalPopup" class="popup-eda">
    <div class="popup-conteudo">
        <h1>Editar Animal</h1>
        <form method="POST" action="usuario.php">
            <input type="hidden" name="idAdocao" id="animalId"> 
            <div class="inpt-filt">
                <label>Nome:</label>
                <input type="text" name="nome" id="editNome" required>
            </div>
            <div class="inpt-filt">
                <label>Raça:</label>
                <input type="text" name="raca" id="editRaca" required>
            </div>
            <div class="inpt-filt">
                <label>Sexo:</label>
                <select name="sexo" id="editSexo" required>
                    <option value="macho">Macho</option>
                    <option value="femea">Fêmea</option>
                </select>
            </div>
            <div class="inpt-filt">
                <label>Idade:</label>
                <select name="idade" id="editIdade" required>
                    <option value="filhote">Filhote</option>
                    <option value="adulto">Adulto</option>
                    <option value="idoso">Idoso</option>
                </select>
            </div>
            <div class="inpt-filt">
                <label>Porte:</label>
                <select name="porte" id="editPorte" required>
                    <option value="pequeno">Pequeno</option>
                    <option value="medio">Médio</option>
                    <option value="grande">Grande</option>
                </select>
            </div>
            <div class="inpt-filt">
                <label>Endereço:</label>
                 <select name="endereco" id="editEndereco" required>
                        <option value="Centro">Centro</option>
                        <option value="Cohab" >Cohab</option>
                        <option value="Columbia City" >Columbia City</option>
                        <option value="Parque 35" >Parque 35</option>
                        <option value="Colina" >Colina</option>
                        <option value="Santa Rita">Santa Rita</option>
                        <option value="Ipê">Ipê</option>
                        <option value="Pedras Brancas">Pedras Brancas</option>
                        <option value="Florida">Florida</option>
                        <option value="São Francisco">São Francisco</option>
                        <option value="Primavera">Primavera</option>
                        <option value="Bom Fim">Bom Fim</option>
                    </select>
            </div>
            <div class="inpt-filt">
                <label>Descrição:</label>
                <textarea name="sobre" id="editDescricao"></textarea>
            </div>
            <input type="hidden" name="editar_animal" value="1">
            <div class="botoes-popup">
                <button type="submit">Salvar</button>
                <button type="button" id="fecharEditarAnimalPopup">Cancelar</button>
            </div>
        </form>
    </div>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var updateAnimalSuccess = <?php echo isset($_SESSION['update_animal_success']) ? 'true' : 'false'; ?>;
        const editarBotao = document.querySelector("#editarBotao");
        const fecharBotao = document.querySelector("#fecharEditarPopup"); 
        const popup = document.querySelector(".popup-ed");

        <?php unset($_SESSION['update_animal_success']); ?>

        if (updateAnimalSuccess && popupAnimal) {
            popupAnimal.classList.remove("active");
        }


        if (editarBotao) {
            editarBotao.addEventListener('click', function() {
                if (popup) {
                    popup.classList.add("active");
                }
            });
        } else {
            console.error("Botão #editarBotao não encontrado.");
        }

        if (fecharBotao) {
            fecharBotao.addEventListener('click', function() {
                if (popup) {
                    popup.classList.remove("active");
                }
            });
        } else {
            console.error("Botão #fecharEditarPopup não encontrado.");
        }

        if (popup) {
            popup.addEventListener('click', function(event) {
                if (event.target === popup) {
                    popup.classList.remove("active");
                }
            });
        }
      
    const editarAnimais = document.querySelectorAll('.editar-animal');
    const popupAnimal = document.querySelector('.popup-eda'); 
    const fecharAnimal = document.getElementById('fecharEditarAnimalPopup');

    editarAnimais.forEach(botao => {
        botao.addEventListener('click', function() {
            document.getElementById('animalId').value = this.getAttribute('data-id');
            document.getElementById('editNome').value = this.getAttribute('data-nome') || '';
            document.getElementById('editRaca').value = this.getAttribute('data-raca') || '';
            document.getElementById('editSexo').value = this.getAttribute('data-sexo') || '';
            document.getElementById('editIdade').value = this.getAttribute('data-idade') || '';
            document.getElementById('editPorte').value = this.getAttribute('data-porte') || '';
            document.getElementById('editEndereco').value = this.getAttribute('data-endereco') || '';
            document.getElementById('editDescricao').value = this.getAttribute('data-descricao') || '';
            
            if (popupAnimal) popupAnimal.classList.add('active');
        });
    });

    if (fecharAnimal) {
        fecharAnimal.addEventListener('click', function() {
            if (popupAnimal) popupAnimal.classList.remove('active');
        });
    }

    if (popupAnimal) {
        popupAnimal.addEventListener('click', function(event) {
            if (event.target === popupAnimal) popupAnimal.classList.remove('active');
        });
    }

    const excluirAnimais = document.querySelectorAll('.excluir-animal');
    excluirAnimais.forEach(botao => {
        botao.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (confirm('Tem certeza que deseja excluir este animal?')) {
                window.location.href = 'usuario.php?excluir_animal=' + id;
            }
        });
    });
});
</script>
</script>
</body>
</html>
