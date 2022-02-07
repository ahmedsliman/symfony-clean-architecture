<?php

namespace App\DataFixtures;

use App\Entity\Admin;
use App\Entity\Comment;
use App\Entity\Conference;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Security\Core\Encoder\EncoderFactoryInterface;

class AppFixtures extends Fixture
{
    /**
     * @var EncoderFactoryInterface
     */
    private EncoderFactoryInterface $encoderFactory;

    public function __construct(EncoderFactoryInterface $encoderFactory)
    {
        $this->encoderFactory = $encoderFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $berlin = new Conference();
        $berlin->setCity('Berlin');
        $berlin->setYear('2022');
        $berlin->setIsInternational(true);
        $manager->persist($berlin);

        $madrid = new Conference();
        $madrid->setCity('Berlin');
        $madrid->setYear('2023');
        $madrid->setIsInternational(true);
        $manager->persist($madrid);

        $comment1 = new Comment();
        $comment1->setConference($berlin);
        $comment1->setAuthor('Soliman');
        $comment1->setEmail('ahmedsliman@gmail.com');
        $comment1->setText('comment1 text test');
        $comment1->setState('published');
        $manager->persist($comment1);

        $comment2 = new Comment();
        $comment2->setConference($madrid);
        $comment2->setAuthor('Ahmed');
        $comment2->setEmail('ahmedsliman2@gmail.com');
        $comment2->setText('comment1 text test 22');
        $comment2->setState('published');
        $manager->persist($comment2);

        # When we will load the fixtures, all data will be removed;
        # including the admin user. To avoid that, let's add the admin user in the fixtures
        $admin = new Admin();
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setUsername('ahmedsoliman');
        $admin->setPassword(
            (string)$this->encoderFactory
                ->getEncoder(Admin::class)
                ->encodePassword('admin', null)
        );
        $manager->persist($admin);

        $manager->flush();
    }
}
