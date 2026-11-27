<?php
declare(strict_types=1);

/**
 * Configuração geral + funções de apoio da Vértice Motors.
 * Todas as páginas começam com: require_once __DIR__ . '/includes/config.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const SITE_NOME      = 'Vértice Motors';
const SITE_SLOGAN    = 'Seu próximo carro já está na vaga.';
const SITE_TELEFONE  = '(15) 99247-7659';
const SITE_WHATS     = '5515992477659';
const SITE_TEL_LINK  = '+5515992477659';
const SITE_EMAIL     = 'aafgekjrrfch@gmail.com';
const SITE_ENDERECO  = 'Av. dos Motores, 1200 — São Paulo, SP';
const SITE_HORARIO   = 'Seg a sex, 8h às 19h · Sáb, 9h às 15h';

/** Escapa texto para HTML (proteção contra XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Formata um valor em reais, sem centavos. */
function moeda(float|int $valor): string
{
    return 'R$ ' . number_format((float) $valor, 0, ',', '.');
}

/** Formata a quilometragem. */
function km(int $km): string
{
    return $km === 0 ? '0 km' : number_format($km, 0, ',', '.') . ' km';
}

/** Carrega a lista de carros (dados/carros.php) uma única vez. */
function carros(): array
{
    static $lista = null;
    if ($lista === null) {
        $lista = require __DIR__ . '/../dados/carros.php';
        // A foto principal vira o campo 'imagem' (URL do Wikimedia Commons)
        foreach ($lista as &$carro) {
            $carro['imagem'] = commons_url($carro['fotos'][0][0], 800);
        }
        unset($carro);
    }
    return $lista;
}

/** Procura um carro pelo id. */
function achar_carro(int $id): ?array
{
    foreach (carros() as $carro) {
        if ($carro['id'] === $id) {
            return $carro;
        }
    }
    return null;
}

/** Categorias existentes, com a quantidade de carros em cada uma. */
function categorias(): array
{
    $contagem = [];
    foreach (carros() as $carro) {
        $contagem[$carro['categoria']] = ($contagem[$carro['categoria']] ?? 0) + 1;
    }
    ksort($contagem);
    return $contagem;
}

/** Gera uma placa Mercosul de exemplo (ABC1D23) a partir do id do carro. */
function placa_de(int $id): string
{
    $L = 'ABCDEFGHJKLMNPRSTUVWXYZ';
    return $L[($id * 7) % 23] . $L[($id * 11) % 23] . $L[($id * 13) % 23]
        . ($id % 10) . $L[($id * 5) % 23] . sprintf('%02d', ($id * 17) % 100);
}

/** Link para a página de detalhes de um carro. */
function url_carro(int $id): string
{
    return 'carro.php?id=' . $id;
}

/** Nome do arquivo local de uma foto (gerado a partir do nome no Commons). */
function foto_local(string $arquivo): string
{
    return 'assets/img/fotos/' . trim(preg_replace('/[^a-z0-9]+/i', '-', pathinfo($arquivo, PATHINFO_FILENAME)), '-') . '.jpg';
}

/**
 * Foto do Wikimedia Commons. Se ela já foi baixada (php baixar_fotos.php),
 * usa o arquivo local; senão carrega direto do Commons, na largura pedida.
 */
function commons_url(string $arquivo, int $largura): string
{
    $local = foto_local($arquivo);
    if (is_file(__DIR__ . '/../' . $local)) {
        return $local;
    }
    return 'https://commons.wikimedia.org/wiki/Special:FilePath/'
        . rawurlencode(str_replace(' ', '_', $arquivo)) . '?width=' . $largura;
}

/** Fotos usadas fora do estoque (serviços), para o baixador. */
function fotos_extras(): array
{
    return [
        'Handshake (319795901).jpg',
        'Used car dealership in Santiago, Chile.jpg',
        'Mechanic works on car engine performing routine maintenance and inspections on vehicle parts.jpg',
        'Someone handing a key over.jpg',
        'Cars for sale (6046441241).jpg',
    ];
}

/** Página da foto no Commons (autor e licença). */
function commons_pagina(string $arquivo): string
{
    return 'https://commons.wikimedia.org/wiki/File:' . rawurlencode(str_replace(' ', '_', $arquivo));
}

/** Caminho de imagem: aceita URL completa ou arquivo dentro de assets/img/. */
function img_src(string $imagem): string
{
    return preg_match('#^https?://#', $imagem) ? $imagem : 'assets/img/' . $imagem;
}

/** Imagem mostrada se a foto remota não carregar (sem internet). */
const IMG_PADRAO = 'assets/img/carro-padrao.svg';
const IMG_ERRO   = "this.onerror=null;this.src='" . IMG_PADRAO . "'";

/** Fotos da galeria de um carro (grande, miniatura, crédito). */
function galeria(array $carro): array
{
    $fotos = [];
    foreach ($carro['fotos'] as $i => [$arquivo, $autor]) {
        $fotos[] = [
            'arquivo'   => commons_url($arquivo, 1280),
            'miniatura' => commons_url($arquivo, 400),
            'rotulo'    => 'Foto ' . ($i + 1),
            'autor'     => $autor,
            'pagina'    => commons_pagina($arquivo),
        ];
    }
    return $fotos;
}

/** Cálculo de parcela pela tabela Price (taxa mensal em decimal). */
function parcela_price(float $financiado, float $taxa, int $meses): float
{
    return $financiado * $taxa / (1 - (1 + $taxa) ** -$meses);
}

/** URL base do site (para links absolutos em SEO). */
function url_base(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $https . '://' . $host . $dir;
}

require_once __DIR__ . '/forms.php';

// ---- Componentes (cada arquivo define uma função reutilizável) ----
require_once __DIR__ . '/../componentes/card-carro.php';
require_once __DIR__ . '/../componentes/card-servico.php';
require_once __DIR__ . '/../componentes/card-depoimento.php';
require_once __DIR__ . '/../componentes/card-equipe.php';
require_once __DIR__ . '/../componentes/campo.php';
require_once __DIR__ . '/../componentes/faq.php';
require_once __DIR__ . '/../componentes/paginacao.php';
require_once __DIR__ . '/../componentes/hero-slider.php';
