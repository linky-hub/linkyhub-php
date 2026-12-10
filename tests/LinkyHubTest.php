<?php

declare(strict_types=1);

namespace LinkyHub\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use LinkyHub\Api\ApiException;
use LinkyHub\LinkyHub;
use PHPUnit\Framework\TestCase;

final class LinkyHubTest extends TestCase
{
    private const PAGE = '{"data":[],"nextCursor":null}';

    private function client(array $responses, array &$requests, array $options = []): LinkyHub
    {
        $mock = new MockHandler($responses);
        $handler = static function ($req, $opts) use ($mock, &$requests) {
            $requests[] = $req;
            return $mock($req, $opts);
        };
        return new LinkyHub('ak_test', $options + ['handler' => $handler]);
    }

    public function testListsProducts(): void
    {
        $reqs = [];
        $lh = $this->client([new Response(200, ['Content-Type' => 'application/json'], self::PAGE)], $reqs, ['base_url' => 'https://example.test/api/v3/']);
        $page = $lh->products->productsList(5);
        $this->assertSame([], $page->getData());
        $this->assertSame('https://example.test/api/v3/products?limit=5', (string) $reqs[0]->getUri());
        $this->assertSame('Bearer ak_test', $reqs[0]->getHeaderLine('Authorization'));
        $this->assertSame('linkyhub-php/' . LinkyHub::VERSION, $reqs[0]->getHeaderLine('User-Agent'));
    }

    public function testRetries429And5xx(): void
    {
        $reqs = [];
        $lh = $this->client([
            new Response(429, ['Retry-After' => '0']),
            new Response(503, ['Retry-After' => '0']),
            new Response(200, ['Content-Type' => 'application/json'], self::PAGE),
        ], $reqs);
        $lh->products->productsList();
        $this->assertCount(3, $reqs);
    }

    public function testGivesUpAfterMaxRetries(): void
    {
        $reqs = [];
        $lh = $this->client([new Response(500, ['Retry-After' => '0'], '{"error":"server_error"}'), new Response(500, ['Retry-After' => '0'], '{"error":"server_error"}')], $reqs, ['max_retries' => 1]);
        try {
            $lh->products->productsList();
            $this->fail('expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame(500, $e->getCode());
            $this->assertCount(2, $reqs);
        }
    }

    public function testDelay(): void
    {
        $this->assertSame(2000, LinkyHub::delayMs(1, new Response(429, ['Retry-After' => '2'])));
        $this->assertSame(1000, LinkyHub::delayMs(2, new Response(503)));
        $this->assertFalse(LinkyHub::retryable(501));
    }

    public function testUnknownGroup(): void
    {
        $this->expectException(\LogicException::class);
        (new LinkyHub('ak'))->nope;
    }
}
