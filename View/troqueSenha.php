<?php
header('Content-Type: text/html; charset=utf-8');
require_once("../Model/conexao.class.php");
$conn = Conexao::getInstance();

function esc($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


$mensagem = '';
$mostrarForm = false;
$tokenFromRequest = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $token = $_GET['token'] ?? '';
    $token = trim($token);
    $tokenFromRequest = $token;

    if (!preg_match('/^[0-9a-f]{64}$/i', $token)) {
        $mensagem = 'Token inválido.';
    } else {
        $stmt = $conn->prepare("SELECT idUsuario, tipoUsuario, expires, usado FROM recuperar_senha WHERE token = ?");
        $stmt->execute([$token]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            $mensagem = 'Token não encontrado.';
        } elseif ($dados['usado']) {
            $mensagem = 'Este link já foi usado.';
        } elseif (strtotime($dados['expires']) < time()) {
            $mensagem = 'Token expirado.';
        } else {
            $mostrarForm = true;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';
    $token = trim($token);
    $tokenFromRequest = $token; 

    if (!preg_match('/^[0-9a-f]{64}$/i', $token)) {
        $mensagem = 'Token inválido.';
    } elseif (empty($nova_senha) || empty($confirma_senha)) {
        $mensagem = 'Preencha os campos de senha.';
    } elseif ($nova_senha !== $confirma_senha) {
        $mensagem = 'As senhas não coincidem.';
    } elseif (strlen($nova_senha) < 8) {
        $mensagem = 'A senha deve ter pelo menos 8 caracteres.';
    } else {
        // Revalidar token no banco (evitar race conditions)
        $stmt = $conn->prepare("SELECT id, idUsuario, tipoUsuario, expires, usado FROM recuperar_senha WHERE token = ? FOR UPDATE");
        // Usar transação para evitar condições de corrida
        try {
            $conn->beginTransaction();
            $stmt->execute([$token]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dados) {
                $mensagem = 'Token não encontrado.';
                $conn->rollBack();
            } elseif ($dados['usado']) {
                $mensagem = 'Este link já foi usado.';
                $conn->rollBack();
            } elseif (strtotime($dados['expires']) < time()) {
                $mensagem = 'Token expirado.';
                $conn->rollBack();
            } else {
                if ($dados['tipoUsuario'] === 'usuario') {
                    $stmtUpd = $conn->prepare("UPDATE usuario SET senha = ? WHERE id = ?");
                    $stmtUpd->execute([$nova_senha, $dados['idUsuario']]);
                } elseif ($dados['tipoUsuario'] === 'ong') {
                    $stmtUpd = $conn->prepare("UPDATE ong SET senha = ? WHERE id = ?");
                    $stmtUpd->execute([$nova_senha, $dados['idUsuario']]);
                } else {
                    $mensagem = 'Tipo de usuário inválido.';
                    $conn->rollBack();
                    goto render;
                }

                $stmtMark = $conn->prepare("UPDATE recuperar_senha SET usado = 1 WHERE id = ?");
                $stmtMark->execute([$dados['id']]);

                $conn->commit();
                $mensagem = 'Senha alterada com sucesso. Você pode fazer login agora.';
                $mostrarForm = false;
                $sucesso = true;
            }
        } catch (Exception $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
           
            $mensagem = 'Ocorreu um erro ao alterar a senha. Tente novamente mais tarde.'.$e->getMessage();
        }
    }
}

render:
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="troque.css">
    <link rel="stylesheet" type="text/css" href="ult.css">
    <title>Recupere sua senha</title>
</head>
<body>
    <div class="content">
        <?php if ($mensagem): ?>
            <div class="mensagem">
                <p><?php echo esc($mensagem); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($mostrarForm): ?>
            <div class="pri">
                <h1>Recupere sua senha</h1>
                <form method="POST" class="troque" autocomplete="off">
                    <input type="hidden" name="token" value="<?php echo esc($tokenFromRequest); ?>">
                    <label>Nova Senha:</label>
                    <input type="password" name="nova_senha" required minlength="8" autocomplete="new-password">
                    <label>Confirme a Nova Senha:</label>
                    <input type="password" name="confirma_senha" required minlength="8" autocomplete="new-password">
                    <button type="submit">Trocar Senha</button>
                </form>
            </div>
            <div class="seg">
                <img src="papel-troca (1).png" alt="Ilustração de troca de senha">
            </div>
        <?php else: ?>
            <?php if ($sucesso): ?>
                <p><a href="index.php">Ir para login</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>