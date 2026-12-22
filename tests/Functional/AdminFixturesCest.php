<?php

namespace App\Tests\Functional;

use App\DataFixtures\AdminUserFixtures;
use App\Tests\Functional\Support\FunctionalTester;

class AdminFixturesCest
{
    /** The account given in README.md must work. */
    public function localAdminCanLogIn(FunctionalTester $I): void
    {
        $I->loadFixtures(new AdminUserFixtures($I->grabService('security.password_hasher')));

        $I->amOnPage('http://admin.localhost/mjv-admin-connect');
        $I->submitForm('form', [
            '_username' => AdminUserFixtures::EMAIL,
            '_password' => AdminUserFixtures::PASSWORD,
        ]);

        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlMatches('~^/admin/~');
    }
}
