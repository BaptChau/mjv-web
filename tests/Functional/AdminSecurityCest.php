<?php

namespace App\Tests\Functional;

use App\Tests\Functional\Support\FunctionalTester;
use Codeception\Attribute\DataProvider;
use Codeception\Example;

class AdminSecurityCest
{
    private const ADMIN = 'http://admin.localhost';

    public function loginPageIsAccessible(FunctionalTester $I): void
    {
        $I->amOnPage(self::ADMIN . '/mjv-admin-connect');
        $I->seeResponseCodeIs(200);
        $I->see('MJV Administration');
    }

    /**
     * Anonymous users must be redirected to the admin login for every admin
     * route, including EasyAdmin CRUD routes (guards against GHSA-g2fm-8hr4-j82h).
     */
    #[DataProvider('adminUrls')]
    public function adminRoutesRedirectAnonymousUsersToLogin(FunctionalTester $I, Example $example): void
    {
        $I->stopFollowingRedirects();
        $I->amOnPage(self::ADMIN . $example['url']);
        $I->seeResponseCodeIsRedirection();

        $I->followRedirect();
        $I->seeCurrentUrlEquals('/mjv-admin-connect');
        $I->seeResponseCodeIs(200);
    }

    /** The admin must not exist on the public domain. */
    #[DataProvider('adminUrls')]
    public function adminRoutesAreNotServedOnThePublicDomain(FunctionalTester $I, Example $example): void
    {
        $I->amOnPage($example['url']);
        $I->seeResponseCodeIs(404);
    }

    public function loginPageIsNotServedOnThePublicDomain(FunctionalTester $I): void
    {
        $I->amOnPage('/mjv-admin-connect');
        $I->seeResponseCodeIs(404);
    }

    /** The public site must not be duplicated on the admin subdomain. */
    #[DataProvider('publicUrls')]
    public function publicPagesRedirectToTheDashboardOnTheAdminDomain(FunctionalTester $I, Example $example): void
    {
        $I->stopFollowingRedirects();
        $I->amOnPage(self::ADMIN . $example['url']);
        $I->seeResponseCodeIsRedirection();

        $I->followRedirect();
        $I->seeCurrentUrlEquals('/admin');
    }

    /** A redirect would make the browser load an HTML page as a stylesheet. */
    public function missingAssetsAreNotRedirectedOnTheAdminDomain(FunctionalTester $I): void
    {
        $I->amOnPage(self::ADMIN . '/bundles/easyadmin/missing.css');
        $I->seeResponseCodeIs(404);
    }

    protected function publicUrls(): array
    {
        return [
            ['url' => '/'],
            ['url' => '/forum'],
        ];
    }

    protected function adminUrls(): array
    {
        return [
            ['url' => '/admin'],
            ['url' => '/admin/contact'],
            ['url' => '/admin/forum-post'],
            ['url' => '/admin/contact/new'],
        ];
    }
}
