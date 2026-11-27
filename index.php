<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'inicio';
$titulo = null; // usa o título padrão do site
require __DIR__ . '/componentes/header.php';

$destaques  = array_slice(array_values(array_filter(carros(), fn ($c) => $c['destaque'])), 0, 4);
$categorias = categorias();

// Slides da vitrine: carros escolhidos pelo id, na cena "estrada"
$slides = [];
foreach ([1, 5, 7, 3, 2] as $id) {
    $c = achar_carro($id);
    if (!$c) continue;
    $slides[] = [
        'imagem' => $c['imagem'],
        'titulo' => $c['nome'],
        'texto'  => $c['ano'] . ' · ' . km($c['km']) . ' · ' . $c['combustivel'],
        'link'   => url_carro($c['id']),
        'rotulo' => 'Ver detalhes',
        'preco'  => moeda($c['preco']),
        'selo'   => $c['selo'],
        'placa'  => placa_de($c['id']),
    ];
}
?>

<section class="hero">
    <div class="container hero__grade">
        <div class="hero__texto">
            <h1>Seu próximo carro já está na vaga.</h1>
            <p class="hero__sub">Novos, seminovos e elétricos com laudo cautelar, garantia por escrito e financiamento aprovado no mesmo dia.</p>

            <form class="busca" action="estoque.php" method="get" role="search">
                <label for="busca-q">O que você procura?</label>
                <div class="busca__campos">
                    <input id="busca-q" name="q" type="search" placeholder="Modelo, marca ou cor">
                    <select name="categoria" aria-label="Categoria">
                        <option value="">Todas as categorias</option>
                        <?php foreach ($categorias as $cat => $qtd): ?>
                            <option value="<?= e($cat) ?>"><?= e(ucfirst($cat)) ?> (<?= $qtd ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <button class="botao" type="submit">Buscar carros</button>
                </div>
            </form>
        </div>

        <?php hero_slider($slides); ?>
    </div>
</section>

<section class="faixa-numeros" aria-label="A Vértice em números">
    <dl class="container numeros">
        <div><dt>carros em estoque</dt><dd><?= count(carros()) ?></dd></div>
        <div><dt>clientes atendidos desde 2009</dt><dd>4.800</dd></div>
        <div><dt>itens na inspeção de cada carro</dt><dd>120</dd></div>
        <div><dt>para aprovar seu financiamento</dt><dd>24 h</dd></div>
    </dl>
</section>

<section class="secao">
    <div class="container">
        <div class="secao__cab"><h2>Escolha pelo tipo de carro</h2></div>
        <ul class="tipos">
            <?php foreach ($categorias as $cat => $qtd): ?>
                <li><a href="estoque.php?categoria=<?= urlencode($cat) ?>">
                    <strong><?= e(ucfirst($cat)) ?></strong>
                    <span><?= $qtd ?> carros</span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="secao secao--cinza">
    <div class="container">
        <div class="secao__cab">
            <h2>Carros em destaque</h2>
            <a class="link-seta" href="estoque.php">Ver estoque completo</a>
        </div>
        <div class="grade grade--4">
            <?php foreach ($destaques as $c):
                card_carro([
                    'id'     => $c['id'],
                    'imagem' => $c['imagem'],
                    'titulo' => $c['nome'],
                    'texto'  => $c['ano'] . ' · ' . km($c['km']) . ' · ' . $c['combustivel'],
                    'link'   => url_carro($c['id']),
                    'preco'  => moeda($c['preco']),
                    'selo'   => $c['selo'],
                    'placa'  => placa_de($c['id']),
                ]);
            endforeach; ?>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="secao__cab"><h2>Comprar na Vértice leva quatro passos</h2></div>
        <ol class="passos">
            <li><h3>Escolha</h3><p>Filtre o estoque, compare até três carros lado a lado e favorite os que gostou.</p></li>
            <li><h3>Dirija</h3><p>Agende um test-drive. Se preferir, leve o carro para uma oficina de sua confiança.</p></li>
            <li><h3>Financie</h3><p>Simulamos em vários bancos. Você vê a parcela final antes de assinar qualquer coisa.</p></li>
            <li><h3>Retire</h3><p>Entregamos com tanque cheio, documentação em dia e garantia por escrito.</p></li>
        </ol>
    </div>
</section>

<section class="secao secao--escura">
    <div class="container">
        <div class="secao__cab"><h2>Como a Vértice cuida de você</h2></div>
        <div class="grade grade--4">
            <?php
            card_servico([
                'imagem' => commons_url('Handshake (319795901).jpg', 800), 'alt' => 'Aperto de mãos fechando um negócio', 'titulo' => 'Financiamento no mesmo dia',
                'texto' => 'Simulamos em vários bancos e você escolhe a menor parcela.',
                'link' => 'financiamento.php', 'rotulo' => 'Simular agora',
                'beneficios' => ['Entrada a partir de 20%', 'Até 60 parcelas'], 'etiqueta' => 'Mais procurado',
            ]);
            card_servico([
                'imagem' => commons_url('Used car dealership in Santiago, Chile.jpg', 800), 'alt' => 'Carros usados à venda em um pátio', 'titulo' => 'Compramos o seu carro',
                'texto' => 'Avaliação gratuita em 20 minutos, com valor justo de mercado.',
                'link' => 'vender.php', 'rotulo' => 'Avaliar meu carro',
                'beneficios' => ['Pagamento imediato', 'Aceitamos na troca'],
            ]);
            card_servico([
                'imagem' => commons_url('Mechanic works on car engine performing routine maintenance and inspections on vehicle parts.jpg', 800), 'alt' => 'Mecânico revisando o motor de um carro', 'titulo' => 'Revisão antes da entrega',
                'texto' => 'Cada carro passa por 120 itens de inspeção na nossa oficina.',
                'link' => 'sobre.php', 'rotulo' => 'Ver como funciona',
                'beneficios' => ['Laudo cautelar aprovado', 'Histórico de revisões'],
            ]);
            card_servico([
                'imagem' => commons_url('Someone handing a key over.jpg', 800), 'alt' => 'Mão entregando a chave de um carro', 'titulo' => 'Garantia Vértice',
                'texto' => 'Seis meses de garantia por escrito em todo seminovo.',
                'link' => 'contato.php?assunto=garantia', 'rotulo' => 'Entender a garantia',
                'beneficios' => ['Motor e câmbio cobertos', 'Assistência 24 horas'], 'etiqueta' => 'Incluso',
            ]);
            ?>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="secao__cab"><h2>Quem já saiu dirigindo</h2></div>
        <div class="grade grade--3">
            <?php
            card_depoimento([
                'nome' => 'Ana Lima', 'cidade' => 'Osasco, SP', 'estrelas' => 5,
                'texto' => 'Troquei meu carro antigo e saí com o ID.4 no mesmo dia. A avaliação foi transparente e a parcela coube no orçamento.',
                'link' => url_carro(3), 'rotulo' => 'Ver o ID.4',
            ]);
            card_depoimento([
                'nome' => 'Bruno Martins', 'cidade' => 'Guarulhos, SP', 'estrelas' => 5,
                'texto' => 'Levei a picape para uma oficina de confiança e o laudo da Vértice batia em tudo. Comprei sem medo.',
                'link' => url_carro(5), 'rotulo' => 'Ver a Amarok',
            ]);
            card_depoimento([
                'nome' => 'Carla Ribeiro', 'cidade' => 'Santo André, SP', 'estrelas' => 4,
                'texto' => 'Primeiro carro, muita dúvida. O pessoal explicou cada custo antes de eu assinar e ainda ajudou com o seguro.',
                'link' => url_carro(4), 'rotulo' => 'Ver o Polo',
            ]);
            ?>
        </div>
    </div>
</section>

<section class="secao secao--cinza">
    <div class="container container--estreito">
        <?php faq([
            ['Posso levar o carro para uma oficina antes de comprar?', 'Pode. Todos os carros têm laudo cautelar, e você é livre para pedir uma avaliação independente antes de fechar o negócio.'],
            ['Vocês aceitam meu carro como parte do pagamento?', 'Sim. Fazemos a avaliação gratuita em cerca de 20 minutos e o valor entra como entrada, mesmo que o carro esteja financiado.'],
            ['Quanto tempo leva a aprovação do financiamento?', 'Na maioria dos casos, no mesmo dia. Precisamos de documento com foto, comprovante de renda e de residência.'],
            ['O que a garantia Vértice cobre?', 'Motor, câmbio e parte elétrica por seis meses, com assistência 24 horas. O que está coberto fica descrito em contrato.'],
        ]); ?>
    </div>
</section>

<section class="chamada">
    <div class="container chamada__caixa">
        <div>
            <h2>Não achou o carro ideal?</h2>
            <p>Conte o que você procura. Se não tivermos no estoque, buscamos na nossa rede de lojas parceiras.</p>
        </div>
        <a class="botao botao--claro" href="contato.php?assunto=encomenda">Encomendar meu carro</a>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
