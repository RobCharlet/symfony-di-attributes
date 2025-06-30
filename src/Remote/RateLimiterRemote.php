<?php

namespace App\Remote;

use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\RateLimiter\RateLimiterFactory;

#[AsDecorator(ButtonRemote::class, priority: 10)]
final class RateLimiterRemote implements RemoteInterface
{
    public function __construct(
        private readonly RateLimiterFactory $remoteButtonLimiter,
        // We want the decorated ButtonRemote, not the non-decorated ButtonRemote.
        // Symfony will automatically find the decorated ButtonRemote service when
        // calling this interface.
        private readonly RemoteInterface $inner
    )
    {}

    public function press(string $name): void
    {
        $limiter = $this->remoteButtonLimiter->create('remote_button_limiter');

        if (false === $limiter->consume(1)->isAccepted()) {
            throw new TooManyRequestsHttpException();
        }

        $this->inner->press($name);
    }

    /**
     * @return string[]
     */
    public function Buttons(): array
    {
       return $this->inner->Buttons();
    }
}