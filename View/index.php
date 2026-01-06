<?php
session_start();
require_once("../Model/conexao.class.php");
require_once("../Model/usuario.class.php");
require_once("../Model/ong.class.php");
require_once("../Controller/usuarioDAO.class.php");
require_once("../Controller/ongDAO.class.php");

// Mostrar e limpar mensagens armazenadas na sessão (de tentativas anteriores)
$mensagem = isset($_SESSION['mensagem']) ? $_SESSION['mensagem'] : "";
$tipoMensagem = isset($_SESSION['tipoMensagem']) ? $_SESSION['tipoMensagem'] : "";
unset($_SESSION['mensagem'], $_SESSION['tipoMensagem']);

/**
 * Busca um registro em usuario OU ong pelo email e retorna um objeto Usuario ou Ong (ou null).
 */
function buscarUsuarioOuOng(string $email) {
    try {
        // Use dois placeholders para compatibilidade com todos os drivers PDO
        $sql = "
            SELECT senha, email, id, 'cidadao' AS tipo_usuario FROM usuario WHERE email = :email1
            UNION
            SELECT senha, email, id, 'ong' AS tipo_usuario FROM ong WHERE email = :email2
        ";
        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->bindValue(":email1", $email, PDO::PARAM_STR);
        $p_sql->bindValue(":email2", $email, PDO::PARAM_STR);
        $p_sql->execute();
        $resultados = $p_sql->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($resultados)) {
            $row = $resultados[0];
            $tipo = $row['tipo_usuario'];

            if ($tipo === 'cidadao') {
                $usuario = new Usuario();
                $usuario->setEmail($row['email']);
                $usuario->setSenha($row['senha']); // senha do BD (hash ou, legacy, plaintext)
                $usuario->setId($row['id']);
                return $usuario;
            } elseif ($tipo === 'ong') {
                $ong = new Ong();
                $ong->setEmail($row['email']);
                $ong->setSenha($row['senha']);
                $ong->setId($row['id']);
                return $ong;
            }
        }
        return null;
    } catch (Exception $e) {
        // Em produção, logue $e->getMessage() em vez de mostrar ao usuário.
        return null;
    }
}

// Se veio POST, processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

    if (empty($email) || empty($senha)) {
        $_SESSION['mensagem'] = "Preencha todos os campos";
        $_SESSION['tipoMensagem'] = "Erro";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['mensagem'] = "Email inválido";
        $_SESSION['tipoMensagem'] = "Erro";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $objetoUsuario = buscarUsuarioOuOng($email);

    if ($objetoUsuario === null) {
        $_SESSION['mensagem'] = "Email não encontrado";
        $_SESSION['tipoMensagem'] = "Erro";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $hashNoBanco = $objetoUsuario->getSenha();

    $senhaValida = false;
    $needsRehash = false;

    // Primeiro, tente password_verify (caso a senha esteja armazenada como hash)
    if (!empty($hashNoBanco) && password_verify($senha, $hashNoBanco)) {
        $senhaValida = true;
        // Se o algoritmo mudou/for mais forte, reforce o hash
        if (password_needs_rehash($hashNoBanco, PASSWORD_DEFAULT)) {
            $needsRehash = true;
        }
    } else {
        // Compatibilidade: se o banco ainda tem senha em texto plano (legacy),
        // permita o login comparando direto (apenas por compatibilidade) e então rehash.
        if ($senha === $hashNoBanco) {
            $senhaValida = true;
            $needsRehash = true;
        }
    }

    if ($senhaValida) {
        // Se necessário, rehash e atualize no banco
        if ($needsRehash) {
            $novoHash = password_hash($senha, PASSWORD_DEFAULT);
            try {
                if ($objetoUsuario instanceof Ong) {
                    $stmt = Conexao::getInstance()->prepare("UPDATE ong SET senha = ? WHERE id = ?");
                    $stmt->execute([$novoHash, $objetoUsuario->getId()]);
                } else { // Usuario / cidadao
                    $stmt = Conexao::getInstance()->prepare("UPDATE usuario SET senha = ? WHERE id = ?");
                    $stmt->execute([$novoHash, $objetoUsuario->getId()]);
                }
                // Atualiza a senha no objeto para consistência (não estritamente necessário)
                $objetoUsuario->setSenha($novoHash);
            } catch (Exception $e) {
                // Falha ao rehash/update não deve impedir o login; apenas logar em produção.
            }
        }

        // Login bem-sucedido: setar session e redirecionar
        $_SESSION['email'] = $objetoUsuario->getEmail();
        $_SESSION['usuario_id'] = $objetoUsuario->getId();
        $_SESSION['logado'] = true;

        if ($objetoUsuario instanceof Ong) {
            $_SESSION['tipo_usuario'] = 'ong';
        } else {
            $_SESSION['tipo_usuario'] = 'cidadao';
        }

        // Redirecione para a página inicial (ajuste o caminho conforme necessário)
        header("Location: /patinhas/View/inicial.php");
        exit;
    } else {
        $_SESSION['mensagem'] = "Senha incorreta";
        $_SESSION['tipoMensagem'] = "Erro";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styleIn.css">
    <link rel="stylesheet" type="text/css" href="styleMsg.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
    <title>Faça seu Login</title>
</head>
<body class="fundo">
    <script src="ini.js"></script>
    <div class="popup">
        <div class="form">
            <h2>Entre na sua conta!</h2>
            <p>Preencha com suas informações</p>

            <div id="mensagem" class="mensagem <?php echo htmlspecialchars($tipoMensagem); ?> <?php echo (!empty($mensagem) ? 'show' : ''); ?>">
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            </div>

            <form action="#" method="POST" autocomplete="off">
                <div class="form-item">
                    <input type="email" name="email" id="email" placeholder="E-mail" required>
                </div>
                <div class="form-item">
                    <input type="password" name="senha" id="senha" placeholder="Senha" required>
                </div>
                <div class="form-item">
                    <button type="submit">Entrar</button>
                </div>
            </form>

            <div class="form-item-a">
                <a href="Cadatro.php">Não possui uma conta?</a>
                <a href="EsqueceuSenha.php">Esqueceu a senha?</a>
            </div>
        </div>
        <script>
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
    </div>
</body>
</html>