<?php

$root = dirname(__DIR__);
$failed = 0;
$count = 0;

foreach (['public', 'src', 'views', 'tests'] as $dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/' . $dir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        $count++;
        $output = [];
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file->getPathname()) . ' 2>&1', $output, $code);

        if ($code !== 0) {
            $failed++;
            echo 'FAIL ' . $file->getPathname() . "\n" . implode("\n", $output) . "\n";
        }
    }
}

echo ($failed === 0 ? 'OK   ' : 'FAIL ') . "проверено файлов: $count, ошибок синтаксиса: $failed\n";
exit($failed > 0 ? 1 : 0);
