<?php
require_once __DIR__ . '/includes/config.php';
http_response_code(404);

$pagina = 'estoque';
$titulo = 'Página não encontrada';
$descricao = 'Essa página não existe ou o carro já foi vendido.';
require __DIR__ . '/componentes/header.php';

$sugestoes = array_slice(array_values(array_filter(carros(), fn ($c) => $c['destaque'])), 0, 3);
?>

<section class="secao">
    <div class="container">
        <div class="vazio">
            <h1>Essa página saiu de circulação</h1>
            <p>O endereço pode estar errado, ou o carro que você procurava já foi vendido. Veja o que temos agora.</p>
            <a class="botao" href="estoque.php">Ver estoque completo</a>
        </div>
        <div class="secao__cab espaco-cima"><h2>Carros em destaque</h2></div>
        <div class="grade grade--3">
            <?php foreach ($sugestoes as $c):
                card_carro([
                    'id' => $c['id'], 'imagem' => $c['imagem'], 'titulo' => $c['nome'],
                    'texto' => $c['ano'] . ' · ' . km($c['km']) . ' · ' . $c['combustivel'],
                    'link' => url_carro($c['id']), 'preco' => moeda($c['preco']),
                    'selo' => $c['selo'], 'placa' => placa_de($c['id']),
                ]);
            endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
