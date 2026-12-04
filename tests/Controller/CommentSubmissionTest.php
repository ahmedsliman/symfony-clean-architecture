<?php

namespace App\Tests\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class CommentSubmissionTest extends WebTestCase
{
    public function testValidCommentIsStoredInSubmittedState(): void
    {
        $client = static::createClient();
        $client->request('GET', '/conference/berlin-2022');

        $client->submitForm('Submit', [
            'comment_form[author]' => 'Test Author',
            'comment_form[text]' => 'A thoughtful comment from the functional test.',
            'comment_form[email]' => 'author@example.com',
        ]);

        $this->assertResponseRedirects('/conference/berlin-2022');

        $comment = static::getContainer()
            ->get(CommentRepository::class)
            ->findOneBy(['email' => 'author@example.com']);

        $this->assertInstanceOf(Comment::class, $comment);
        $this->assertSame('submitted', $comment->getState());
        $this->assertSame('Test Author', $comment->getAuthor());
    }

    public function testInvalidCommentIsRejectedAndNotStored(): void
    {
        $client = static::createClient();
        $client->request('GET', '/conference/berlin-2022');

        $client->submitForm('Submit', [
            'comment_form[author]' => '',
            'comment_form[text]' => '',
            'comment_form[email]' => 'not-an-email',
        ]);

        $this->assertResponseIsSuccessful();

        $comment = static::getContainer()
            ->get(CommentRepository::class)
            ->findOneBy(['email' => 'not-an-email']);

        $this->assertNull($comment);
    }
}
