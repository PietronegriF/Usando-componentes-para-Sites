<?php
/**
 * COMPONENTE — Paginação
 *
 * paginacao($paginaAtual, $totalPaginas, $_GET);  // mantém os filtros da URL
 */
function paginacao(int $atual, int $total, array $params = [], string $arquivo = 'estoque.php'): void
{
    if ($total <= 1) {
        return;
    }
    $link = function (int $p) use ($params, $arquivo): string {
        $params['pagina'] = $p;
        return $arquivo . '?' . http_build_query($params);
    };
    ?>
    <nav class="paginacao" aria-label="Páginas de resultados">
        <?php if ($atual > 1): ?><a href="<?= e($link($atual - 1)) ?>" rel="prev">Anterior</a><?php endif; ?>
        <?php for ($p = 1; $p <= $total; $p++): ?>
            <a href="<?= e($link($p)) ?>"<?= $p === $atual ? ' aria-current="page"' : '' ?>><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($atual < $total): ?><a href="<?= e($link($atual + 1)) ?>" rel="next">Próxima</a><?php endif; ?>
    </nav>
    <?php
}
