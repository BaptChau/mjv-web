<?php

namespace App\Tests\Unit\RateLimiter;

use App\RateLimiter\SubmissionRefusal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SubmissionRefusalTest extends TestCase
{
    #[DataProvider('delays')]
    public function testMessageRoundsTheDelayUpToMinutes(int $seconds, string $expected): void
    {
        $this->assertStringEndsWith("dans $expected.", (new SubmissionRefusal($seconds))->getMessage());
    }

    public static function delays(): array
    {
        return [[1, '1 minute'], [60, '1 minute'], [61, '2 minutes'], [600, '10 minutes']];
    }
}
