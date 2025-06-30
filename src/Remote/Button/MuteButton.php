<?php

namespace App\Remote\Button;

use App\Remote\Button\ButtonInterface;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;
use Symfony\Component\DependencyInjection\Attribute\Exclude;

#[AsTaggedItem('mute')]
#[Exclude]
class MuteButton implements \App\Remote\Button\ButtonInterface
{
    public function press(): void
    {
        dump('Mute the TV');
    }
}