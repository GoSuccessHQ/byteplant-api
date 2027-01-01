<?php

declare(strict_types=1);

/**
 * Keep-alive server for the transport tests: `php keep-alive-server.php <port>`.
 *
 * It answers the first request of every connection. Any further request on the
 * same connection is read completely, then the connection is closed without an
 * answer, as a server does that gives up an idle connection at the wrong moment.
 * `details` of an answer says how many requests have arrived so far.
 */

$arguments = is_array($_SERVER['argv'] ?? null) ? $_SERVER['argv'] : [];
$port = is_string($arguments[1] ?? null) ? $arguments[1] : '0';
$listener = stream_socket_server("tcp://127.0.0.1:{$port}");

if ($listener === false) {
    exit(1);
}

/** @var array<int, resource> $connections */
$connections = [];
/** @var array<int, string> $buffers */
$buffers = [];
/** @var array<int, true> $answered */
$answered = [];
$requests = 0;

while (true) {
    $readable = [$listener, ...array_values($connections)];
    $write = null;
    $except = null;

    if (stream_select($readable, $write, $except, null) === false) {
        exit(1);
    }

    foreach ($readable as $stream) {
        if ($stream === $listener) {
            $connection = stream_socket_accept($listener);

            if ($connection !== false) {
                $connections[(int) $connection] = $connection;
                $buffers[(int) $connection] = '';
            }

            continue;
        }

        $id = (int) $stream;
        $chunk = (string) fread($stream, 65536);
        $buffers[$id] .= $chunk;
        $parts = explode("\r\n\r\n", $buffers[$id], 2);
        $head = $parts[0];
        $body = $parts[1] ?? null;
        $length = preg_match('/^content-length:\s*(\d+)/mi', $head, $matches) === 1 ? (int) $matches[1] : 0;
        $complete = $body !== null && strlen($body) >= $length;

        if ($complete) {
            ++$requests;
        }

        if ($chunk === '' || ($complete && isset($answered[$id]))) {
            fclose($stream);
            unset($connections[$id], $buffers[$id], $answered[$id]);

            continue;
        }

        if ($complete) {
            $answer = json_encode(['status' => 200, 'info' => 'OK - Valid Address', 'details' => "request {$requests}"], JSON_THROW_ON_ERROR);
            fwrite($stream, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nContent-Length: " . strlen($answer) . "\r\n\r\n{$answer}");
            $buffers[$id] = '';
            $answered[$id] = true;
        }
    }
}
