<?php

namespace App\Dto;

class MaterielListDto
{
    public function __construct(
        public readonly ?string $reference,
        public readonly ?string $client,
        public readonly ?string $telephone,
        public readonly ?string $materiel,
        public readonly ?int $quantite,
        public readonly ?string $du,
        public readonly ?string $au,
        public readonly ?string $statut,
    ) {
    }
}