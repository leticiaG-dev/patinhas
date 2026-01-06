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
    <link rel="shortcut icon" href="icone-patinhas.ico" type="image/x-icon">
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
    <div class="conteiner">
            <h1>Animais Disponiveis para Adoção</h1>
        <div class="pos-titulo">
            <div class="filtros"> 
                <h3>Filtros</h3>
                <form action="#" method="get">
                <div class="fom">
                    <div class="inpt-filt">
                      <select name="bairro" id="bairro">
                        <option value="">Bairro</option>
                        <option value="Centro" <?php if ($filtros['bairro'] == 'Centro') echo 'selected'; ?>>Centro</option>
                        <option value="Cohab" <?php if ($filtros['bairro'] == 'Cohab') echo 'selected'; ?>>Cohab</option>
                        <option value="Columbia City" <?php if ($filtros['bairro'] == 'Columbia city') echo 'selected'; ?>>Columbia City</option>
                        <option value="Parque 35" <?php if ($filtros['bairro'] == 'Parque 35') echo 'selected'; ?>>Parque 35</option>
                        <option value="Colina" <?php if ($filtros['bairro'] == 'Colina') echo 'selected'; ?>>Colina</option>
                        <option value="Santa Rita" <?php if ($filtros['bairro'] == 'Santa Rita') echo 'selected'; ?>>Santa Rita</option>
                        <option value="Ipê" <?php if ($filtros['bairro'] == 'Ipê') echo 'selected'; ?>>Ipê</option>
                        <option value="Pedras Brancas" <?php if ($filtros['bairro'] == 'Pedras Brancas') echo 'selected'; ?>>Pedras Brancas</option>
                        <option value="Florida" <?php if ($filtros['bairro'] == 'Florida') echo 'selected'; ?>>Florida</option>
                        <option value="São Francisco" <?php if ($filtros['bairro'] == 'São Francisco') echo 'selected'; ?>>São Francisco</option>
                        <option value="Primavera" <?php if ($filtros['bairro'] == 'Primavera') echo 'selected'; ?>>Primavera</option>
                        <option value="Bom Fim" <?php if ($filtros['bairro'] == 'Bom Fim') echo 'selected'; ?>>Bom Fim</option>
                    </select>
                    </div>
                     <div class="inpt-filt">
                        <select name="especie" id="especie">
                        <option value="">Espécie</option>
                        <option value="Gato" <?php if ($filtros['especie'] == 'gato') echo 'selected'; ?>>Gato</option>
                        <option value="Cachorro" <?php if ($filtros['especie'] == 'cachorro') echo 'selected'; ?>>Cachorro</option>
                        <option value="Roedor" <?php if ($filtros['especie'] == 'roedor') echo 'selected'; ?>>Roedor</option>
                        </select>
                    </div>
                     <div class="inpt-filt">
                        <select name="idade" id="idade">
                        <option value="">Idade</option>
                        <option value="Filhote" <?php if ($filtros['idade'] == 'filhote') echo 'selected'; ?>>Filhote</option>
                        <option value="Adulto"  <?php if ($filtros['idade'] == 'adulto') echo 'selected'; ?>>Adulto</option>
                        <option value="Idoso"  <?php if ($filtros['idade'] == 'idoso') echo 'selected'; ?>>Idoso</option>
                        </select>
                    </div>
                     <div class="inpt-filt">
                        <select name="porte" id="porte">
                        <option value="">Porte</option>
                        <option value="Pequeno"  <?php if ($filtros['porte'] == 'pequeno') echo 'selected'; ?>>Pequeno</option>
                        <option value="Médio" <?php if ($filtros['porte'] == 'medio') echo 'selected'; ?>>Médio</option>
                        <option value="Grande" <?php if ($filtros['porte'] == 'grande') echo 'selected'; ?>>Grande</option>
                        </select>
                    </div>
                     <div class="inpt-filt">
                        <select name="sexo" id="sexo">
                        <option value="">Sexo</option>
                        <option value="macho" <?php if ($filtros['sexo'] == 'macho') echo 'selected'; ?>>Macho</option>
                        <option value="femea" <?php if ($filtros['sexo'] == 'femea') echo 'selected'; ?>>Fêmea</option>
                        </select> 
                    </div>
                </div> 
                <div class="inpt-filt op3">
                    <a href="?">Limpar</a>
                    <button type="submit">Filtrar</button>
                </div>
            </form>
            </div>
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
                        <p><?php echo htmlspecialchars($row['endereco']); ?></p>
                        <a href="animal.php?idAdocao=<?php echo htmlspecialchars($row['idAdocao']); ?>">Ver Detalhes</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum animal disponível no momento.</p>
            <?php endif; ?>
        </div>
    </div>
    </div>
</body>
</html>