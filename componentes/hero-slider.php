<?php
/**
 * COMPONENTE — Vitrine rotativa ("carro da vez")
 *
 * Cada slide tem imagem, texto, link e outros objetos (preço, selo, placa).
 *
 * hero_slider([[
 *     'imagem' => 'https://.../foto.jpg', 'titulo' => 'Golf GTI', 'texto' => '2025 · 0 km',
 *     'link' => 'carro.php?id=1', 'rotulo' => 'Ver carro', 'preco' => 'R$ 389.900',
 *     'selo' => 'Zero km', 'placa' => 'ABC1D23',
 * ], ...]);
 */
function hero_slider(array $slides): void
{
    ?>
    <div class="vitrine" data-slider role="region" aria-roledescription="carrossel" aria-label="Carros em destaque">
        <div class="vitrine__slides" aria-live="off">
            <?php foreach ($slides as $i => $s):
                $s += ['rotulo' => 'Ver carro', 'preco' => '', 'selo' => null, 'placa' => null, 'texto' => '']; ?>
                <article class="vitrine__slide<?= $i === 0 ? ' ativo' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> de <?= count($slides) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
                    <a class="vitrine__imagem" href="<?= e($s['link']) ?>" tabindex="-1" aria-hidden="true">
                        <img src="<?= e(img_src($s['imagem'])) ?>" alt="" width="800" height="500" referrerpolicy="no-referrer" onerror="<?= e(IMG_ERRO) ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
                    </a>
                    <div class="vitrine__info">
                        <div>
                            <?php if ($s['selo']): ?><span class="selo selo--solto"><?= e($s['selo']) ?></span><?php endif; ?>
                            <h2><?= e($s['titulo']) ?></h2>
                            <p><?= e($s['texto']) ?></p>
                        </div>
                        <div class="vitrine__preco">
                            <strong><?= e($s['preco']) ?></strong>
                            <?php if ($s['placa']): ?><span class="placa"><span class="placa__faixa">BRASIL</span><span class="placa__num"><?= e($s['placa']) ?></span></span><?php endif; ?>
                        </div>
                        <a class="botao botao--claro" href="<?= e($s['link']) ?>"><?= e($s['rotulo']) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="vitrine__controles">
            <button type="button" data-anterior aria-label="Carro anterior">&#8592;</button>
            <div class="vitrine__pontos">
                <?php foreach ($slides as $i => $s): ?>
                    <button type="button" data-ponto="<?= $i ?>" aria-label="Ir para <?= e($s['titulo']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button>
                <?php endforeach; ?>
            </div>
            <button type="button" data-proximo aria-label="Próximo carro">&#8594;</button>
        </div>
    </div>
    <?php
}
