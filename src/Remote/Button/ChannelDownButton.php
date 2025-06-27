<?php

namespace App\Remote\Button;

use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

/**
 * Commande concrète implémentant l'action "Baisser le canal"
 * Fait partie du pattern Command où chaque bouton encapsule une action spécifique
 */
#[AsTaggedItem('channel-down', priority: 30)]
// On règle l'id pour qu'il corresponde au nom du bouton.
// Car par défaut FQCN (App\Remote\Button\ChannelDownButton)
final class ChannelDownButton implements ButtonInterface
{
    public function press(): void
    {
        dump('Change the channel down');
    }
}
