<?php

namespace App\Services;

class FormatagePrixService
{
    protected string $devise;
    protected float $tva;
    
    public function __construct(string $devise, float $tva)
    {
        $this->devise = $devise;
        $this->tva = $tva;
    }

    public function formatNet(float $montant): string
    {
        return number_format($montant, 2, ',') . ' ' . $this->devise;
    }
    
    public function formatAvecTVA(float $montant): string
    {
        $prixTtc = $montant * (1 + $this->tva);
        return number_format($prixTtc, 2, ',') . ' ' . $this->devise;
    }
}