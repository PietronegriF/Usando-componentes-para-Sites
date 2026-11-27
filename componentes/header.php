<?php
/**
 * HEADER — abre o HTML e mostra o menu.
 * Antes de incluir, a página define:
 *   $pagina    (chave do menu: 'inicio', 'estoque', 'financiamento', 'vender', 'sobre', 'contato')
 *   $titulo    (título da aba; null usa o padrão do site)
 *   $descricao (meta description)
 *   $imagemOg  (opcional: imagem para compartilhamento)
 *   $extraHead (opcional: HTML extra para o <head>, ex.: JSON-LD)
 */
$pagina    = $pagina ?? '';
$tituloAba = isset($titulo) && $titulo ? $titulo . ' · ' . SITE_NOME : SITE_NOME . ' — ' . SITE_SLOGAN;
$descricao = $descricao ?? 'Concessionária com carros novos, seminovos e elétricos. Financiamento facilitado e garantia em todos os veículos.';
$imagemOg  = $imagemOg ?? 'carro-padrao.svg';
$ogUrl     = preg_match('#^https?://#', $imagemOg) ? $imagemOg : url_base() . '/assets/img/' . $imagemOg;
$extraHead = $extraHead ?? '';
$menu = [
    'inicio'        => ['index.php',         'Início'],
    'estoque'       => ['estoque.php',       'Estoque'],
    'financiamento' => ['financiamento.php', 'Financiamento'],
    'vender'        => ['vender.php',        'Venda seu carro'],
    'sobre'         => ['sobre.php',         'Sobre nós'],
    'contato'       => ['contato.php',       'Contato'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloAba) ?></title>
    <meta name="description" content="<?= e($descricao) ?>">
    <meta name="theme-color" content="#14202e">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NOME) ?>">
    <meta property="og:title" content="<?= e($tituloAba) ?>">
    <meta property="og:description" content="<?= e($descricao) ?>">
    <meta property="og:image" content="<?= e($ogUrl) ?>">
    <meta property="og:locale" content="pt_BR">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="assets/fonts/barlow-condensed-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/fonts.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <?= $extraHead ?>
</head>
<body class="pg-<?= e($pagina) ?>">
<a class="pular" href="#conteudo">Pular para o conteúdo</a>

<header class="topo">
    <div class="topo__faixa">
        <span>Ligue agora: <a href="tel:<?= e(SITE_TEL_LINK) ?>"><?= e(SITE_TELEFONE) ?></a></span>
        <span><?= e(SITE_HORARIO) ?></span>
    </div>
    <div class="container topo__barra">
        <a class="logo" href="index.php" aria-label="<?= e(SITE_NOME) ?> — página inicial">
            <svg viewBox="0 0 40 40" width="36" height="36" aria-hidden="true"><path d="M3 8h9l8 17 8-17h9L20 36z" fill="currentColor"/><path d="M20 36 12 8h4l4 12 4-12h4z" fill="#2347e8"/></svg>
            <span>Vértice <b>Motors</b></span>
        </a>
        <button class="menu-botao" type="button" aria-expanded="false" aria-controls="menu" aria-label="Abrir menu">
            <span></span><span></span><span></span>
        </button>
        <nav id="menu" class="menu" aria-label="Principal">
            <?php foreach ($menu as $chave => [$arquivo, $rotulo]): ?>
                <a href="<?= $arquivo ?>"<?= $pagina === $chave ? ' aria-current="page"' : '' ?>><?= $rotulo ?></a>
            <?php endforeach; ?>
            <a class="menu__fav" href="estoque.php?favoritos=1" aria-label="Seus favoritos">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.2 3 4.8 6.4 4.8c2 0 3.6 1.1 4.6 2.6 1-1.5 2.6-2.6 4.6-2.6 3.4 0 5.5 3.4 4 6.900C19.500 16.400 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                <span class="contador" data-fav-count>0</span>
            </a>
        </nav>
    </div>
</header>

<main id="conteudo">
