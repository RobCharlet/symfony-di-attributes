<?php

namespace App\Remote\Button;

/**
 * Commande concrète implémentant l'action "Baisser le canal"
 * Fait partie du pattern Command où chaque bouton encapsule une action spécifique
 */
final class ChannelDownButton implements ButtonInterface
{
    public function press(): void
    {
        dump('Change the channel down');
    }
}
