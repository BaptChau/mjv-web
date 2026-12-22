<?php

namespace App\RateLimiter;

use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Counts form submissions against one of the limiters of config/packages/rate_limiter.yaml.
 *
 * Call it once the form is known to be valid, right before writing. It returns null
 * when the write may go ahead, so that the controller can otherwise render its form
 * again with the visitor's input.
 */
final class SubmissionLimiter
{
    public function consume(RateLimiterFactoryInterface $limiter, Request $request, ?UserInterface $user = null): ?SubmissionRefusal
    {
        $key = null !== $user
            ? 'user-'.$user->getUserIdentifier()
            : 'ip-'.$this->normalizeIp($request->getClientIp());

        $rateLimit = $limiter->create($key)->consume();

        if ($rateLimit->isAccepted()) {
            return null;
        }

        return new SubmissionRefusal(max(1, $rateLimit->getRetryAfter()->getTimestamp() - time()));
    }

    /**
     * An IPv6 customer usually owns a whole /64, so the last 8 bytes are ignored. IPv4 is kept whole.
     */
    private function normalizeIp(?string $ip): string
    {
        return null === $ip ? 'unknown' : IpUtils::anonymize($ip, 0, 8);
    }
}
