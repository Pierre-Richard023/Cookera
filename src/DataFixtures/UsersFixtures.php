<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UsersFixtures extends Fixture
{


    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {

        $user = new User();
        $user
            ->setUsername('CookMaster')
            ->setEmail('user@example.com')
            ->setPassword($this->hasher->hashPassword($user, 'password'))
            ->setRoles(['ROLE_USER'])
            ->setCreatedAt(new \DateTimeImmutable())
        ;
        $manager->persist($user);
        $this->addReference('user_1', $user);
        $manager->flush();
    }
}
