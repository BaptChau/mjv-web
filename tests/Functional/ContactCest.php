<?php

namespace App\Tests\Functional;

use App\Tests\Functional\Support\FunctionalTester;

class ContactCest
{
    public function contactPageWorks(FunctionalTester $I): void
    {
        $I->amOnPage('/contact');
        $I->seeResponseCodeIs(200);
    }

    public function emptyContactFormShowsErrors(FunctionalTester $I): void
    {
        $I->amOnPage('/contact');
        $I->submitForm('form[name=contact]', []);
        $I->seeResponseCodeIs(422);
        $I->see('Indiquez votre nom.');
        $I->see('Écrivez votre message.');
    }
}
