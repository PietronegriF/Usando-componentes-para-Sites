<?php
require_once __DIR__ . '/includes/config.php';

$assuntos = [
    'compra'        => 'Quero comprar um carro',
    'testdrive'     => 'Agendar test-drive',
    'financiamento' => 'Financiamento',
    'troca'         => 'Avaliar meu carro na troca',
    'garantia'      => 'Dúvidas sobre garantia',
    'encomenda'     => 'Encomendar um carro',
];

$carroId = (int) ($_GET['carro'] ?? $_POST['carro'] ?? 0);
$carro   = $carroId ? achar_carro($carroId) : null;

$assuntoInicial = (string) ($_GET['assunto'] ?? ($carro ? 'testdrive' : 'compra'));
$dados  = ['nome' => '', 'email' => '', 'telefone' => '', 'assunto' => $assuntoInicial, 'data' => '', 'mensagem' => ''];
$erros  = [];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = ler_post(array_keys($dados));

    if (!csrf_ok())                                          $erros['geral'] = 'Sua sessão expirou. Envie o formulário de novo.';
    if (mb_strlen($dados['nome']) < 3)                       $erros['nome'] = 'Informe seu nome completo.';
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros['email'] = 'Informe um e-mail válido, como nome@email.com.';
    if (!telefone_valido($dados['telefone']))                $erros['telefone'] = 'Informe o telefone com DDD.';
    if (!isset($assuntos[$dados['assunto']]))                $erros['assunto'] = 'Escolha um assunto da lista.';
    if ($dados['data'] !== '' && strtotime($dados['data']) < strtotime('today')) $erros['data'] = 'Escolha uma data a partir de hoje.';
    if (mb_strlen($dados['mensagem']) < 10)                  $erros['mensagem'] = 'Escreva ao menos 10 caracteres.';

    if (!$erros) {
        registrar('mensagens', ['carro' => $carro['nome'] ?? null] + $dados);
        $enviado = true;
        csrf_renovar();
    }
}

$pagina = 'contato';
$titulo = 'Contato';
$descricao = 'Fale com a Vértice Motors: test-drive, financiamento, troca e dúvidas.';
require __DIR__ . '/componentes/header.php';
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Fale com a gente</h1>
        <p>Respondemos em até 1 hora útil, por telefone, e-mail ou WhatsApp.</p>
    </div>
</section>

<section class="secao">
    <div class="container contato__grade">
        <div>
            <?php if ($enviado): ?>
                <div class="aviso aviso--ok" role="status">
                    <h2>Mensagem enviada, <?= e(explode(' ', $dados['nome'])[0]) ?>!</h2>
                    <p>Um consultor vai ligar para <?= e($dados['telefone']) ?> em até 1 hora útil.</p>
                    <a class="botao" href="estoque.php">Ver mais carros</a>
                </div>
            <?php else: ?>
                <?php if ($carro): ?>
                    <aside class="contato__carro">
                        <?php card_carro([
                            'imagem' => $carro['imagem'], 'titulo' => $carro['nome'],
                            'texto' => $carro['ano'] . ' · ' . km($carro['km']), 'link' => url_carro($carro['id']),
                            'preco' => moeda($carro['preco']), 'placa' => placa_de($carro['id']),
                            'favorito' => false, 'comparar' => false, 'rotulo' => 'Ver carro',
                        ]); ?>
                    </aside>
                <?php endif; ?>

                <form class="formulario" method="post" action="contato.php<?= $carro ? '?carro=' . $carro['id'] : '' ?>" novalidate>
                    <?php if (isset($erros['geral'])): ?><p class="erro" role="alert"><?= e($erros['geral']) ?></p><?php endif; ?>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="carro" value="<?= $carro['id'] ?? 0 ?>">

                    <?php campo(['nome' => 'nome', 'rotulo' => 'Nome completo', 'autocomplete' => 'name'], $dados, $erros); ?>
                    <div class="formulario__duas">
                        <?php campo(['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'autocomplete' => 'email'], $dados, $erros); ?>
                        <?php campo(['nome' => 'telefone', 'rotulo' => 'Telefone com DDD', 'tipo' => 'tel', 'autocomplete' => 'tel', 'placeholder' => '(15) 99999-0000'], $dados, $erros); ?>
                    </div>
                    <div class="formulario__duas">
                        <?php campo(['nome' => 'assunto', 'rotulo' => 'Assunto', 'tipo' => 'select', 'opcoes' => $assuntos], $dados, $erros); ?>
                        <?php campo(['nome' => 'data', 'rotulo' => 'Data preferida (opcional)', 'tipo' => 'date', 'extra' => 'min="' . date('Y-m-d') . '"', 'ajuda' => 'Para test-drive ou visita.'], $dados, $erros); ?>
                    </div>
                    <?php campo(['nome' => 'mensagem', 'rotulo' => 'Mensagem', 'tipo' => 'textarea'], $dados, $erros); ?>
                    <p class="ajuda">Ao enviar, você concorda com nossa <a href="politica.php">política de privacidade</a>.</p>
                    <button class="botao" type="submit">Enviar mensagem</button>
                </form>
            <?php endif; ?>
        </div>

        <aside class="contato__info">
            <h2>Venha tomar um café</h2>
            <dl>
                <dt>Endereço</dt><dd><?= e(SITE_ENDERECO) ?></dd>
                <dt>Horário</dt><dd><?= e(SITE_HORARIO) ?></dd>
                <dt>Telefone</dt><dd><a href="tel:<?= e(SITE_TEL_LINK) ?>"><?= e(SITE_TELEFONE) ?></a></dd>
                <dt>E-mail</dt><dd><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></dd>
            </dl>
            <a class="botao botao--fantasma" href="https://wa.me/<?= e(SITE_WHATS) ?>" target="_blank" rel="noopener">Chamar no WhatsApp</a>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
