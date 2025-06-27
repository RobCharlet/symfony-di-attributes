<?php

namespace App\Remote\Button;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
// Symfony va automatiquement taguer tous les services qui implémentent cette interface
// Par défaut, le nom du tag sera le FQCN (Fully‑Qualified Class Name)
interface ButtonInterface
{
    public function press(): void;
}