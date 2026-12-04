<?php

namespace App\Tests\Security;

use App\Entity\Admin;
use App\Repository\AdminRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminAccessTest extends WebTestCase
{
    public function testAnonymousUserIsRedirectedToLoginFromDashboard(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin');

        $this->assertResponseRedirects('/login');
    }

    public function testAnonymousUserCannotReviewComments(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/comment/review/1');

        $this->assertResponseRedirects('/login');
    }

    public function testAdminCanOpenDashboard(): void
    {
        $client = static::createClient();
        $admin = static::getContainer()
            ->get(AdminRepository::class)
            ->findOneBy(['username' => 'ahmedsoliman']);

        $this->assertInstanceOf(Admin::class, $admin);

        $client->loginUser($admin);
        $client->request('GET', '/admin');

        $this->assertResponseRedirects();
    }
}
