<?php

namespace App\RateLimiter;

use Symfony\Component\HttpFoundation\Response;

/**
 * A submission refused because its author sent too many of them.
 */
final readonly class SubmissionRefusal
{
    /**
     * @param int $retryAfter Seconds to wait before the next attempt
     */
    public function __construct(public int $retryAfter)
    {
    }

    public function getMessage(): string
    {
        $minutes = (int) ceil($this->retryAfter / 60);

        return sprintf(
            'Vous avez envoyé trop de messages. Merci de réessayer dans %d minute%s.',
            $minutes,
            $minutes > 1 ? 's' : '',
        );
    }

    /**
     * An empty 429 response, to pass to AbstractController::render().
     */
    public function createResponse(): Response
    {
        return new Response(status: Response::HTTP_TOO_MANY_REQUESTS, headers: ['Retry-After' => $this->retryAfter]);
    }
}
