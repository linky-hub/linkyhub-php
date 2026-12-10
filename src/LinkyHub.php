<?php

declare(strict_types=1);

namespace LinkyHub;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use LinkyHub\Api\Configuration;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Linky Hub API client.
 *
 *     $lh = new \LinkyHub\LinkyHub('ak_...');
 *     $page = $lh->products->productsList(50);
 *
 * Every API group is a property ($lh->products, $lh->orders, $lh->printOnDemand, ...)
 * returning the generated LinkyHub\Api\Api\*Api class for it.
 */
final class LinkyHub
{
    public const VERSION = '0.1.0';
    public const DEFAULT_BASE_URL = 'https://linkyhub.net/api/v3';

    private Client $client;
    private Configuration $config;
    /** @var array<string, object> */
    private array $apis = [];

    /**
     * @param string|null $apiKey personal API key (ak_...) or OAuth access token; defaults to LINKYHUB_API_KEY
     * @param array{base_url?: string, max_retries?: int, handler?: callable, timeout?: float} $options
     */
    public function __construct(?string $apiKey = null, array $options = [])
    {
        $apiKey = $apiKey ?? (getenv('LINKYHUB_API_KEY') ?: null);
        if ($apiKey === null || $apiKey === '') {
            throw new \InvalidArgumentException('Pass an API key or set LINKYHUB_API_KEY');
        }
        $maxRetries = $options['max_retries'] ?? 3;
        $stack = HandlerStack::create($options['handler'] ?? null);
        $stack->push(Middleware::retry(
            static fn (int $retries, RequestInterface $req, ?ResponseInterface $res = null) =>
                $retries < $maxRetries && $res !== null && self::retryable($res->getStatusCode()),
            static fn (int $retries, ?ResponseInterface $res = null) => self::delayMs($retries, $res),
        ), 'linkyhub_retry');

        $this->client = new Client(['handler' => $stack, 'timeout' => $options['timeout'] ?? 60]);
        $this->config = (new Configuration())
            ->setHost(rtrim($options['base_url'] ?? self::DEFAULT_BASE_URL, '/'))
            ->setAccessToken($apiKey)
            ->setUserAgent('linkyhub-php/' . self::VERSION);
    }

    public function __get(string $name): object
    {
        $class = 'LinkyHub\\Api\\Api\\' . ucfirst($name) . 'Api';
        if (!class_exists($class)) {
            throw new \LogicException("Unknown API group: $name");
        }
        return $this->apis[$name] ??= new $class($this->client, $this->config);
    }

    public function getConfig(): Configuration
    {
        return $this->config;
    }

    /** @internal */
    public static function retryable(int $status): bool
    {
        return $status === 429 || ($status >= 500 && $status !== 501 && $status <= 504);
    }

    /** @internal Milliseconds to wait before retry number $retries (1-based). */
    public static function delayMs(int $retries, ?ResponseInterface $res): int
    {
        $after = $res?->getHeaderLine('Retry-After') ?? '';
        if ($after !== '' && ctype_digit($after)) {
            return (int) $after * 1000;
        }
        if ($after !== '' && ($t = strtotime($after)) !== false) {
            return max(0, ($t - time()) * 1000);
        }
        return 500 * (2 ** ($retries - 1));
    }
}
