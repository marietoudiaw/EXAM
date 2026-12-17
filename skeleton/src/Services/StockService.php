<?php

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Entity\Stock;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository
    ) {
    }

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $stocks = $this->stockRepository->findStockAndClient();
        $result = [];

        /** @var Stock $stock */
        foreach ($stocks as $stock) {
            $materiel = $stock->getMateriel();
            $libelle = $materiel?->getLibelle();
            $locations = $materiel ? $materiel->getLocations() : [];

            if (count($locations) > 0) {
                foreach ($locations as $location) {
                    $client = $location->getClient();
                    $result[] = new MaterielListDto(
                        reference: $location->getReference(),
                        client: $client?->getNom(),
                        telephone: $client?->getTelephone(),
                        materiel: $libelle,
                        quantite: $location->getQuantite() ?? $stock->getQuantite(),
                        du: $location->getDateDebut()?->format('d/m/Y'),
                        au: $location->getDateFin()?->format('d/m/Y'),
                        statut: $location->getStatut(),
                    );
                }
            } else {
                $result[] = new MaterielListDto(
                    reference: null,
                    client: null,
                    telephone: null,
                    materiel: $libelle,
                    quantite: $stock->getQuantite(),
                    du: null,
                    au: null,
                    statut: null,
                );
            }
        }

        return $result;
    }
}