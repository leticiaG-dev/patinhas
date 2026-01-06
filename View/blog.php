<?php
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" type="text/css" href="styleIn.css">
    <link rel="stylesheet" type="text/css" href="blog.css">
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
    <div class="cnt">
    <div class="material">
        <img src="cao-escudo.png" class="ft-titulo">
        <h1>Guia para Escolher seu Animal de Estimação</h1>
        <p>Adotar um animal é um gesto de amor, mas exige planejamento. A primeira e mais importante decisão é escolher um companheiro compatível com seu estilo de vida. Não é sobre qual é o mais fofo, mas qual é o mais adequado para você.</p>
        <h3 class="subtitulo">Cachorro ou Gato?</h3>    
        <p>Cachorros: Geralmente são mais sociais e dependentes. Demandam passeios, exercícios e adestramento. Ideal para quem tem um estilo de vida ativo e passa tempo em casa.
        <br>
        Gatos: São mais independentes e se adaptam bem a espaços menores, como apartamentos. São mais discretos e sua higiene é instintiva (usam a caixa de areia). Perfeitos para quem tem uma rotina mais corrida.</p>
        <h3>Porte e Nível de Energia</h3>
        <p>Porte Pequeno: Adaptam-se bem a ambientes menores, mas podem ser mais energéticos e, por vezes, mais vocalizadores (latem mais).
        <br>Porte Médio/Grande: Precisam de mais espaço para se movimentar e geralmente requerem mais exercício físico. Muitos são mais tranquilos dentro de casa, desde que bem exercitados.
        <br> Um animal jovem e cheio de energia pode não ser o ideal para uma pessoa sedentária ou idosa. Avalie se você pode atender às necessidades de exercício do bichinho.</p>
        <b>Não subestime os Vira-Latas (SRD)</b>
        <br>
        <p>Os animais Sem Raça Definida (SRD) são frequentemente mais resistentes a doenças genéticas e muito inteligentes. A personalidade única de cada um é uma surpresa maravilhosa!</p>
        <p>Dica de Ouro: Considere um Animal Adulto!
        Filhotes são fofos, mas demandam tempo, paciência e treinamento intenso. Um animal adulto, muitas vezes, já é educado, tem a personalidade totalmente formada e se adapta com incrível gratidão ao novo lar. Você sabe exatamente o que está levando para casa.</p>
        <b> Acesse nosso catálogo e use nossos filtros para encontrar o parceiro ideal para a sua vida!</b> 
    </div>
   
    <div class="material tres">
        <img src="gato-escudo.png" class="ft-titulo">
        <h1>Os Custos Reais de Ter um Animal de Estimação</h1>
        <p>Adotar é um compromisso que dura, em média, de 10 a 15 anos. É crucial planejar-se financeiramente para garantir o bem-estar do seu amigo.</p>
        <b>Gastos Iniciais</b>
        <br>
        <p>⤷Consulta veterinária inicial <br>
           ⤷Cama, cobertor e caminha <br>
           ⤷Coleira, guia e plaquinha de identificação <br>
           ⤷Comedouros e bebedouros <br>
           ⤷Caixa de areia e areia (para gatos) <br>
           ⤷Brinquedos seguros e adequados <br>
           ⤷Transporte (caixa ou cinto de segurança)</p>
        <b>Gastos Mensais/Recorrentes</b> <br>
        <p>⤷Ração de Qualidade: O item mais regular. Influencia diretamente na saúde <br>
           ⤷Vermífugo e Antipulgas/Carrapatos: Essenciais para prevenção <br>
           ⤷Petiscos e Ossinhos <br>
           ⤷Itens de Higiene: Shampoo, lenços umedecidos, etc
        </p>
        <b>Gastos Anuais: Vacinas</b> 
        <div class="tabela">
            <div class="pri-colu">
                 <p><br>Cachorro: <br> ⤷Antirrábica: Obrigatória por lei. Protege contra a raiva, doença fatal e transmissível a humanos.
            <br> ⤷V8 ou V10 (Polivalente): Protege contra múltiplas doenças graves, como Cinomose, Parvovirose e Leptospirose. <br> ⤷Contra a Gripe Canina (Tosse dos Canis): Indicada para pets têm contato com outros animais <br>
             ⤷Contra Giárdia: Protege contra infecção intestinal parasitária.</p> <br>
            </div>
           
             <div class="seg-colu">
              <p> Gatos: <br>  ⤷Antirrábica: Também é obrigatória por lei para gatos. <br>
             ⤷Polivalente (V3, V4, V5): A V3, que protege contra Panleucopenia, Rinotraqueíte e Calicivirose. <br>	 ⤷Contra Leucemia Felina (FeLV): Frequentemente incluída na V4 ou V5. Muito recomendada para gatos com acesso à rua.
             ⤷Contra Bordetella: Indicada para gatos em situações de risco de exposição a infecções respiratórias.</p>
             </p>  
             </div>
        </div>
    </div>
    <div class="material quatro">
          <img src="cao-escudo.png" class="ft-titulo">
        <h1>Adoção Responsável: 10 Perguntas para Fazer a Si Mesmo</h1>
        <p>1. Tenho tempo suficiente? Cães precisam de passeios diários. Gatos precisam de brincadeiras e interação. Você tem tempo na sua rotina? <br>
            2. Minha moradia é adequada? O espaço é suficiente para o porte e energia do animal? É permitido pets? Há área segura? <br>
            3. Estou preparado para os custos? Você pode arcar com alimentação de qualidade e emergências veterinárias? <br>
            4. E por pelos, arranhaduras e bagunça? Animais soltam pelo, podem arranhar móveis (no caso dos gatos) e, eventualmente, fazerem sujeira. Você está preparado para isso? <br>
            5. E durante as férias ou viagens? Quem cuidará do seu animal? Você tem um plano ou recursos para um hotel ou petsitter? <br>
            6. Todos em casa estão de acordo? A adoção deve ser uma decisão da família. Conflitos podem levar ao abandono. <br>
            7. Estou disposto a me comprometer por anos? Um animal pode viver mais de 15 anos. É um compromisso de longo prazo. <br>
            8. Por que quero adotar? É por impulso, para presentear alguém ou para fazer companhia a outro animal? Todas essas são motivações arriscadas sem uma reflexão. <br>
            9. Estou disposto a educar e treinar? Filhotes e até adultos podem precisar de adestramento e paciência para aprender as regras da casa. <br>
            10. Você o verá como um membro da família? Um animal não é um objeto descartável. Ele dará amor, mas também dará trabalho. Ele será parte da sua família, na saúde e na doença. <br>
        </p>
    <b>Se respondeu "SIM" à maioria das perguntas, você está no caminho certo! </b>
    </div> 
    <div class="material dois">
        <img src="gato-escudo.png" class="ft-titulo">
        <h1>Prepare sua Casa para a Chegada do Novo Morador</h1>
        <p>A segurança do seu novo amigo é prioridade. Antes de ele chegar, é essencial se certificar que o ambiente seja "à prova de pets". Siga este checklist para garantir uma transição segura</p>
        <div class="duplas">
            <img src="gato-cachorro.png" > <p>Verifique se suas plantas são seguras. Comuns como copo-de-leite, espada-de-são-jorge e lírio são venenosas para cães e gatos.</p>
        </div>
        <div class="duplas">
            <img src="gato-cachorro.png" ><p>Guarde todos os produtos em armários fechados.</p>
        </div>
        <div class="duplas">
           <img src="gato-cachorro.png" > <p> Proteja os fios e cabos elétricos com canaletas ou esconda-os atrás de móveis para evitar que sejam mastigados.</p>
        </div>
        <div class="duplas">
           <img src="gato-cachorro.png" > <p> Use modelos de lixeiras com tampa e mantenha-as sempre fechadas.</p>
        </div>
        <div class="duplas">
          <img src="gato.png">  <p>Item NÃO OPCIONAL. Gatos podem se machucar gravemente ou até morrer em quedas. A instalação de telas de proteção é um ato de amor e responsabilidade.</p>
        </div>
        <div class="duplas">
            <img src="gato.png"> <p>Providere um cantinho tranquilo, como uma caixa ou uma cama, para que ele se esconda se sentir medo.</p>
        </div>
    </div>
    <div class="material cinco">
          <img src="cao-escudo.png" class="ft-titulo">
          <h1>Animal Adulto vs. Filhote: As Vantagens de Adotar um Maduro</h1>
          <p>
            A fofura extrema de um filhote é inegável. Mas você já considerou as inúmeras vantagens de dar uma chance a um animal adulto?
           <br> Você sabe exatamente o que está levando para casa, se é tranquilo, brincalhão, medroso ou amigável. Com um filhote, isso é uma surpresa. Além disso, são mais calmos e se contentam com caminhadas mais curtas e longos cochilos ao seu lado, Com um adulto, você não terá a surpresa de adotar um "filhote" que se transforma em um cão de grande porte.
           <br>E os Filhotes? <br>
           Filhotes são maravilhosos, mas demandam tempo, paciência e dedicação equivalentes a de um bebê. É necessário socializar, ensinar a fazer as necessidades no local certo, lidar com a fase de dentição (que eles mordem TUDO) e lidar com sua energia aparentemente infinita.
           <br>
           Enquanto um filhote é uma "tela em branco" que você precisará moldar, um animal adulto é muitas vezes uma "obra de arte" pronta, apenas esperando o lugar certo para ser exibida. Dar uma chance a um animal adulto é salvar uma vida com a certeza de estar ganhando um amor maduro e gratificante.
          </p>
    </div>
</div>
<br>
 <footer class="rodape">
        <p>© 2024 Patinhas à vista - Guaíba - Todos os direitos reservados. Feito com amor para nossos amigos de quatro patas.</p>
    </footer>
</body>
</html>