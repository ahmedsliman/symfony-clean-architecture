<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// Using Symfony\Bundle\FrameworkBundle\Test\WebTestCase instead of PHPUnit\Framework\TestCase
// as a base class for our tests gives us a nice abstraction for functional tests.
class ConferenceControllerTest extends WebTestCase
{
    public function testIndex()
    {
        // The $client variable simulates a browser.
        // Instead of making HTTP calls to the server though,
        // it calls the Symfony application directly

        // After installing panther (web browser test) use the second line
        $client = static::createClient();
        $client = static::createPantherClient(['external_base_uri' => $_SERVER['SYMFONY_PROJECT_DEFAULT_ROUTE_URL']]);

        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Give your feedback');
    }

    public function testConferencePage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertCount(2, $crawler->filter('h4'));

        $client->clickLink('View'); // OR $client->click($crawler->filter('h4 + p a')->link());

        $this->assertPageTitleContains('Berlin');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Berlin 2022');
        $this->assertSelectorExists('div:contains("There are 1 comments")');
    }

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