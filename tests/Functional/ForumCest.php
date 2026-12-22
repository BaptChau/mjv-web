<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Tests\Functional\Support\FunctionalTester;

class ForumCest
{
    public function forumIndexWorks(FunctionalTester $I): void
    {
        $I->amOnPage('/forum');
        $I->seeResponseCodeIs(200);
    }

    public function forumPostNotFoundShowsError(FunctionalTester $I): void
    {
        $I->amOnPage('/forum/post/999999');
        $I->seeResponseCodeIs(200);
    }

    public function memberCanPublishTopicAndReply(FunctionalTester $I): void
    {
        $user = (new User())->setEmail('membre@example.com')->setName('Camille')->setGoogleId('test-google-id');
        $I->haveInRepository($user);
        $I->amLoggedInAs($user);

        $I->amOnPage('/forum');
        $I->seeElement('dialog#post-modal');
        $I->submitForm('form[name=forum_post_form]', [
            'forum_post_form[title]' => 'Covoiturage samedi',
            'forum_post_form[body]' => 'Départ à 13h',
            'forum_post_form[author]' => 'Camille',
        ]);
        $I->seeResponseCodeIs(200);
        $I->click('Covoiturage samedi');
        $I->see('Départ à 13h');

        $I->submitForm('form[name=forum_post_form]', [
            'forum_post_form[body]' => 'Je viens',
            'forum_post_form[author]' => 'Dominique',
        ]);
        $I->see('1 réponse');
        $I->see('Je viens');
    }
}
