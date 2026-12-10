<?php

$root = dirname(__DIR__);
require_once $root . '/tests/support.php';

function phpFiles(string $dir): array
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file->getExtension() === 'php') {
            $files[] = $file->getPathname();
        }
    }

    return $files;
}

function anyFileMatches(array $files, string $pattern): array
{
    $found = [];
    foreach ($files as $file) {
        if (preg_match($pattern, file_get_contents($file))) {
            $found[] = basename($file);
        }
    }

    return $found;
}

$srcFiles = phpFiles($root . '/src');
$viewFiles = phpFiles($root . '/views');
$domainFiles = array_merge(
    phpFiles($root . '/src/Model'),
    phpFiles($root . '/src/Repository'),
    phpFiles($root . '/src/Service'),
    phpFiles($root . '/src/Validator')
);

$checks = [
    'Single entry point' => function () use ($root) {
        $names = array_map('basename', phpFiles($root . '/public'));
        return $names === ['index.php'];
    },
    'Router without HTML' => function () use ($root) {
        $code = file_get_contents($root . '/src/Core/Router.php');
        return !preg_match('/<\w+[^>]*>|\becho\b|\bprint\b/', $code);
    },
    'Controllers choose views' => function () use ($root) {
        $files = phpFiles($root . '/src/Controller');
        return count(anyFileMatches($files, '/->render\(/')) === count($files);
    },
    'Models without HTTP globals' => function () use ($domainFiles) {
        return anyFileMatches($domainFiles, '/\$_(GET|POST|SESSION|SERVER|COOKIE|REQUEST)\b/') === [];
    },
    'Views without data access' => function () use ($viewFiles) {
        return anyFileMatches($viewFiles, '/file_get_contents|json_decode|fopen|Repository|\$_(GET|POST|SESSION)\b/') === [];
    },
    'Namespaces' => function () use ($srcFiles) {
        $classFiles = array_filter($srcFiles, fn($f) => !in_array(basename($f), ['autoload.php', 'helpers.php'], true));
        return count(anyFileMatches($classFiles, '/^namespace App\\\\/m')) === count($classFiles);
    },
    'Autoload' => function () use ($root) {
        return strpos(file_get_contents($root . '/src/autoload.php'), 'spl_autoload_register') !== false
            && strpos(file_get_contents($root . '/public/index.php'), 'autoload.php') !== false;
    },
    '404 handler' => function () use ($root) {
        return strpos(file_get_contents($root . '/src/Controller/ErrorController.php'), 'function notFound') !== false
            && is_file($root . '/views/error/404.php');
    },
];

$failed = 0;

foreach (readCsv($root . '/data/architecture_checklist.csv') as $row) {
    $item = $row['item'];

    if (!isset($checks[$item])) {
        $failed += report(false, "$item: для пункта нет проверки");
        continue;
    }

    $failed += report($checks[$item](), $item . ($row['required'] === 'yes' ? ' (обязательно)' : ''));
}

exit($failed > 0 ? 1 : 0);
