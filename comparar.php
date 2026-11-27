<?php
require_once __DIR__ . '/includes/config.php';

// ids vêm da URL: comparar.php?ids=1,3,5 (o JavaScript monta o link a partir dos carros marcados)
$ids = array_slice(array_unique(array_filter(array_map('intval', explode(',', (string) ($_GET['ids'] ?? ''))))), 0, 3);
$selecionados = array_values(array_filter(array_map('achar_carro', $ids)));

$pagina = 'estoque';
$titulo = 'Comparar carros';
$descricao = 'Compare preço, ano, quilometragem e potência de até três carros lado a lado.';
require __DIR__ . '/componentes/header.php';

/** Marca a melhor célula de uma linha (menor ou maior valor). */
function melhor(array $valores, bool $menor): array
{
    if (count($valores) < 2) return [];
    if (count(array_unique($valores)) === 1) return []; // empate: ninguém é "o melhor"
    $alvo = $menor ? min($valores) : max($valores);
    return array_keys(array_filter($valores, fn ($v) => $v === $alvo));
}

$linhas = [
    ['Preço',         fn ($c) => moeda($c['preco']),     fn ($c) => $c['preco'],            true],
    ['Ano',           fn ($c) => $c['ano'],              fn ($c) => $c['ano'],              false],
    ['Quilometragem', fn ($c) => km($c['km']),           fn ($c) => $c['km'],               true],
    ['Potência',      fn ($c) => $c['potencia'],         fn ($c) => (int) $c['potencia'],   false],
    ['Câmbio',        fn ($c) => $c['cambio'],           null,                              null],
    ['Combustível',   fn ($c) => $c['combustivel'],      null,                              null],
    ['Categoria',     fn ($c) => ucfirst($c['categoria']), null,                            null],
    ['Cor',           fn ($c) => $c['cor'],              null,                              null],
];
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Comparar carros</h1>
        <p>Preço, ano, quilometragem e potência lado a lado. O melhor valor de cada linha fica destacado.</p>
    </div>
</section>

<section class="secao secao--curta">
    <div class="container">
        <?php if (count($selecionados) < 2): ?>
            <div class="vazio" data-comparar-vazio>
                <h2>Escolha ao menos dois carros</h2>
                <p>Marque a opção “Comparar” nos carros do estoque. Você pode comparar até três de uma vez.</p>
                <a class="botao" href="estoque.php">Ir para o estoque</a>
            </div>
        <?php else: ?>
            <div class="tabela-rolagem">
                <table class="comparar">
                    <thead>
                        <tr>
                            <td></td>
                            <?php foreach ($selecionados as $c): ?>
                                <th scope="col">
                                    <?php card_carro([
                                        'id' => $c['id'], 'imagem' => $c['imagem'], 'titulo' => $c['nome'],
                                        'texto' => $c['marca'], 'link' => url_carro($c['id']), 'preco' => moeda($c['preco']),
                                        'rotulo' => 'Ver carro', 'favorito' => false, 'comparar' => false,
                                    ]); ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($linhas as [$rotulo, $texto, $valor, $menor]):
                            $destaque = $valor ? melhor(array_map($valor, $selecionados), $menor) : []; ?>
                            <tr>
                                <th scope="row"><?= e($rotulo) ?></th>
                                <?php foreach ($selecionados as $i => $c): ?>
                                    <td<?= in_array($i, $destaque, true) ? ' class="melhor"' : '' ?>><?= e($texto($c)) ?><?= in_array($i, $destaque, true) ? ' <span class="sr-only">(melhor)</span>' : '' ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="comparar__legenda"><span class="melhor-marca"></span> Melhor valor da linha: menor preço e quilometragem, maior ano e potência.</p>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
