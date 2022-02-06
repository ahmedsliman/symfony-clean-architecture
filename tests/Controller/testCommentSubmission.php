<?php

namespace App\Tests\Controller;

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
            'comment_form[email]' => 'ahmedsliman@gmail.com',
            'comment_form[photo]' => dirname(__DIR__, 2).'/public/images/under-construction.gif',
        ]);

        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertSelectorExists('div:contains("There are 2 comments")');
    }
}