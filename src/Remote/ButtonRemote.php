<?php

namespace App\Remote;

use App\Remote\Button\ChannelDownButton;
use App\Remote\Button\ChannelUpButton;
use App\Remote\Button\PowerButton;
use App\Remote\Button\VolumeDownButton;
use App\Remote\Button\VolumeUpButton;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;

/**
 * Invoker du pattern Command
 * Sert de télécommande qui délègue les actions aux boutons appropriés
 * Utilise le Service Locator pattern via AutowireLocator
 */
final readonly class ButtonRemote
{
    public function __construct(
        /**
         * Service Locator configuré via l'attribut AutowireLocator
         * Mappe les noms de boutons aux classes correspondantes
         *
         * Avantages :
         * - Configuration déclarative
         * - Lazy loading des services
         * - Type safety via le container
         */
        #[AutowireLocator([
            'power' => PowerButton::class,
            'channel-up' => ChannelUpButton::class,
            'channel-down' => ChannelDownButton::class,
            'volume-up' => VolumeUpButton::class,
            'volume-down' => VolumeDownButton::class,
        ])]
        private readonly ContainerInterface $container,
    )
    {
    }

    /**
     * Point d'entrée principal pour exécuter une commande
     *
     * @param string $name Nom du bouton à presser (clé du service locator)
     *
     * @throws NotFoundExceptionInterface|ContainerExceptionInterface
     */

    public function press(string $name): void
    {
        $this->container->get($name)->press();
    }
}