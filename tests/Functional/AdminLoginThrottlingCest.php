<?php

namespace App\Tests\Functional;

use App\Entity\AdminUser;
use App\Tests\Functional\Support\FunctionalTester;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AdminLoginThrottlingCest
{
    private const LOGIN_ATTEMPTS = 5;

    public function adminLoginIsThrottled(FunctionalTester $I): void
    {
        $I->haveInRepository(AdminUser::class, [
            'email' => 'admin@example.com',
            'password' => password_hash('le-bon', PASSWORD_BCRYPT, ['cost' => 4]),
            'roles' => ['ROLE_ADMIN'],
        ]);

        for ($i = 0; $i <= self::LOGIN_ATTEMPTS; ++$i) {
            $I->amOnPage($this->loginUrl($I));
        }

        for ($i = 1; $i <= self::LOGIN_ATTEMPTS; ++$i) {
            $this->submitLogin($I, 'mauvais');
            $I->see('Identifiants invalides.');
        }

        // Even the right password is refused until the delay has passed.
        $this->submitLogin($I, 'le-bon');
        $I->seeCurrentUrlEquals('/mjv-admin-connect');
        $I->see('Trop de tentatives de connexion échouées, veuillez réessayer dans');
    }

    /** Absolute, because the admin may be served on a host of its own. */
    private function loginUrl(FunctionalTester $I): string
    {
        return $I->grabService('router')->generate('admin_login', [], UrlGeneratorInterface::ABSOLUTE_URL);
    }

    private function submitLogin(FunctionalTester $I, string $password): void
    {
        $I->amOnPage($this->loginUrl($I));
        $I->submitForm('form', ['_username' => 'admin@example.com', '_password' => $password]);
    }
}
