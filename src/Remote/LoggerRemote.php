<?php

namespace App\Remote;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\Target;

#[AsDecorator(ButtonRemote::class, priority: 5)]
final class LoggerRemote implements RemoteInterface
{
    public function __construct(
        // Enforce autowiring for $buttonLogger service
        // Replace named autowiring LoggerInterface $buttonLogger
        #[Target('buttonLogger')]
        private readonly LoggerInterface $logger,
        private readonly RemoteInterface $inner
    )
    {
    }

    public function press(string $name): void
    {
        $this->logger->info("Pressing button {name}", [
            'name' => $name,
        ] );

        $this->inner->press($name);

        $this->logger->info("Button {name} pressed", [
            'name' => $name,
        ] );
    }

    /**
     * @return string[]
     */
    public function Buttons(): array
    {
        // getProvidedService() return the array of the tagged services
        // We only need the keys for twig
        return $this->inner->Buttons();
    }
}