<?php
/**
 * COMPONENTE — Campo de formulário (rótulo + campo + erro)
 *
 * campo(['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email'], $dados, $erros);
 * tipos: text, email, tel, number, date, textarea, select (use 'opcoes' => [valor => rótulo])
 */
function campo(array $d, array $valores = [], array $erros = []): void
{
    $d += ['tipo' => 'text', 'rotulo' => '', 'opcoes' => [], 'ajuda' => '', 'linhas' => 5,
           'placeholder' => '', 'autocomplete' => '', 'extra' => ''];
    $n    = $d['nome'];
    $v    = $valores[$n] ?? '';
    $erro = $erros[$n] ?? null;
    $desc = trim(($erro ? "erro-$n " : '') . ($d['ajuda'] ? "ajuda-$n" : ''));
    $attr = 'id="' . e($n) . '" name="' . e($n) . '"'
        . ($desc ? ' aria-describedby="' . e($desc) . '"' : '')
        . ($erro ? ' aria-invalid="true"' : '')
        . ($d['autocomplete'] ? ' autocomplete="' . e($d['autocomplete']) . '"' : '')
        . ($d['placeholder'] ? ' placeholder="' . e($d['placeholder']) . '"' : '')
        . ' ' . $d['extra'];
    ?>
    <div class="campo<?= $erro ? ' campo--erro' : '' ?>">
        <label for="<?= e($n) ?>"><?= e($d['rotulo']) ?></label>
        <?php if ($d['tipo'] === 'textarea'): ?>
            <textarea <?= $attr ?> rows="<?= (int) $d['linhas'] ?>"><?= e($v) ?></textarea>
        <?php elseif ($d['tipo'] === 'select'): ?>
            <select <?= $attr ?>>
                <?php foreach ($d['opcoes'] as $valor => $rotulo): ?>
                    <option value="<?= e($valor) ?>" <?= (string) $v === (string) $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input type="<?= e($d['tipo']) ?>" value="<?= e($v) ?>" <?= $attr ?>>
        <?php endif; ?>
        <?php if ($d['ajuda']): ?><p class="ajuda" id="ajuda-<?= e($n) ?>"><?= e($d['ajuda']) ?></p><?php endif; ?>
        <?php if ($erro): ?><p class="erro" id="erro-<?= e($n) ?>"><?= e($erro) ?></p><?php endif; ?>
    </div>
    <?php
}
