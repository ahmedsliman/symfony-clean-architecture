<?php

namespace App\Tests;

use App\Entity\Comment;
use App\SpamChecker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class SpamCheckerTest extends TestCase
{
    public function testSpamScoreWithInvalidRequest(): void
    {
        $comment = new Comment();
        $comment->setCreatedAtValue();

        $client = new MockHttpClient([
            new MockResponse(
                'invalid',
                ['response_headers' => ['x-akismet-debug-help: Invalid key']]
            ),
        ]);
        $checker = new SpamChecker($client, 'abcde');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to check for spam: invalid (Invalid key).');
        $checker->getSpamScore($comment, []);
    }

    /**
     * @dataProvider commentProvider
     */
    public function testSpamScore(int $expected, MockResponse $response): void
    {
        $comment = new Comment();
        $comment->setCreatedAtValue();

        $checker = new SpamChecker(new MockHttpClient([$response]), 'abcde');

        $this->assertSame($expected, $checker->getSpamScore($comment, []));
    }

    /**
     * @return iterable<string, array{int, MockResponse}>
     */
    public function commentProvider(): iterable
    {
        yield 'blatant spam' => [2, new MockResponse('', ['response_headers' => ['x-akismet-pro-tip: discard']])];
        yield 'spam' => [1, new MockResponse('true')];
        yield 'ham' => [0, new MockResponse('false')];
    }
}
