<?php

function startServer(string $root): array
{
    $probe = stream_socket_server('tcp://127.0.0.1:0');
    $name = stream_socket_get_name($probe, false);
    fclose($probe);
    $port = (int) substr($name, strrpos($name, ':') + 1);

    $command = [PHP_BINARY, '-S', '127.0.0.1:' . $port, '-t', $root . '/public'];
    $process = proc_open($command, [1 => ['file', sys_get_temp_dir() . '/php-test-server.log', 'a'], 2 => ['file', sys_get_temp_dir() . '/php-test-server.log', 'a']], $pipes);

    for ($i = 0; $i < 50; $i++) {
        $socket = @fsockopen('127.0.0.1', $port);
        if ($socket) {
            fclose($socket);
            return ['process' => $process, 'base' => 'http://127.0.0.1:' . $port, 'cookie' => ''];
        }
        usleep(100000);
    }

    exit("Не удалось запустить тестовый сервер\n");
}

function stopServer(array $server): void
{
    proc_terminate($server['process']);
    proc_close($server['process']);
}

function request(array &$server, string $method, string $path, array $post = []): array
{
    $headers = "Content-Type: application/x-www-form-urlencoded\r\n";
    if ($server['cookie'] !== '') {
        $headers .= 'Cookie: ' . $server['cookie'] . "\r\n";
    }

    $context = stream_context_create(['http' => [
        'method' => $method,
        'header' => $headers,
        'content' => http_build_query($post),
        'follow_location' => 0,
        'ignore_errors' => true,
    ]]);

    $body = file_get_contents($server['base'] . $path, false, $context);
    $responseHeaders = $http_response_header ?? [];

    $status = 0;
    $location = null;
    foreach ($responseHeaders as $line) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $line, $m)) {
            $status = (int) $m[1];
        } elseif (stripos($line, 'Location:') === 0) {
            $location = trim(substr($line, 9));
        } elseif (stripos($line, 'Set-Cookie:') === 0) {
            $server['cookie'] = trim(explode(';', substr($line, 11))[0]);
        }
    }

    return ['status' => $status, 'body' => (string) $body, 'location' => $location];
}

function report(bool $ok, string $text): int
{
    echo ($ok ? 'OK   ' : 'FAIL ') . $text . "\n";

    return $ok ? 0 : 1;
}

function readCsv(string $file): array
{
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
    $header = explode(';', array_shift($lines));

    $rows = [];
    foreach ($lines as $line) {
        $rows[] = array_combine($header, explode(';', $line));
    }

    return $rows;
}
