<?php

namespace App\Tests\Functional;

use App\Entity\Contact;
use App\Entity\ForumPost;
use App\Entity\User;
use App\Tests\Functional\Support\FunctionalTester;

class RateLimitCest
{
    private const LIMIT = 10;

    public function contactFormIsLimitedPerIp(FunctionalTester $I): void
    {
        for ($i = 1; $i <= self::LIMIT; ++$i) {
            $this->submitContact($I, "Message $i");
            $I->seeResponseCodeIs(200);
            $I->see('Votre demande de contact a bien été transmise');
        }

        $this->submitContact($I, 'Message de trop');
        $this->seeTooManyRequests($I);
        $I->see('Vous avez envoyé trop de messages. Merci de réessayer dans');
        $I->seeInField('contact[content]', 'Message de trop');
        $I->dontSeeInRepository(Contact::class, ['content' => 'Message de trop']);

        // Reading the page stays possible, and another visitor is not affected.
        $I->amOnPage('/contact');
        $I->seeResponseCodeIs(200);
        $I->dontSee('Vous avez envoyé trop de messages');

        $I->setServerParameters(['REMOTE_ADDR' => '203.0.113.7']);
        $this->submitContact($I, 'Autre visiteur');
        $I->seeInRepository(Contact::class, ['content' => 'Autre visiteur']);
    }

    public function viewsAndInvalidFormsDoNotCount(FunctionalTester $I): void
    {
        for ($i = 0; $i <= self::LIMIT; ++$i) {
            $I->amOnPage('/contact');
            $I->seeResponseCodeIs(200);
        }
        for ($i = 0; $i <= self::LIMIT; ++$i) {
            $I->sendAjaxPostRequest('/contact', ['contact' => ['identity' => 'Sans jeton CSRF']]);
        }

        for ($i = 1; $i <= self::LIMIT; ++$i) {
            $this->submitContact($I, "Message $i");
            $I->see('Votre demande de contact a bien été transmise');
        }
    }

    public function forumIsLimitedPerUser(FunctionalTester $I): void
    {
        $I->amLoggedInAs($this->haveUser($I, 'a@example.com'), 'main');
        for ($i = 1; $i <= self::LIMIT; ++$i) {
            $this->submitTopic($I, "Sujet $i");
            $I->seeResponseCodeIs(200);
            $I->seeInRepository(ForumPost::class, ['title' => "Sujet $i"]);
        }

        $this->submitTopic($I, 'Sujet de trop');
        $this->seeTooManyRequests($I);
        $I->see('Vous avez envoyé trop de messages. Merci de réessayer dans');
        $I->seeInField('forum_post_form[title]', 'Sujet de trop');
        $I->dontSeeInRepository(ForumPost::class, ['title' => 'Sujet de trop']);

        // Replies share the same counter.
        $topic = $I->grabEntityFromRepository(ForumPost::class, ['title' => 'Sujet 1']);
        $I->amOnPage('/forum/post/'.$topic->getId());
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[name=forum_post_form]', [
            'forum_post_form[body]' => 'Réponse de trop',
            'forum_post_form[author]' => 'Camille',
        ]);
        $this->seeTooManyRequests($I);
        $I->seeInField('forum_post_form[body]', 'Réponse de trop');

        // Same IP, other member: not affected.
        $I->amLoggedInAs($this->haveUser($I, 'b@example.com'), 'main');
        $this->submitTopic($I, 'Autre membre');
        $I->seeInRepository(ForumPost::class, ['title' => 'Autre membre']);
    }

    private function submitContact(FunctionalTester $I, string $content): void
    {
        $I->amOnPage('/contact');
        $I->submitForm('form[name=contact]', [
            'contact[identity]' => 'Camille Dupont',
            'contact[email]' => 'camille@example.com',
            'contact[content]' => $content,
        ]);
    }

    private function submitTopic(FunctionalTester $I, string $title): void
    {
        $I->amOnPage('/forum');
        $I->submitForm('form[name=forum_post_form]', [
            'forum_post_form[title]' => $title,
            'forum_post_form[body]' => 'Bonjour à tous',
            'forum_post_form[author]' => 'Camille',
        ]);
    }

    private function seeTooManyRequests(FunctionalTester $I): void
    {
        $I->seeResponseCodeIs(429);
        $I->assertResponseHasHeader('Retry-After');
    }

    private function haveUser(FunctionalTester $I, string $email): User
    {
        $I->haveInRepository(User::class, ['email' => $email, 'name' => $email]);

        return $I->grabEntityFromRepository(User::class, ['email' => $email]);
    }
}
