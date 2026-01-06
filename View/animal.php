<?php
require_once("../Model/conexao.class.php");
require_once("../Model/animal.class.php");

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

if (!isset($_GET['idAdocao']) || !is_numeric($_GET['idAdocao'])) {
    die('ID inválido.');
}
$id = intval($_GET['idAdocao']);

function procura($id) {
    try {
        $sql = "SELECT * FROM animal WHERE idAdocao = :id";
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

$result = procura($id);

if (empty($result)) {
    die('Animal não encontrado.');
}

$animal = $result[0];

$idu = $animal['usuario_id'];
$tpu = $animal['tipo_usuario'];

function infoUsuario($id, $tipo){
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
$res = infoUsuario($idu, $tpu);
if (empty($res)) {
    $usu = null;
} else {
    $usu = $res[0];
}

/*
 Prepare contact links safely:
 - Normalize phone to digits
 - If no country code, assume Brazil (55). Adjust if your app must support other countries.
 - Build wa.me link with rawurlencode() for the text.
 - Build mailto: link with rawurlencode() for subject/body.
*/
$email_link = '';
$wa_link = '';
$tel_link = '';

if ($usu) {
    $email = $usu['email'] ?? '';
    $telefone_raw = $usu['telefone'] ?? '';
    $telefone_digits = preg_replace('/\D+/', '', $telefone_raw);

    if ($telefone_digits !== '') {
        // If phone doesn't start with country code, assume Brazil (55).
        if (!preg_match('/^([1-9]{1,3})/', $telefone_digits)) {
            // naive fallback, but we'll ensure at least we have digits
        }
        // If it doesn't start with 55 and length <= 11, prepend 55 (Brazil)
        if (!preg_match('/^55/', $telefone_digits) && strlen($telefone_digits) <= 11) {
            $telefone_wa = '55' . $telefone_digits;
        } else {
            $telefone_wa = $telefone_digits;
        }

        $wa_text = 'Olá, tenho interesse no pet ' . ($animal['nome'] ?? '');
        $wa_link = 'https://wa.me/' . $telefone_wa . '?text=' . rawurlencode($wa_text);
        $tel_link = 'tel:+' . $telefone_wa;
    }

 if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_subject = 'Sobre o pet ' . ($animal['nome'] ?? '');
        $email_body = 'Olá, tenho interesse no pet ' . ($animal['nome'] ?? '');
        $email_link = 'mailto:' . $email . '?subject=' . rawurlencode($email_subject) . '&body=' . rawurlencode($email_body);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($animal['nome']); ?> - Adoção</title>
    <link rel="stylesheet" type="text/css" href="styledo.css">
    <link rel="stylesheet" type="text/css" href="ult.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
    <style>
          @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Comfortaa:wght@300..700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap');

        .corpo{
            display: flex;
            margin: 2%;
            background-color: #fffdfd;
            align-self: center;
            flex-direction: column;
            width: 80%;
            position: relative;
            left: 90px;
        }
        .btn-fecha {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 30px;
            cursor: pointer;
        }
        .ftPerfil{
            display: flex;
        }
        .ftPerfil img{
            width: 100%;
            height: 600px;
            border-top-left-radius:10px;
            border-top-right-radius: 10px;
        }
        .des{
            margin: 3%;
        }
        .io{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            color: #704F7F;
            font-size: 25px;
            font-family: "Alfa Slab One", serif;
        }
        .io h1{
            margin-top: -5px;
            margin-bottom: -40px;
        }
        .io img{
            width: 80px;
            height: 80px;
        }
        .io p{
            margin-top: 10px;
            margin-right: -10px;
        }
        .des p{
            display: flex;
            font-family: "Josefin Sans", sans-serif;
            font-size: 22px;
            color: #6e3d63;
            
        }
        .oi{
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 52px;

        }
        .des button{
            border-radius: 20px;
            background-color: #80427c;
            border: none;
            color: #ffffff;
            font-family: "Josefin Sans", sans-serif;
            padding: 7px;
            width: 100%;
            align-self: center;
            margin-top:-30px;
            height: 40px;
            font-size: 19px;
        }
        .id{
            margin-top: -10px;
        }
        .text1{
            display:flex;
            gap: 5px;
            margin-top: -30px;
        }
        .text2{
            display: flex;
            margin-top: -40px;
            flex-direction: column;
        }
        .text2 .s{
            margin-top:-10px;
        }
        .text2 .d{
            margin-top: -17px;
        }
        .popup{
            opacity: 0;
            z-index: 0;
            transform: translate(-50%, -50%) scale(1.25);
            transition: top 0ms ease-in-out 200ms,
                opacity 200ms ease-in-out 0ms,
                transform 20ms ease-in-out 0ms;
            justify-content: center;
            position: absolute;
             top: 55%;
             left: 50%;
            background: #f8eaf7;
            width: 550px;
            padding: 20px 30px;
            box-shadow: 2px 2px 5px 5px rgb(0,0,0,0.15);
            border-radius: 20px;
        }
        .popup.active{
            top: 50%;
            opacity: 100%;
            z-index: 17;
            transform: translate(-50%, -50%) scale(1);
            transition: top 0ms ease-in-out 0ms,
                opacity 200ms ease-in-out 0ms,
                transform 20ms ease-in-out 0ms;
        }

        .center h1{
            text-align: center;
            color: #704F7F;
            margin: 10px 0px 10px;
            font-size: 20px;
            font-family: "Alfa Slab One", serif;
        }
    </style>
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
<div class="corpo">
    <div class="ftPerfil">
        <img src="<?php echo htmlspecialchars($animal['foto']); ?>">
    </div>
    <div class="des">
        <div class="io">
            <h1><?php echo htmlspecialchars($animal['nome']); ?></h1>
            <?php
            if($animal['sexo'] == "femea"){
                $imgS = 'uploads/venus.png';
            } else if($animal['sexo'] == "macho"){
                $imgS = 'uploads/marte.png';
            } else {
                $imgS = '';
            }
            ?>
            <?php if ($imgS): ?>
                <img src="<?php echo htmlspecialchars($imgS); ?>">
            <?php endif; ?>
        </div>
        <p class="id">Indentificação: <?php echo htmlspecialchars($animal['idAdocao']); ?></p>
        <div class="oi">
            <div class="text1">
                <p><?php echo htmlspecialchars($animal['especie']); ?> ❘</p>
                <p><?php echo htmlspecialchars($animal['idade']); ?> ❘</p>
                <p><?php echo htmlspecialchars($animal['raca']); ?> ❘</p>
                <p><?php echo htmlspecialchars($animal['status']); ?> ❘</p>
                <p>Porte <?php echo htmlspecialchars($animal['porte']); ?> ❘</p>
            </div>
            <div class="text2">
               
                <p class="s"><strong>Sobre o pet:</strong></p>
                <p class="d"> <?php echo htmlspecialchars($animal['descricao']); ?></p>
            </div>
            <button id="btn-abrir">Adotar</button>
        </div>

        <div class="popup">
            <div class="conteiner">
                <div class="btn-fecha" id="btn-fechar">&times;</div>
                <div class="conteudo">
                    <h1>Para adotar esse pet ou saber mais sobre ele, entre em contato com o responsável:</h1>
                     <p> <strong>Este animal se encontra em: </strong> <?php echo htmlspecialchars($animal['endereco']); ?></p>
                     <?php if ($usu): ?>
                        <div class="dpl">
                            <p><strong>Email: </strong> <?php echo htmlspecialchars($usu['email']); ?></p>
                            <?php if ($email_link): ?>
                               <a href="<?php echo htmlspecialchars($email_link); ?>" target="_blank" rel="noopener noreferrer" onclick="window.open(this.href, '_blank'); return false;">
        <img src="o-email.png" alt="Enviar email">
    </a>
                            <?php else: ?>
                                <img src="o-email.png" alt="Email não disponível">
                            <?php endif; ?>
                        </div>

                        <div class="dpl">
                            <p><strong>Telefone: </strong>  <?php echo htmlspecialchars($usu['telefone'] ?? 'Não informado'); ?></p>
                            <?php if ($wa_link): ?>
                                <a href="<?php echo htmlspecialchars($wa_link); ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="whatsapp.png" alt="WhatsApp">
                                </a>
                            <?php else: ?>
                                <img src="whatsapp.png" alt="WhatsApp não disponível">
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p>Informações do responsável não disponíveis.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editarBotao = document.querySelector("#btn-abrir");
        const fecharBotao = document.querySelector("#btn-fechar");
        const popup = document.querySelector(".popup");

        if (editarBotao) {
            editarBotao.addEventListener('click', function() {
                if (popup) popup.classList.add("active");
            });
        } else {
            console.error("Botão #editarBotao não encontrado.");
        }

        if (fecharBotao) {
            fecharBotao.addEventListener('click', function() {
                if (popup) popup.classList.remove("active");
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
    });
</script>
</body>
</html>