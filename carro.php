<?php
require_once __DIR__ . '/includes/config.php';

$id    = (int) ($_GET['id'] ?? 0);
$carro = achar_carro($id);

if (!$carro) {
    require __DIR__ . '/404.php';
    exit;
}

$pagina    = 'estoque';
$titulo    = $carro['nome'] . ' ' . $carro['ano'];
$descricao = $carro['descricao'];
$imagemOg  = $carro['imagem'];
$fotos     = galeria($carro);
$mensagemWhats = sprintf('Olá! Tenho interesse no %s %d (placa %s) por %s.', $carro['nome'], $carro['ano'], placa_de($carro['id']), moeda($carro['preco']));

// Dados estruturados (SEO): aparecem como resultado rico no Google
$extraHead = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org', '@type' => 'Car',
    'name' => $carro['nome'], 'description' => $carro['descricao'],
    'brand' => ['@type' => 'Brand', 'name' => $carro['marca']],
    'vehicleModelDate' => (string) $carro['ano'], 'color' => $carro['cor'], 'fuelType' => $carro['combustivel'],
    'mileageFromOdometer' => ['@type' => 'QuantitativeValue', 'value' => $carro['km'], 'unitCode' => 'KMT'],
    'image' => $carro['imagem'],
    'offers' => ['@type' => 'Offer', 'price' => $carro['preco'], 'priceCurrency' => 'BRL',
        'availability' => 'https://schema.org/InStock', 'url' => url_base() . '/' . url_carro($carro['id'])],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';

// Carros parecidos: mesma categoria primeiro, depois os demais
$parecidos = array_values(array_filter(carros(), fn ($c) => $c['id'] !== $carro['id']));
usort($parecidos, fn ($a, $b) => ($b['categoria'] === $carro['categoria']) <=> ($a['categoria'] === $carro['categoria']));
$parecidos = array_slice($parecidos, 0, 3);

require __DIR__ . '/componentes/header.php';
?>

