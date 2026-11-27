<?php
/**
 * COMPONENTE 4 — Card de equipe (extra)
 *
 * Foto + nome/cargo + link de WhatsApp + especialidades (outro objeto).
 */
function card_equipe(array $d): void
{
    $d += [
        'foto'          => 'ana.svg',   // IMAGEM
        'nome'          => 'Pessoa',
        'cargo'         => '',          // TEXTO
        'texto'         => '',
        'link'          => '#',         // LINK
        'rotulo'        => 'Falar no WhatsApp',
        'especialidades' => [],         // OUTRO OBJETO
    ];
    ?>
    <article class="card-equipe">
        <img src="assets/img/<?= e($d['foto']) ?>" alt="Foto de <?= e($d['nome']) ?>" width="200" height="200" loading="lazy">
        <div>
            <h3><?= e($d['nome']) ?></h3>
            <p class="cargo"><?= e($d['cargo']) ?></p>
            <p><?= e($d['texto']) ?></p>
            <?php if ($d['especialidades']): ?>
                <ul class="chips">
                    <?php foreach ($d['especialidades'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a class="link-seta" href="<?= e($d['link']) ?>" target="_blank" rel="noopener"><?= e($d['rotulo']) ?></a>
        </div>
    </article>
    <?php
}
