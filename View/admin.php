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


    $filtros = [
       'bairro' => $_GET['bairro'] ?? '',
       'especie' => $_GET['especie'] ?? '',
       'idade' => $_GET['idade'] ?? '',
       'porte' => $_GET['porte'] ?? '',
       'sexo' => $_GET['sexo'] ?? '',
    ];

    function animaisCard($filtros = []) {
    try {
        $sql = "SELECT * FROM animal WHERE status = 'Esperando'";  
        $params = [];

        if (!empty($filtros['bairro'])) {
            $sql .= " AND endereco = :bairro";
            $params[':bairro'] = $filtros['bairro'];
        }
        if (!empty($filtros['especie'])) {
            $sql .= " AND especie = :especie";
            $params[':especie'] = $filtros['especie'];
        }
        if (!empty($filtros['idade'])) {
            $sql .= " AND idade = :idade";
            $params[':idade'] = $filtros['idade'];
        }
        if (!empty($filtros['porte'])) {
            $sql .= " AND porte = :porte";
            $params[':porte'] = $filtros['porte'];
        }
        if (!empty($filtros['sexo'])) {
            $sql .= " AND sexo = :sexo";
            $params[':sexo'] = $filtros['sexo'];
        }

        $p_sql = Conexao::getInstance()->prepare($sql);
        $p_sql->execute($params);
        $lista = $p_sql->fetchAll(PDO::FETCH_ASSOC);
        return $lista;
    } catch (Exception $e) {
        echo "Erro na busca: " . $e->getMessage();
        return [];
    }
}
   $animais = animaisCard($filtros);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quero adotar</title>
    <link rel="stylesheet" type="text/css" href="doStyle.css">
    <link rel="stylesheet" type="text/css" href="styledo.css">
    <link rel="stylesheet" type="text/css" href="ulyy.css">
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
</head>
<body> 
    <div class="conteiner">
            <h1>Anuncio de Animais para doação</h1>
    
        <div class="content-dois">
             <?php if ($animais): ?> 
                <?php foreach ($animais as $row): ?> 
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($row['foto']); ?>">
                        <div class="descricao">
                           <h2><?php echo htmlspecialchars($row['nome']); ?></h2>  
                           <?php if($row['sexo'] == "femea"){ 
                                $imgS = 'uploads/venus.png';
                           }else if($row['sexo'] == "macho"){
                                $imgS = 'uploads/marte.png';
                           }?>
                           <img src="<?php echo htmlspecialchars($imgS); ?>" class="sx">
                           
                        </div>
                        <div class="btns">
                        <a href="animal.php?idAdocao=<?php echo htmlspecialchars($row['idAdocao']); ?>">Ver Detalhes</a>
                         <button>Excluir</button>    
                    </div>                 
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum animal disponível no momento.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>