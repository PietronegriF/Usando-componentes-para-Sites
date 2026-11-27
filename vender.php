<?php
require_once __DIR__ . '/includes/config.php';

$campos  = ['nome', 'telefone', 'email', 'marca_modelo', 'ano', 'km', 'estado', 'obs'];
$dados   = array_fill_keys($campos, '');
$dados['estado'] = 'bom';
$erros   = [];
$enviado = false;

$estados = ['otimo' => 'Ótimo — sem detalhes', 'bom' => 'Bom — marcas de uso normais', 'regular' => 'Regular — precisa de reparos'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = ler_post($campos);
    if (!csrf_ok())                              $erros['geral'] = 'Sua sessão expirou. Envie o formulário de novo.';
    if (mb_strlen($dados['nome']) < 3)           $erros['nome'] = 'Informe seu nome completo.';
    if (!telefone_valido($dados['telefone']))    $erros['telefone'] = 'Informe o telefone com DDD.';
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros['email'] = 'Informe um e-mail válido, como nome@email.com.';
    if (mb_strlen($dados['marca_modelo']) < 3)   $erros['marca_modelo'] = 'Informe marca e modelo, ex.: Polo 1.0 TSI.';
    if ((int) $dados['ano'] < 1995 || (int) $dados['ano'] > (int) date('Y') + 1) $erros['ano'] = 'Informe um ano válido, como 2019.';
    if (!ctype_digit($dados['km']))              $erros['km'] = 'Informe a quilometragem só com números.';
    if (!isset($estados[$dados['estado']]))      $erros['estado'] = 'Escolha o estado do carro.';

    if (!$erros) {
        registrar('avaliacoes', $dados);
        $enviado = true;
        csrf_renovar();
    }
}

$pagina = 'vender';
$titulo = 'Venda seu carro';
$descricao = 'Receba uma avaliação gratuita do seu carro em até 20 minutos e venda ou use na troca.';
require __DIR__ . '/componentes/header.php';
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Venda ou troque seu carro</h1>
        <p>Avaliação gratuita, valor justo de mercado e pagamento rápido.</p>
    </div>
</section>

<section class="secao">
    <div class="container contato__grade">
        <div>
            <?php if ($enviado): ?>
                <div class="aviso aviso--ok" role="status">
                    <h2>Recebemos os dados do seu carro, <?= e(explode(' ', $dados['nome'])[0]) ?>!</h2>
                    <p>Um avaliador vai ligar para <?= e($dados['telefone']) ?> em até 1 hora útil com uma proposta.</p>
                    <a class="botao" href="estoque.php">Ver carros do estoque</a>
                </div>
            <?php else: ?>
                <form class="formulario" method="post" action="vender.php" novalidate>
                    <h2>Conte sobre o seu carro</h2>
                    <?php if (isset($erros['geral'])): ?><p class="erro" role="alert"><?= e($erros['geral']) ?></p><?php endif; ?>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                    <div class="formulario__duas">
                        <?php campo(['nome' => 'nome', 'rotulo' => 'Seu nome completo', 'autocomplete' => 'name'], $dados, $erros); ?>
                        <?php campo(['nome' => 'telefone', 'rotulo' => 'Telefone com DDD', 'tipo' => 'tel', 'autocomplete' => 'tel', 'placeholder' => '(15) 99999-0000'], $dados, $erros); ?>
                    </div>
                    <?php campo(['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'autocomplete' => 'email'], $dados, $erros); ?>
                    <?php campo(['nome' => 'marca_modelo', 'rotulo' => 'Marca e modelo', 'placeholder' => 'Ex.: Polo 1.0 TSI'], $dados, $erros); ?>
                    <div class="formulario__duas">
                        <?php campo(['nome' => 'ano', 'rotulo' => 'Ano', 'tipo' => 'number', 'placeholder' => '2019', 'extra' => 'min="1995" inputmode="numeric"'], $dados, $erros); ?>
                        <?php campo(['nome' => 'km', 'rotulo' => 'Quilometragem', 'placeholder' => '45000', 'extra' => 'inputmode="numeric"'], $dados, $erros); ?>
                    </div>
                    <?php campo(['nome' => 'estado', 'rotulo' => 'Estado geral', 'tipo' => 'select', 'opcoes' => $estados], $dados, $erros); ?>
                    <?php campo(['nome' => 'obs', 'rotulo' => 'Observações (opcional)', 'tipo' => 'textarea', 'linhas' => 3, 'ajuda' => 'Conte sobre revisões, acessórios ou avarias.'], $dados, $erros); ?>
                    <button class="botao" type="submit">Pedir avaliação gratuita</button>
                </form>
            <?php endif; ?>
        </div>

        <aside class="contato__info">
            <h2>Como funciona</h2>
            <ol class="passos passos--lista">
                <li><strong>Você envia os dados</strong> do carro pelo formulário.</li>
                <li><strong>Ligamos em até 1 hora útil</strong> com uma estimativa.</li>
                <li><strong>Avaliação presencial</strong> de 20 minutos, sem custo.</li>
                <li><strong>Você decide:</strong> vender, ou usar na troca.</li>
            </ol>
            <ul class="lista-check">
                <li>Pagamento por Pix no mesmo dia</li>
                <li>Quitamos financiamentos em aberto</li>
                <li>Cuidamos da transferência</li>
            </ul>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
