<?php
declare(strict_types=1);

/** Funções de apoio para formulários (CSRF, validação e registro em arquivo). */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(): bool
{
    $esperado = (string) ($_SESSION['csrf'] ?? '');
    return $esperado !== '' && hash_equals($esperado, (string) ($_POST['csrf'] ?? ''));
}

function csrf_renovar(): void
{
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

/** Lê os campos esperados do POST, já com trim. */
function ler_post(array $campos): array
{
    $dados = [];
    foreach ($campos as $campo) {
        $dados[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }
    return $dados;
}

function telefone_valido(string $tel): bool
{
    return strlen(preg_replace('/\D/', '', $tel)) >= 10;
}

/** Grava uma linha JSON em dados/<arquivo>.log (falha em silêncio se não houver permissão). */
function registrar(string $arquivo, array $dados): void
{
    $linha = json_encode(array_merge(['registrado_em' => date('c')], $dados), JSON_UNESCAPED_UNICODE) . PHP_EOL;
    @file_put_contents(__DIR__ . '/../dados/' . $arquivo . '.log', $linha, FILE_APPEND | LOCK_EX);
}
