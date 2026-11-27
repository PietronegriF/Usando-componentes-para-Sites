<?php
/**
 * COMPONENTE — Perguntas frequentes (acordeão com <details>, funciona sem JavaScript)
 *
 * faq([['Pergunta?', 'Resposta.'], ...], 'Título opcional');
 */
function faq(array $itens, string $titulo = 'Perguntas frequentes'): void
{
    ?>
    <section class="faq" aria-labelledby="faq-titulo">
        <h2 id="faq-titulo"><?= e($titulo) ?></h2>
        <div class="faq__lista">
            <?php foreach ($itens as $i => [$pergunta, $resposta]): ?>
                <details<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($pergunta) ?></summary>
                    <p><?= e($resposta) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}
