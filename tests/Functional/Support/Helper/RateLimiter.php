<?php

declare(strict_types=1);

namespace App\Tests\Functional\Support\Helper;

use Codeception\Module;
use Codeception\TestInterface;

/**
 * Rate limiter counters are stored on disk, so they outlive a test (and a run):
 * start every test from zero.
 */
class RateLimiter extends Module
{
    public function _before(TestInterface $test): void
    {
        $this->getModule('Symfony')->grabService('cache.rate_limiter')->clear();
    }
}
