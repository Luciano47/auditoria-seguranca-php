<?php
// audit.php - Varredura simples de padrões de risco em código PHP (uso educacional)
//
// Uso:
//   php audit.php [diretorio]
// Se nenhum diretório for passado, usa ./src ao lado deste arquivo;
// se ./src não existir, usa o próprio diretório do arquivo.

$diretorio = $argv[1] ?? (__DIR__ . '/src');
if (!is_dir($diretorio)) {
    if (isset($argv[1])) {
        fwrite(STDERR, "Erro: diretório não encontrado: {$diretorio}\n");
        exit(2);
    }
    $diretorio = __DIR__;
}

$padroesPerigosos = [
    '/\$_GET\s*\[/'              => 'Uso de $_GET detectado. Valide e escape antes de usar.',
    '/\$_POST\s*\[/'             => 'Uso de $_POST detectado. Valide e escape antes de usar.',
    '/\$_REQUEST\s*\[/'          => 'Uso de $_REQUEST detectado. Valide e escape antes de usar.',
    '/\$_COOKIE\s*\[/'           => 'Uso de $_COOKIE detectado. Valide e escape antes de usar.',
    '/\beval\s*\(/'              => 'eval() é extremamente perigoso. Remova ou substitua por código seguro.',
    '/\bsystem\s*\(/'            => 'system() pode levar a execução de comandos. Evite com entrada do usuário.',
    '/\bexec\s*\(/'              => 'exec() pode levar a execução de comandos. Evite com entrada do usuário.',
    '/\bshell_exec\s*\(/'        => 'shell_exec() pode levar a execução de comandos. Evite com entrada do usuário.',
    '/\bpassthru\s*\(/'          => 'passthru() pode levar a execução de comandos. Evite com entrada do usuário.',
    '/\b(?:include|require)(?:_once)?\s*\(?\s*\$_/' => 'Inclusão de arquivo baseada em entrada do usuário (LFI/RFI). Use allowlist.',
    '/\bunserialize\s*\(\s*\$_/' => 'unserialize() com entrada do usuário é perigoso (injeção de objetos).',
];

$totalArquivos = 0;
$totalAlertas  = 0;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($diretorio, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $arquivo) {
    if (!$arquivo->isFile()) {
        continue;
    }
    if (strtolower($arquivo->getExtension()) !== 'php') {
        continue;
    }
    // Não auditar o próprio script
    if ($arquivo->getPathname() === __FILE__) {
        continue;
    }

    $conteudo = file_get_contents($arquivo->getPathname());
    if ($conteudo === false) {
        fwrite(STDERR, "Aviso: não foi possível ler {$arquivo->getPathname()}\n");
        continue;
    }
    $totalArquivos++;

    $linhas = explode("\n", $conteudo);
    foreach ($padroesPerigosos as $regex => $mensagem) {
        foreach ($linhas as $indice => $linha) {
            if (preg_match($regex, $linha)) {
                $numeroLinha = $indice + 1;
                echo "[ALERTA] {$arquivo->getPathname()}:{$numeroLinha}: $mensagem\n";
                $totalAlertas++;
            }
        }
    }
}

echo str_repeat('-', 60) . "\n";
echo "Arquivos PHP analisados: {$totalArquivos}\n";
echo "Alertas encontrados: {$totalAlertas}\n";

// Código de saída: 1 se houve alertas (útil para CI), 0 se limpo
exit($totalAlertas > 0 ? 1 : 0);
