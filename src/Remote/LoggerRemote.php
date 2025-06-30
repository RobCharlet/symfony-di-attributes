<?php

namespace App\Remote;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(ButtonRemote::class)]
class LoggerRemote implements RemoteInterface
{
    public function __construct(
        private LoggerInterface $logger,
        private ButtonRemote $inner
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