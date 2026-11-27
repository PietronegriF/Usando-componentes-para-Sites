<?php
require_once __DIR__ . '/includes/config.php';

$pagina = 'politica';
$titulo = 'Privacidade e cookies';
$descricao = 'Como a Vértice Motors trata seus dados, conforme a LGPD.';
require __DIR__ . '/componentes/header.php';
?>

<section class="cabecalho-pagina">
    <div class="container">
        <h1>Privacidade e cookies</h1>
        <p>Resumo claro de como cuidamos dos seus dados (Lei nº 13.709/2018 — LGPD).</p>
    </div>
</section>

<section class="secao">
    <div class="container container--estreito texto-longo">
        <h2>Quais dados coletamos</h2>
        <p>Só os que você mesmo informa nos formulários de contato, test-drive, financiamento e avaliação do seu carro: nome, e-mail, telefone e dados do veículo.</p>

        <h2>Para que usamos</h2>
        <p>Para responder ao seu pedido, preparar propostas e agendar visitas. Não vendemos nem compartilhamos seus dados com terceiros para publicidade.</p>

        <h2>Cookies e armazenamento local</h2>
        <p>O site guarda no seu navegador apenas a lista de carros favoritos, a seleção para comparação e a confirmação deste aviso. Nada disso identifica você, e não usamos cookies de rastreamento ou anúncios. Cada carro favoritado fica só no seu aparelho.</p>

        <h2>Seus direitos</h2>
        <p>Você pode pedir acesso, correção ou exclusão dos seus dados quando quiser, escrevendo para <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>.</p>

        <h2>Projeto escolar</h2>
        <p>A Vértice Motors, seus carros, preços e telefones são fictícios, criados para um trabalho escolar. Nenhuma compra real é feita neste site.</p>
    </div>
</section>

<?php require __DIR__ . '/componentes/footer.php'; ?>
