<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Location;
use App\Entity\Materiel;
use App\Enum\StatutLocation;
use App\Services\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly ReferenceService $referenceService
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $chaise = new Materiel();
        $chaise->setLibelle('Chaise');
        $manager->persist($chaise);

        $bache = new Materiel();
        $bache->setLibelle('Bâche');
        $manager->persist($bache);

        $sono = new Materiel();
        $sono->setLibelle('Sono');
        $manager->persist($sono);

        $rows = [
            ['num' => 1, 'nom' => 'Awa Ndiaye', 'telephone' => '771112233', 'materiel' => $chaise, 'quantite' => 150, 'du' => '2027-01-09', 'au' => '2027-01-10', 'statut' => StatutLocation::EN_ATTENTE],
            ['num' => 2, 'nom' => 'Modou Fall', 'telephone' => '762223344', 'materiel' => $bache, 'quantite' => 2, 'du' => '2027-01-15', 'au' => '2027-01-18', 'statut' => StatutLocation::EN_ATTENTE],
            ['num' => 3, 'nom' => 'Fatou Sarr', 'telephone' => '783334455', 'materiel' => $sono, 'quantite' => 1, 'du' => '2027-02-01', 'au' => '2027-02-01', 'statut' => StatutLocation::CONFIRMEE],
            ['num' => 4, 'nom' => 'Cheikh Ba', 'telephone' => '704445566', 'materiel' => $chaise, 'quantite' => 80, 'du' => '2027-01-10', 'au' => '2027-01-14', 'statut' => StatutLocation::CONFIRMEE],
            ['num' => 5, 'nom' => 'Khady Gueye', 'telephone' => '775556677', 'materiel' => $chaise, 'quantite' => 40, 'du' => '2027-03-01', 'au' => '2027-03-04', 'statut' => StatutLocation::RENDUE],
        ];

        foreach ($rows as $row) {
            $client = new Client();
            $client->setNom($row['nom']);
            $client->setTelephone($row['telephone']);
            $manager->persist($client);

            $location = new Location();
            $location->setReference($this->referenceService->generate($row['num']));
            $location->setClient($client);
            $location->setMateriel($row['materiel']);
            $location->setQuantite($row['quantite']);
            $location->setDateDebut(new \DateTime($row['du']));
            $location->setDateFin(new \DateTime($row['au']));
            $location->setStatut($row['statut']->value);
            $manager->persist($location);
        }

        $manager->flush();
    }
}