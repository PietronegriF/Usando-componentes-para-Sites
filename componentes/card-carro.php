<?php
/**
 * COMPONENTE 1 — Card de carro
 *
 * Reutilizável e personalizável: cada chamada recebe imagem, texto, link
 * e outros objetos (selo, preço, placa, favoritar e comparar).
 *
 * Exemplo:
 *   card_carro([
 *       'id' => 1, 'imagem' => 'https://.../foto.jpg', 'titulo' => 'Golf GTI',
 *       'texto'  => '2025 · 0 km', 'link' => 'carro.php?id=1',
 *       'preco'  => 'R$ 389.900', 'selo' => 'Zero km', 'placa' => 'ABC1D23',
 *   ]);
 */
function card_carro(array $d): void
{
    $d += [
        'id'       => 0,
        'imagem'   => 'carro-padrao.svg', // IMAGEM (arquivo em assets/img ou URL)
        'alt'      => '',
        'titulo'   => 'Carro',
        'texto'    => '',                // TEXTO
        'link'     => '#',               // LINK
        'rotulo'   => 'Ver detalhes',
        'preco'    => '',                // OUTROS OBJETOS:
        'selo'     => null,              //   selo (etiqueta)
        'placa'    => null,              //   placa Mercosul
        'favorito' => true,              //   botão de favoritar
        'comparar' => true,              //   botão de comparar
    ];
    ?>
    <article class="card-carro" data-carro="<?= (int) $d['id'] ?>">
        <a class="card-carro__imagem" href="<?= e($d['link']) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e(img_src($d['imagem'])) ?>" alt="<?= e($d['alt'] ?: $d['titulo']) ?>" loading="lazy" width="800" height="500" referrerpolicy="no-referrer" onerror="<?= e(IMG_ERRO) ?>">
            <?php if ($d['selo']): ?><span class="selo"><?= e($d['selo']) ?></span><?php endif; ?>
        </a>
        <?php if ($d['favorito'] && $d['id']): ?>
            <button class="fav" type="button" data-fav="<?= (int) $d['id'] ?>" aria-pressed="false" aria-label="Favoritar <?= e($d['titulo']) ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.2 3 4.8 6.4 4.8c2 0 3.6 1.1 4.600 2.600 1-1.500 2.600-2.600 4.600-2.600 3.400 0 5.500 3.400 4 6.900C19.500 16.400 12 21 12 21z"/></svg>
            </button>
        <?php endif; ?>
        <div class="card-carro__corpo">
            <div class="card-carro__topo">
                <h3><a href="<?= e($d['link']) ?>"><?= e($d['titulo']) ?></a></h3>
                <?php if ($d['placa']): ?>
                    <span class="placa" title="Placa de exemplo"><span class="placa__faixa">BRASIL</span><span class="placa__num"><?= e($d['placa']) ?></span></span>
                <?php endif; ?>
            </div>
            <p class="card-carro__texto"><?= e($d['texto']) ?></p>
            <div class="card-carro__rodape">
                <strong class="preco"><?= e($d['preco']) ?></strong>
                <a class="link-seta" href="<?= e($d['link']) ?>"><?= e($d['rotulo']) ?></a>
            </div>
            <?php if ($d['comparar'] && $d['id']): ?>
                <label class="comparar-opcao">
                    <input type="checkbox" data-comparar="<?= (int) $d['id'] ?>">
                    <span>Comparar</span>
                </label>
            <?php endif; ?>
        </div>
    </article>
    <?php
}
