<?php
/**
 * Baixa todas as fotos do Wikimedia Commons para assets/img/fotos/.
 * Rode UMA vez, com internet, no terminal da pasta do projeto:
 *     php baixar_fotos.php
 * Depois disso o site funciona sem depender do Commons.
 */
if (PHP_SAPI !== 'cli') { exit("Execute pelo terminal: php baixar_fotos.php\n"); }

require __DIR__ . '/includes/config.php';

$arquivos = fotos_extras();
foreach (carros() as $c) {
    foreach ($c['fotos'] as [$arquivo]) { $arquivos[] = $arquivo; }
}
$arquivos = array_unique($arquivos);

@mkdir(__DIR__ . '/assets/img/fotos', 0777, true);
$ok = 0; $falhas = [];

foreach ($arquivos as $i => $arquivo) {
    $destino = __DIR__ . '/' . foto_local($arquivo);
    if (is_file($destino) && filesize($destino) > 5000) { echo "[ja existe] $arquivo\n"; $ok++; continue; }

    $url = 'https://commons.wikimedia.org/wiki/Special:FilePath/'
         . rawurlencode(str_replace(' ', '_', $arquivo)) . '?width=1280';
    $dados = false;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 60,
            CURLOPT_USERAGENT => 'VerticeMotors-ProjetoEscolar/1.0 (trabalho de escola; PHP)',
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $dados = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($http !== 200) { $dados = false; }
    } else {
        $ctx = stream_context_create(['http' => ['header' => "User-Agent: VerticeMotors-ProjetoEscolar/1.0\r\n", 'timeout' => 60, 'follow_location' => 1]]);
        $dados = @file_get_contents($url, false, $ctx);
    }

    if ($dados !== false && strlen($dados) > 5000) {
        file_put_contents($destino, $dados);
        echo "[ok] $arquivo\n"; $ok++;
    } else {
        echo "[FALHOU] $arquivo\n"; $falhas[] = $arquivo;
    }
    sleep(2); // educação com o servidor do Commons
}

echo "\n$ok de " . count($arquivos) . " fotos prontas.\n";
if ($falhas) {
    echo "Falharam (rode de novo ou troque o nome em dados/carros.php):\n - " . implode("\n - ", $falhas) . "\n";
}
