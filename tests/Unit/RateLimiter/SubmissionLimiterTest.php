<?php

namespace App\Tests\Unit\RateLimiter;

use App\Entity\User;
use App\RateLimiter\SubmissionLimiter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;

class SubmissionLimiterTest extends TestCase
{
    private SubmissionLimiter $submissionLimiter;
    private RateLimiterFactory $limiter;

    protected function setUp(): void
    {
        $this->submissionLimiter = new SubmissionLimiter();
        $this->limiter = new RateLimiterFactory(
            ['id' => 'test', 'policy' => 'sliding_window', 'limit' => 1, 'interval' => '10 minutes'],
            new InMemoryStorage(),
        );
    }

    public function testRefusesOnceTheLimitIsReached(): void
    {
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('203.0.113.1')));

        $refusal = $this->submissionLimiter->consume($this->limiter, $this->requestFrom('203.0.113.1'));

        $this->assertNotNull($refusal);
        $response = $refusal->createResponse();
        $this->assertSame(429, $response->getStatusCode());
        $this->assertSame((string) $refusal->retryAfter, $response->headers->get('Retry-After'));
        $this->assertGreaterThan(0, $refusal->retryAfter);
    }

    public function testCountsEachIpv4AddressSeparately(): void
    {
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('203.0.113.1')));
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('203.0.113.2')));
    }

    public function testCountsAnIpv6NetworkAsOneClient(): void
    {
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('2001:db8:1:1::1')));
        $this->assertNotNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('2001:db8:1:1:ffff::2')));
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('2001:db8:1:2::1')));
    }

    public function testCountsUsersRatherThanIpsWhenLoggedIn(): void
    {
        $request = $this->requestFrom('203.0.113.1');
        $alice = (new User())->setEmail('alice@example.com');
        $bob = (new User())->setEmail('bob@example.com');

        $this->assertNull($this->submissionLimiter->consume($this->limiter, $request, $alice));
        $this->assertNull($this->submissionLimiter->consume($this->limiter, $request, $bob));
        $this->assertNotNull($this->submissionLimiter->consume($this->limiter, $this->requestFrom('203.0.113.2'), $alice));
    }

    private function requestFrom(string $ip): Request
    {
        return Request::create('/', 'POST', server: ['REMOTE_ADDR' => $ip]);
    }
}
