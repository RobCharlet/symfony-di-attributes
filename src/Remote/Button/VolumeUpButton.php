<?php

namespace App\Remote\Button;

use App\Remote\ParentalControls;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;
use Symfony\Component\DependencyInjection\Attribute\AutowireServiceClosure;

#[AsTaggedItem('volume-up', priority: 20)]
final class VolumeUpButton implements ButtonInterface
{
    /**
     * @param \Closure():ParentalControls $parentalControls
     */
    public function __construct(
        // This will inject a closure that returns a ParentalControls instance when invoked
        #[AutowireServiceClosure(ParentalControls::class)]
        private \Closure $parentalControls
    )
    {
    }

    public function press(): void
    {
        if (true) {
            ($this->parentalControls)()->volumeTooHigh();
        }
    }
}
