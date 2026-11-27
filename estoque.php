<?php
require_once __DIR__ . '/includes/config.php';

const POR_PAGINA = 9;

// ---- Filtros vindos da URL (GET) ----
$q           = trim((string) ($_GET['q'] ?? ''));
$categoria   = trim((string) ($_GET['categoria'] ?? ''));
$combustivel = trim((string) ($_GET['combustivel'] ?? ''));
$cambio      = (string) ($_GET['cambio'] ?? '');
$anoMin      = (int) ($_GET['ano_min'] ?? 0);
$precoMax    = (int) ($_GET['max'] ?? 0);
$ordem       = (string) ($_GET['ordem'] ?? 'destaque');
$soFavoritos = isset($_GET['favoritos']);
$pagina_num  = max(1, (int) ($_GET['pagina'] ?? 1));

$lista = array_filter(carros(), function (array $c) use ($q, $categoria, $combustivel, $cambio, $anoMin, $precoMax): bool {
    if ($categoria !== '' && $c['categoria'] !== $categoria) return false;
    if ($combustivel !== '' && $c['combustivel'] !== $combustivel) return false;
    if ($cambio === 'manual' && !str_contains($c['cambio'], 'Manual')) return false;
    if ($cambio === 'automatico' && str_contains($c['cambio'], 'Manual')) return false;
    if ($anoMin > 0 && $c['ano'] < $anoMin) return false;
    if ($precoMax > 0 && $c['preco'] > $precoMax) return false;
    if ($q !== '') {
        $alvo = mb_strtolower($c['nome'] . ' ' . $c['marca'] . ' ' . $c['categoria'] . ' ' . $c['cor']);
        if (!str_contains($alvo, mb_strtolower($q))) return false;
    }
    return true;
});

usort($lista, match ($ordem) {
    'menor'  => fn ($a, $b) => $a['preco'] <=> $b['preco'],
    'maior'  => fn ($a, $b) => $b['preco'] <=> $a['preco'],
    'novo'   => fn ($a, $b) => [$b['ano'], $a['km']] <=> [$a['ano'], $b['km']],
    'km'     => fn ($a, $b) => $a['km'] <=> $b['km'],
    default  => fn ($a, $b) => [$b['destaque'], $a['id']] <=> [$a['destaque'], $b['id']],
});

$total        = count($lista);
$porPagina    = $soFavoritos ? 100 : POR_PAGINA; // favoritos são filtrados no navegador
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$pagina_num   = min($pagina_num, $totalPaginas);
$visiveis     = array_slice($lista, ($pagina_num - 1) * $porPagina, $porPagina);

// Filtros ativos (chips com botão de remover)
$ativos = [];
$rotulos = [
    'q' => fn ($v) => '“' . $v . '”', 'categoria' => fn ($v) => ucfirst($v), 'combustivel' => fn ($v) => $v,
    'cambio' => fn ($v) => $v === 'manual' ? 'Manual' : 'Automático', 'ano_min' => fn ($v) => 'A partir de ' . $v,
    'max' => fn ($v) => 'Até ' . moeda((int) $v),
];
foreach ($rotulos as $chave => $fn) {
    $valor = $_GET[$chave] ?? '';
    if ($valor !== '' && $valor !== '0') {
        $semEste = array_diff_key($_GET, [$chave => 1, 'pagina' => 1]);
        $ativos[] = ['rotulo' => $fn($valor), 'url' => 'estoque.php' . ($semEste ? '?' . http_build_query($semEste) : '')];
    }
}

$combustiveis = array_unique(array_column(carros(), 'combustivel'));
sort($combustiveis);

$pagina = 'estoque';
$titulo = 'Estoque';
$descricao = 'Veja todos os Volkswagen da Vértice Motors: Golf, Polo, T-Cross, Amarok e mais. Filtre por categoria, preço, ano e combustível.';
require __DIR__ . '/componentes/header.php';
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Estoque</h1>
        <p><span data-total><?= $total ?></span> carro<?= $total === 1 ? '' : 's' ?> encontrado<?= $total === 1 ? '' : 's' ?>.</p>
    </div>
</section>

