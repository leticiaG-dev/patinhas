<?php
require_once("../Model/conexao.class.php");
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$conn = Conexao::getInstance();
$email = $_POST['email'];

// Buscar usuário
$stmtUser = $conn->prepare('SELECT id FROM usuario WHERE email = ?');
$stmtUser->execute([$email]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

$stmtOng = $conn->prepare('SELECT id FROM ong WHERE email = ?');
$stmtOng->execute([$email]);
$ong = $stmtOng->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $user_id = $user['id'];
    $tipo = 'usuario';
} elseif ($ong) {
    $user_id = $ong['id'];
    $tipo = 'ong';
} else {
    echo "Email não encontrado.";
    exit;
}

$token = bin2hex(random_bytes(32));
$expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

$stmt2 = $conn->prepare("INSERT INTO recuperar_senha (idUsuario, tipoUsuario, token, expires) VALUES (?, ?, ?, ?)");
$stmt2->execute([$user_id, $tipo, $token, $expira]);

$link = "http://localhost/patinhas/View/troqueSenha.php?token=" . $token;
$assunto = "Recuperação de senha";
$mensagem = "Clique no link para redefinir sua senha: <a href='$link'>$link</a>";

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'PatinhasAvista2GUAIBA@gmail.com';
    $mail->Password = 'njlt imut fqqa emio';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('PatinhasAvistaGUAIBA@gmail.com', 'Patinhas a vista Guaiba');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = $assunto;
    $mail->Body = $mensagem;

    $mail->send();
    echo 'Email de recuperação enviado!';
} catch (Exception $e) {
    echo "Erro ao enviar o email: {$mail->ErrorInfo}";
}
?>
