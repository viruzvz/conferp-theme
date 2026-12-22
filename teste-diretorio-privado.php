<?php

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');

$private_dir = dirname(__DIR__) . '/conferp-private/ouvidoria';

echo "=== TESTE DE ARMAZENAMENTO PRIVADO ===\n\n";

echo "Diretorio existe: ";
echo is_dir($private_dir) ? "SIM\n" : "NAO\n";

echo "Permissao de leitura: ";
echo is_readable($private_dir) ? "SIM\n" : "NAO\n";

echo "Permissao de escrita: ";
echo is_writable($private_dir) ? "SIM\n" : "NAO\n";

$test_file = $private_dir . '/teste-' . bin2hex(random_bytes(8)) . '.txt';

$content = 'Teste de armazenamento privado CONFERP.';

$result = @file_put_contents($test_file, $content);

echo "Criacao de arquivo: ";

if ($result !== false) {

    echo "SUCESSO\n";

    echo "Leitura de arquivo: ";
    echo @file_get_contents($test_file) === $content
        ? "SUCESSO\n"
        : "FALHA\n";

    echo "Exclusao de arquivo: ";
    echo @unlink($test_file)
        ? "SUCESSO\n"
        : "FALHA\n";

} else {
    echo "FALHA\n";
}

echo "\n=== FIM DO TESTE ===";