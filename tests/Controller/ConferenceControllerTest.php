<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ConferenceControllerTest extends WebTestCase
{
    public function testHomePageListsConferences(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Give your feedback');
        $this->assertCount(2, $crawler->filter('h4'));
    }

    public function testConferencePageShowsPublishedComments(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/conference/berlin-2022');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Berlin 2022 Conference');
        $this->assertStringContainsString('There are 1 comments.', $crawler->filter('body')->text());
    }

    public function testUnknownConferenceReturnsNotFound(): void
    {
        $client = static::createClient();
        $client->request('GET', '/conference/does-not-exist');

        $this->assertResponseStatusCodeSame(404);
    }
}
