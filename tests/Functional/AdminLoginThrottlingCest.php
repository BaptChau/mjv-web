<?php

namespace App\Tests\Functional;

use App\Entity\AdminUser;
use App\Tests\Functional\Support\FunctionalTester;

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
            $I->amOnPage('/mjv-admin-connect');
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

    private function submitLogin(FunctionalTester $I, string $password): void
    {
        $I->amOnPage('/mjv-admin-connect');
        $I->submitForm('form', ['_username' => 'admin@example.com', '_password' => $password]);
    }
}
