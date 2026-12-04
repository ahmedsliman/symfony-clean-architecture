<?php

namespace App\Tests\Message;

use App\Message\CommentMessage;
use PHPUnit\Framework\TestCase;

class CommentMessageTest extends TestCase
{
    public function testMessageCarriesIdReviewUrlAndContext(): void
    {
        $message = new CommentMessage(
            42,
            'https://example.com/admin/comment/review/42',
            ['user_ip' => '127.0.0.1']
        );

        $this->assertSame(42, $message->getId());
        $this->assertSame('https://example.com/admin/comment/review/42', $message->getReviewUrl());
        $this->assertSame(['user_ip' => '127.0.0.1'], $message->getContext());
    }
}
