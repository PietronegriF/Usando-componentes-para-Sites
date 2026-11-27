<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'sobre';
$titulo = 'Sobre nós';
$descricao = 'Conheça a história, a equipe e o jeito Vértice de vender carros.';
require __DIR__ . '/componentes/header.php';

$zap = fn (string $msg) => 'https://wa.me/' . SITE_WHATS . '?text=' . rawurlencode($msg);
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Carro bom não precisa de enrolação</h1>
        <p>A Vértice nasceu em 2009 com uma regra simples: só vendemos o carro que levaríamos para a nossa família.</p>
    </div>
</section>

<section class="secao">
    <div class="container sobre__grade">
        <div>
            <h2>Nossa história</h2>
            <p>Começamos com uma garagem para seis carros e um caderno de revisões. Hoje são três lojas e uma oficina própria, mas o caderno continua: todo carro tem histórico escrito, do primeiro dono à última troca de óleo.</p>
            <p>Mostramos o laudo antes do preço e deixamos você levar o carro para uma oficina de sua confiança antes de fechar negócio.</p>
        </div>
        <ol class="linha-tempo">
            <li><b>2009</b><span>Abrimos a primeira garagem, com seis carros.</span></li>
            <li><b>2014</b><span>Inauguramos a oficina própria e o laudo de 120 itens.</span></li>
            <li><b>2019</b><span>Chegamos ao milésimo carro vendido com garantia por escrito.</span></li>
            <li><b>2023</b><span>Começamos a vender carros elétricos, com carregador incluso.</span></li>
        </ol>
    </div>
</section>

<section class="secao secao--cinza">
    <div class="container">
        <div class="secao__cab"><h2>Quem atende você</h2></div>
        <div class="grade grade--3">
            <?php
            card_equipe([
                'foto' => 'equipe-xerenilson.jpg', 'nome' => 'Xerenilson Fotocópia', 'cargo' => 'Consultor de vendas',
                'texto' => 'Ajuda a comparar modelos e a achar o carro certo para o seu uso.',
                'link' => $zap('Olá, Xerenilson! Vim pelo site.'), 'especialidades' => ['SUVs', 'Picapes'],
            ]);
            card_equipe([
                'foto' => 'equipe-larzo.jpg', 'nome' => 'Larzo Aurélio', 'cargo' => 'Especialista em financiamento',
                'texto' => 'Compara propostas de vários bancos e explica cada custo antes de você assinar.',
                'link' => $zap('Olá, Larzo! Quero simular um financiamento.'), 'especialidades' => ['Crédito', 'Troca'],
            ]);
            card_equipe([
                'foto' => 'equipe-lindibibi.jpg', 'nome' => 'Lindibibi Habibi', 'cargo' => 'Chefe da oficina',
                'texto' => 'Comanda a inspeção de 120 itens que todo carro faz antes de ir para a vitrine.',
                'link' => $zap('Olá, Lindibibi! Quero saber mais sobre o laudo.'), 'especialidades' => ['Laudo', 'Elétricos'],
            ]);
            ?>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="secao__cab"><h2>O que prometemos</h2></div>
        <div class="grade grade--3">
            <?php
            card_servico([
                'imagem' => commons_url('Mechanic works on car engine performing routine maintenance and inspections on vehicle parts.jpg', 800), 'alt' => 'Mecânico revisando o motor de um carro', 'titulo' => 'Laudo antes do preço',
                'texto' => 'Você vê a inspeção completa antes de falar de valores.',
                'link' => 'estoque.php', 'rotulo' => 'Ver carros com laudo',
            ]);
            card_servico([
                'imagem' => commons_url('Someone handing a key over.jpg', 800), 'alt' => 'Mão entregando a chave de um carro', 'titulo' => 'Garantia por escrito',
                'texto' => 'Sem letras miúdas: o que está coberto fica no contrato.',
                'link' => 'contato.php?assunto=garantia', 'rotulo' => 'Tirar dúvidas',
            ]);
            card_servico([
                'imagem' => commons_url('Cars for sale (6046441241).jpg', 800), 'alt' => 'Carros expostos para venda', 'titulo' => 'Recompra garantida',
                'texto' => 'Se mudar de ideia em 7 dias, devolvemos o valor do carro.',
                'link' => 'contato.php', 'rotulo' => 'Falar com a gente',
                'etiqueta' => '7 dias',
            ]);
            ?>
        </div>
    </div>
</section>

<section class="secao secao--curta" id="creditos">
    <div class="container">
        <h2>Créditos das imagens</h2>
        <p class="creditos__intro">Fotos do Wikimedia Commons, usadas sob licenças livres. As fotos dos carros trazem o autor em cada anúncio. As fotos da equipe são do próprio grupo.</p>
        <ul class="creditos">
            <li><a href="<?= e(commons_pagina('Handshake (319795901).jpg')) ?>" target="_blank" rel="noopener">Aperto de mãos</a>: wadebetter (CC BY-SA 2.0)</li>
            <li><a href="<?= e(commons_pagina('Used car dealership in Santiago, Chile.jpg')) ?>" target="_blank" rel="noopener">Pátio de carros usados</a>: order_242 (CC BY-SA 2.0)</li>
            <li><a href="<?= e(commons_pagina('Mechanic works on car engine performing routine maintenance and inspections on vehicle parts.jpg')) ?>" target="_blank" rel="noopener">Mecânico revisando um motor</a>: Shixart1985</li>
            <li><a href="<?= e(commons_pagina('Someone handing a key over.jpg')) ?>" target="_blank" rel="noopener">Entrega da chave</a>: @kaboompics</li>
            <li><a href="<?= e(commons_pagina('Cars for sale (6046441241).jpg')) ?>" target="_blank" rel="noopener">Carros à venda</a>: Helgi Halldórsson (CC BY-SA 2.0)</li>
        </ul>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
