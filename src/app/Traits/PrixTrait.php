<?php

namespace App\Traits;

trait PrixTrait
{
    protected function formaterPrix(float $montant): string
    {
        return number_format($montant, 2, ',', ' ') . ' €';
    }
}