<section class="secao secao--curta">
    <div class="container">
        <nav class="migalhas" aria-label="Você está em">
            <a href="index.php">Início</a> / <a href="estoque.php">Estoque</a> / <a href="estoque.php?categoria=<?= urlencode($carro['categoria']) ?>"><?= e(ucfirst($carro['categoria'])) ?></a> / <span><?= e($carro['nome']) ?></span>
        </nav>

        <div class="detalhe">
            <div class="galeria" data-galeria>
                <div class="galeria__principal">
                    <img src="<?= e($fotos[0]['arquivo']) ?>" alt="<?= e($carro['nome']) ?> na cor <?= e($carro['cor']) ?>" width="1280" height="800" data-galeria-img fetchpriority="high" referrerpolicy="no-referrer" onerror="<?= e(IMG_ERRO) ?>">
                    <?php if ($carro['selo']): ?><span class="selo"><?= e($carro['selo']) ?></span><?php endif; ?>
                </div>
                <?php if (count($fotos) > 1): ?>
                <ul class="galeria__miniaturas">
                    <?php foreach ($fotos as $i => $f): ?>
                        <li><button type="button" data-foto="<?= e($f['arquivo']) ?>" data-alt="<?= e($carro['nome']) ?> — <?= e(mb_strtolower($f['rotulo'])) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                            <img src="<?= e($f['miniatura']) ?>" alt="" width="400" height="250" loading="lazy" referrerpolicy="no-referrer" onerror="<?= e(IMG_ERRO) ?>">
                            <span><?= e($f['rotulo']) ?></span>
                        </button></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <p class="galeria__creditos">
                    Fotos: <?php foreach ($fotos as $i => $f): ?><a href="<?= e($f['pagina']) ?>" target="_blank" rel="noopener"><?= e($f['autor'] ?: 'autor no Commons') ?></a><?= $i < count($fotos) - 1 ? ', ' : '' ?><?php endforeach; ?>
                    — Wikimedia Commons, licenças livres (veja cada página).
                </p>
            </div>

            <div class="detalhe__info">
                <span class="placa"><span class="placa__faixa">BRASIL</span><span class="placa__num"><?= e(placa_de($carro['id'])) ?></span></span>
                <h1><?= e($carro['nome']) ?></h1>
                <p class="detalhe__sub"><?= $carro['ano'] ?> · <?= km($carro['km']) ?> · <?= e($carro['combustivel']) ?> · <?= e($carro['cor']) ?></p>
                <p class="detalhe__preco"><?= moeda($carro['preco']) ?></p>
                <p class="detalhe__parcela">ou 48x de <strong><?= moeda(parcela_price($carro['preco'] * .7, .0149, 48)) ?></strong> com 30% de entrada</p>
                <p><?= e($carro['descricao']) ?></p>
                <div class="detalhe__botoes">
                    <a class="botao" href="https://wa.me/<?= e(SITE_WHATS) ?>?text=<?= rawurlencode($mensagemWhats) ?>" target="_blank" rel="noopener">Chamar no WhatsApp</a>
                    <a class="botao botao--fantasma" href="contato.php?carro=<?= $carro['id'] ?>&amp;assunto=testdrive">Agendar test-drive</a>
                </div>
                <div class="detalhe__acoes">
                    <button class="fav fav--texto" type="button" data-fav="<?= $carro['id'] ?>" aria-pressed="false">
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.2 3 4.8 6.4 4.8c2 0 3.6 1.1 4.6 2.6 1-1.5 2.6-2.6 4.6-2.6 3.4 0 5.5 3.4 4 6.9C19.5 16.4 12 21 12 21z"/></svg>
                        <span data-fav-rotulo>Favoritar</span>
                    </button>
                    <label class="comparar-opcao comparar-opcao--solta"><input type="checkbox" data-comparar="<?= $carro['id'] ?>"><span>Comparar</span></label>
                    <button class="fav fav--texto" type="button" data-compartilhar data-titulo="<?= e($carro['nome']) ?> na <?= e(SITE_NOME) ?>">
                        <span data-compartilhar-rotulo>Compartilhar</span>
                    </button>
                </div>
                <ul class="selos-confianca">
                    <li>Laudo cautelar aprovado</li>
                    <li>Garantia de 6 meses</li>
                    <li>Revisado em 120 itens</li>
                </ul>
            </div>
        </div>

        <div class="detalhe__colunas">
            <div>
                <h2>Ficha técnica</h2>
                <table class="ficha">
                    <tr><th scope="row">Marca</th><td><?= e($carro['marca']) ?></td></tr>
                    <tr><th scope="row">Categoria</th><td><?= e(ucfirst($carro['categoria'])) ?></td></tr>
                    <tr><th scope="row">Ano</th><td><?= $carro['ano'] ?></td></tr>
                    <tr><th scope="row">Quilometragem</th><td><?= km($carro['km']) ?></td></tr>
                    <tr><th scope="row">Câmbio</th><td><?= e($carro['cambio']) ?></td></tr>
                    <tr><th scope="row">Combustível</th><td><?= e($carro['combustivel']) ?></td></tr>
                    <tr><th scope="row">Potência</th><td><?= e($carro['potencia']) ?></td></tr>
                    <tr><th scope="row">Cor</th><td><?= e($carro['cor']) ?></td></tr>
                </table>

                <h2>O que vem no carro</h2>
                <ul class="lista-check lista-check--duas">
                    <?php foreach ($carro['itens'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
                </ul>
            </div>

            <aside class="simulador" data-simulador data-preco="<?= (int) $carro['preco'] ?>">
                <h2>Simule o financiamento</h2>
                <p class="simulador__aviso">Valores de exemplo, com taxa de 1,49% ao mês. A taxa final depende da análise de crédito.</p>
                <label for="sim-entrada">Entrada: <output data-saida-entrada></output></label>
                <input id="sim-entrada" type="range" min="0" max="80" step="5" value="30" data-entrada>
                <label for="sim-parcelas">Parcelas</label>
                <select id="sim-parcelas" data-parcelas>
                    <?php foreach ([12, 24, 36, 48, 60] as $p): ?>
                        <option value="<?= $p ?>" <?= $p === 48 ? 'selected' : '' ?>><?= $p ?>x</option>
                    <?php endforeach; ?>
                </select>
                <div class="simulador__resultado" aria-live="polite">
                    <span>Parcela estimada</span>
                    <strong data-resultado>—</strong>
                    <small data-detalhe></small>
                </div>
                <a class="botao botao--bloco" href="contato.php?assunto=financiamento&amp;carro=<?= $carro['id'] ?>">Pedir análise de crédito</a>
            </aside>
        </div>
    </div>
</section>

<section class="secao secao--cinza">
    <div class="container">
        <div class="secao__cab"><h2>Você também pode gostar</h2><a class="link-seta" href="estoque.php">Ver todos</a></div>
        <div class="grade grade--3">
            <?php foreach ($parecidos as $c):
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
