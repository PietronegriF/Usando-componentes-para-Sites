<?php
/**
 * COMPONENTE 2 — Card de serviço
 *
 * Imagem + título/texto + link, mais uma lista de benefícios
 * e uma etiqueta de destaque (outros objetos).
 *
 * Exemplo:
 *   card_servico([
 *       'imagem' => 'servico-garantia.svg', 'titulo' => 'Garantia Vértice',
 *       'texto'  => '...', 'link' => 'contato.php?assunto=garantia',
 *       'beneficios' => ['6 meses', 'Cobre motor e câmbio'], 'etiqueta' => 'Incluso',
 *   ]);
 */
function card_servico(array $d): void
{
    $d += [
        'imagem'     => 'servico-financiamento.svg',  // IMAGEM
        'alt'        => '',                           // descrição da imagem
        'titulo'     => 'Serviço',
        'texto'      => '',                           // TEXTO
        'link'       => 'contato.php',                // LINK
        'rotulo'     => 'Saiba mais',
        'beneficios' => [],                           // OUTRO OBJETO: lista
        'etiqueta'   => null,                         // OUTRO OBJETO: etiqueta
    ];
    ?>
    <article class="card-servico">
        <img src="<?= e(img_src($d['imagem'])) ?>" alt="<?= e($d['alt']) ?>" loading="lazy" width="800" height="500" referrerpolicy="no-referrer" onerror="<?= e(IMG_ERRO) ?>">
        <div class="card-servico__corpo">
            <?php if ($d['etiqueta']): ?><span class="etiqueta"><?= e($d['etiqueta']) ?></span><?php endif; ?>
            <h3><?= e($d['titulo']) ?></h3>
            <p><?= e($d['texto']) ?></p>
            <?php if ($d['beneficios']): ?>
                <ul class="lista-check">
                    <?php foreach ($d['beneficios'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a class="link-seta" href="<?= e($d['link']) ?>"><?= e($d['rotulo']) ?></a>
        </div>
    </article>
    <?php
}
