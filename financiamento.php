<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'financiamento';
$titulo = 'Financiamento';
$descricao = 'Simule o financiamento do seu carro: escolha a entrada, o número de parcelas e veja o valor na hora.';
require __DIR__ . '/componentes/header.php';

$selecionado = (int) ($_GET['carro'] ?? 0);
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Financiamento</h1>
        <p>Simule em segundos. A análise de crédito sai no mesmo dia, sem compromisso.</p>
    </div>
</section>

<section class="secao">
    <div class="container sobre__grade">
        <div class="simulador simulador--grande" data-simulador>
            <h2>Monte sua parcela</h2>
            <p class="simulador__aviso">Valores de exemplo. A taxa final depende da análise de crédito e do banco escolhido.</p>

            <label for="s-carro">Carro</label>
            <select id="s-carro" data-carro-select>
                <option value="" data-preco="0">Informar outro valor</option>
                <?php foreach (carros() as $c): ?>
                    <option value="<?= $c['id'] ?>" data-preco="<?= (int) $c['preco'] ?>" <?= $selecionado === $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?> · <?= moeda($c['preco']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="s-valor">Valor do carro (R$)</label>
            <input id="s-valor" type="number" min="10000" max="1000000" step="1000" value="100000" data-valor inputmode="numeric">

            <label for="sim-entrada">Entrada: <output data-saida-entrada></output></label>
            <input id="sim-entrada" type="range" min="0" max="80" step="5" value="30" data-entrada>

            <div class="simulador__duas">
                <div>
                    <label for="sim-parcelas">Parcelas</label>
                    <select id="sim-parcelas" data-parcelas>
                        <?php foreach ([12, 24, 36, 48, 60] as $p): ?>
                            <option value="<?= $p ?>" <?= $p === 48 ? 'selected' : '' ?>><?= $p ?>x</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="s-taxa">Taxa ao mês</label>
                    <select id="s-taxa" data-taxa>
                        <option value="1.29">1,29% (excelente)</option>
                        <option value="1.49" selected>1,49% (média)</option>
                        <option value="1.89">1,89% (padrão)</option>
                    </select>
                </div>
            </div>

            <div class="simulador__resultado" aria-live="polite">
                <span>Parcela estimada</span>
                <strong data-resultado>—</strong>
                <small data-detalhe></small>
            </div>
            <a class="botao botao--bloco" href="contato.php?assunto=financiamento">Pedir análise de crédito</a>
        </div>

        <div>
            <h2>Parcela por prazo</h2>
            <p>Veja como o prazo muda o valor mensal com a entrada e a taxa que você escolheu.</p>
            <table class="ficha ficha--tabela">
                <thead><tr><th scope="col">Prazo</th><th scope="col">Parcela</th><th scope="col">Total pago</th></tr></thead>
                <tbody data-tabela></tbody>
            </table>

            <h2 class="espaco-cima">O que você precisa levar</h2>
            <ul class="lista-check">
                <li>Documento com foto (RG ou CNH)</li>
                <li>Comprovante de renda dos últimos 3 meses</li>
                <li>Comprovante de residência</li>
            </ul>
        </div>
    </div>
</section>

<section class="secao secao--cinza">
    <div class="container container--estreito">
        <?php faq([
            ['Posso financiar com carro na troca?', 'Pode. Avaliamos o seu carro e o valor entra como parte da entrada. Se ele estiver financiado, quitamos a dívida junto ao banco.'],
            ['Qual é a entrada mínima?', 'A partir de 20% do valor do carro para seminovos e 30% para zero km, dependendo do banco e do seu perfil de crédito.'],
            ['Posso quitar antes do prazo?', 'Sim. Pela lei, você tem direito a abatimento proporcional dos juros ao antecipar parcelas ou quitar o contrato.'],
            ['A simulação garante a aprovação?', 'Não. Ela mostra uma estimativa. A taxa e a aprovação dependem da análise de crédito feita pelo banco.'],
        ]); ?>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
