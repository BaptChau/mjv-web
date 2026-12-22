<?php

namespace App\DataFixtures;

use App\Entity\AdminUser;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Local admin account, documented in README.md.
 *
 * It cannot exist in production: the image is built with `composer install --no-dev`,
 * without the fixtures bundle. Real accounts are created with `app:create-admin`.
 */
class AdminUserFixtures extends Fixture
{
    public const EMAIL = 'admin@mjv.test';
    public const PASSWORD = 'admin-local';

    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = (new AdminUser())->setEmail(self::EMAIL)->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, self::PASSWORD));

        $manager->persist($admin);
        $manager->flush();
    }
}
