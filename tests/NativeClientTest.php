<?php

declare(strict_types=1);

namespace Phprise\Http\Client\Tests;

use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\TestCase;
use Phprise\Http\Client\NativeClient;
use Psr\Http\Message\ResponseInterface;

final class NativeClientTest extends TestCase
{
    public function test_it_should_send_sync_request_successfully(): void
    {
        $client = new NativeClient();
        $request = new Request('GET', 'https://jsonplaceholder.typicode.com/posts/1');

        $response = $client->sendRequest($request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('userId', (string) $response->getBody());
    }

    public function test_it_should_send_async_request_successfully(): void
    {
        $client = new NativeClient();
        $request = new Request('GET', 'https://jsonplaceholder.typicode.com/posts/1');

        $promise = $client->sendAsyncRequest($request);
        $response = $promise->wait();

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('userId', (string) $response->getBody());
    }

    public function test_it_should_handle_post_request_with_body(): void
    {
        $client = new NativeClient();
        $body = json_encode(['title' => 'foo', 'body' => 'bar', 'userId' => 1]);
        $request = new Request(
            'POST',
            'https://jsonplaceholder.typicode.com/posts',
            ['Content-Type' => 'application/json'],
            $body
        );

        $response = $client->sendRequest($request);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertStringContainsString('foo', (string) $response->getBody());
    }

    public function test_it_should_throw_exception_on_invalid_url(): void
    {
        $client = new NativeClient();
        $request = new Request('GET', 'https://invalid-url-that-does-not-exist.localhost');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Curl error');

        $client->sendRequest($request);
    }
}
