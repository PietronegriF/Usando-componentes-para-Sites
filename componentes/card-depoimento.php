<?php
/**
 * COMPONENTE 3 — Card de depoimento
 *
 * Foto do cliente + texto do depoimento + link para o carro comprado,
 * mais as estrelas de avaliação (outro objeto).
 *
 * Exemplo:
 *   card_depoimento([
 *       'foto' => 'ana.svg', 'nome' => 'Ana Lima',
 *       'texto' => 'Atendimento excelente!', 'estrelas' => 5,
 *       'link' => 'carro.php?id=3', 'rotulo' => 'ID.4',
 *   ]);
 */
function card_depoimento(array $d): void
{
    $d += [
        'foto'     => '',             // IMAGEM (opcional; sem foto mostra as iniciais)
        'nome'     => 'Cliente',
        'texto'    => '',             // TEXTO
        'link'     => 'estoque.php',  // LINK
        'rotulo'   => 'Ver o carro',
        'estrelas' => 5,              // OUTRO OBJETO: avaliação
        'cidade'   => '',
    ];
    $estrelas = max(0, min(5, (int) $d['estrelas']));
    ?>
    <figure class="card-depoimento">
        <div class="estrelas" role="img" aria-label="<?= $estrelas ?> de 5 estrelas">
            <?= str_repeat('<span class="on">★</span>', $estrelas) . str_repeat('<span>★</span>', 5 - $estrelas) ?>
        </div>
        <blockquote><p><?= e($d['texto']) ?></p></blockquote>
        <figcaption>
            <?php if ($d['foto']): ?>
                <img src="<?= e(img_src($d['foto'])) ?>" alt="Foto de <?= e($d['nome']) ?>" width="56" height="56" loading="lazy">
            <?php else: ?>
                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($d['nome'], 0, 1) . mb_substr(strrchr(' ' . $d['nome'], ' '), 1, 1))) ?></span>
            <?php endif; ?>
            <span>
                <strong><?= e($d['nome']) ?></strong>
                <?php if ($d['cidade']): ?><small><?= e($d['cidade']) ?></small><?php endif; ?>
                <a href="<?= e($d['link']) ?>"><?= e($d['rotulo']) ?></a>
            </span>
        </figcaption>
    </figure>
    <?php
}
