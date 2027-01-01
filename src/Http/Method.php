<?php

declare(strict_types=1);

namespace GoSuccess\Byteplant\Http;

/**
 * HTTP methods. The client only sends POST, so the API key and the address
 * never travel in a URL; the others exist for custom transports and tests that
 * share the Http layer of the GoSuccess clients.
 */
enum Method: string
{
    case Get = 'GET';
    case Post = 'POST';
    case Put = 'PUT';
    case Patch = 'PATCH';
    case Delete = 'DELETE';

    /**
     * Whether repeating the request has the same effect as sending it once;
     * {@see CurlHttpClient} sends only such requests over a reused connection,
     * because libcurl may repeat them there by itself.
     */
    public function isIdempotent(): bool
    {
        return match ($this) {
            self::Get, self::Put, self::Delete => true,
            self::Post, self::Patch => false,
        };
    }
}
