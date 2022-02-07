<?php

namespace App\Tests\Controller;

use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class testCommentSubmission extends WebTestCase
{
    public function testCommentSubmission()
    {
        $client = static::createClient();
        $client->request('GET', '/conference/berlin-2022');
        $client->submitForm('Submit', [
            'comment_form[author]' => 'Soliman',
            'comment_form[text]' => 'Some feedback from an automated functional test',
            'comment_form[email]' => $email = 'ahmedsliman@gmail.com',
            'comment_form[photo]' => dirname(__DIR__, 2).'/public/images/under-construction.gif',
        ]);

        // simulate comment validation
        $comment = self::$container->get(CommentRepository::class)->findOneByEmail($email);
        $comment->setState('published');
        // From a PHPUnit test, you can get any service from the container via self::$container->get();
        // it also gives access to non-public services.
        self::$container->get(EntityManagerInterface::class)->flush();

        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertSelectorExists('div:contains("There are 2 comments")');
    }
}