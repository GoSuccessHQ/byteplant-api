<?php

declare(strict_types=1);

namespace GoSuccess\Byteplant\Exception;

/**
 * An empty API key or address, or invalid {@see \GoSuccess\Byteplant\ClientOptions};
 * thrown before any request. It extends PHP's own exception of the same name.
 */
final class InvalidArgumentException extends \InvalidArgumentException implements ByteplantException {}
