<?php
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=UTF-8');
$base = url_base();
$paginas = ['index.php', 'estoque.php', 'financiamento.php', 'vender.php', 'comparar.php', 'sobre.php', 'contato.php', 'politica.php'];
foreach (carros() as $c) {
    $paginas[] = url_carro($c['id']);
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($paginas as $p): ?>
    <url><loc><?= e($base . '/' . $p) ?></loc></url>
<?php endforeach; ?>
</urlset>
