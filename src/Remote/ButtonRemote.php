<?php

namespace App\Remote;

use App\Remote\Button\ButtonInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Contracts\Service\ServiceCollectionInterface;

/**
 * Invoker du pattern Command
 * Sert de télécommande qui délègue les actions aux boutons appropriés
 * Utilise le Service Locator pattern via AutowireLocator
 */
#[AsAlias] // Tells Symfony "when you need to autowire a RemoteInterface
// use ButtonRemote or his decorated class
final readonly class ButtonRemote implements RemoteInterface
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
        #[AutowireLocator(ButtonInterface::class, indexAttribute: 'key')]
        // Symfony injecte un ServiceLocator contenant tous les services tagués via l’interface
        // Symfony fournit ServiceCollectionInterface, qui implémente à la fois
            // ServiceProviderInterface (locator), IteratorAggregate (iterable), et Countable
        private ServiceCollectionInterface $buttons,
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
        $this->buttons->get($name)->press();
    }

    /**
     * @return array
     */
    public function Buttons(): array
    {
        // getProvidedService() return the array of the tagged services
        // We only need the keys for twig
        return array_keys($this->buttons->getProvidedServices());
    }
}