<section class="secao secao--curta">
    <div class="container estoque">
        <aside class="estoque__lateral">
            <details class="filtros-caixa" open>
                <summary>Filtros</summary>
                <form class="filtros" method="get" action="estoque.php">
                    <?php if ($soFavoritos): ?><input type="hidden" name="favoritos" value="1"><?php endif; ?>
                    <div>
                        <label for="f-q">Buscar</label>
                        <input id="f-q" name="q" type="search" value="<?= e($q) ?>" placeholder="Modelo, marca ou cor">
                    </div>
                    <div>
                        <label for="f-cat">Categoria</label>
                        <select id="f-cat" name="categoria">
                            <option value="">Todas</option>
                            <?php foreach (categorias() as $cat => $qtd): ?>
                                <option value="<?= e($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>><?= e(ucfirst($cat)) ?> (<?= $qtd ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="f-comb">Combustível</label>
                        <select id="f-comb" name="combustivel">
                            <option value="">Todos</option>
                            <?php foreach ($combustiveis as $cb): ?>
                                <option value="<?= e($cb) ?>" <?= $combustivel === $cb ? 'selected' : '' ?>><?= e($cb) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <fieldset>
                        <legend>Câmbio</legend>
                        <label class="radio"><input type="radio" name="cambio" value="" <?= $cambio === '' ? 'checked' : '' ?>> Todos</label>
                        <label class="radio"><input type="radio" name="cambio" value="automatico" <?= $cambio === 'automatico' ? 'checked' : '' ?>> Automático</label>
                        <label class="radio"><input type="radio" name="cambio" value="manual" <?= $cambio === 'manual' ? 'checked' : '' ?>> Manual</label>
                    </fieldset>
                    <div>
                        <label for="f-ano">Ano a partir de</label>
                        <select id="f-ano" name="ano_min">
                            <option value="0">Qualquer</option>
                            <?php foreach ([2023, 2022, 2021, 2019, 2015] as $a): ?>
                                <option value="<?= $a ?>" <?= $anoMin === $a ? 'selected' : '' ?>><?= $a ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="f-max">Preço até</label>
                        <select id="f-max" name="max">
                            <option value="0">Qualquer valor</option>
                            <?php foreach ([80000, 120000, 200000, 300000] as $v): ?>
                                <option value="<?= $v ?>" <?= $precoMax === $v ? 'selected' : '' ?>><?= moeda($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="f-ordem">Ordenar por</label>
                        <select id="f-ordem" name="ordem">
                            <option value="destaque" <?= $ordem === 'destaque' ? 'selected' : '' ?>>Destaques</option>
                            <option value="menor" <?= $ordem === 'menor' ? 'selected' : '' ?>>Menor preço</option>
                            <option value="maior" <?= $ordem === 'maior' ? 'selected' : '' ?>>Maior preço</option>
                            <option value="novo" <?= $ordem === 'novo' ? 'selected' : '' ?>>Mais novos</option>
                            <option value="km" <?= $ordem === 'km' ? 'selected' : '' ?>>Menor quilometragem</option>
                        </select>
                    </div>
                    <div class="filtros__acoes">
                        <button class="botao" type="submit">Aplicar filtros</button>
                        <a class="botao botao--fantasma" href="estoque.php">Limpar</a>
                    </div>
                </form>
            </details>
        </aside>

        <div class="estoque__lista">
            <?php if ($ativos): ?>
                <ul class="chips-ativos" aria-label="Filtros aplicados">
                    <?php foreach ($ativos as $a): ?>
                        <li><a href="<?= e($a['url']) ?>" aria-label="Remover filtro <?= e($a['rotulo']) ?>"><?= e($a['rotulo']) ?> <span aria-hidden="true">×</span></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!$visiveis): ?>
                <div class="vazio">
                    <h2>Nenhum carro com esses filtros</h2>
                    <p>Tente outro modelo ou aumente o valor máximo. Ou conte o que procura e buscamos para você.</p>
                    <a class="botao" href="contato.php?assunto=encomenda">Encomendar meu carro</a>
                </div>
            <?php else: ?>
                <div class="grade grade--3" data-lista>
                    <?php foreach ($visiveis as $c):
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
                <div class="vazio" data-sem-favoritos hidden>
                    <h2>Você ainda não favoritou nenhum carro</h2>
                    <p>Toque no coração de um carro para guardá-lo aqui.</p>
                    <a class="botao" href="estoque.php">Ver todos os carros</a>
                </div>
                <?php paginacao($pagina_num, $totalPaginas, array_diff_key($_GET, ['pagina' => 1])); ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
