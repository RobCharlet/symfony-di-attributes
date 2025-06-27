<?php

namespace App\Remote\Button;

use App\Remote\Button\ButtonInterface;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem('mute')]
class MuteButton implements \App\Remote\Button\ButtonInterface
{
    public function press(): void
    {
        dump('Mute the TV');
    }
}