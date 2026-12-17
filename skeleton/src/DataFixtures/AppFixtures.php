<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Location;
use App\Entity\Materiel;
use App\Enum\StatutLocation;
use App\Enum\TypeMateriel;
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
        $chaise->setNom('Chaise');
        $chaise->setType(TypeMateriel::CHAISE);
        $manager->persist($chaise);

        $bache = new Materiel();
        $bache->setNom('Bâche');
        $bache->setType(TypeMateriel::BACHE);
        $manager->persist($bache);

        $sono = new Materiel();
        $sono->setNom('Sono');
        $sono->setType(TypeMateriel::SONO);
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
            $client->setReference($this->referenceService->generate($row['num']));
            $client->setNomComplet($row['nom']);
            $client->setTelephone($row['telephone']);
            $manager->persist($client);

            $location = new Location();
            $location->setClient($client);
            $location->setMateriel($row['materiel']);
            $location->setQuantite($row['quantite']);
            $location->setDateDebut(new \DateTimeImmutable($row['du']));
            $location->setDateFin(new \DateTimeImmutable($row['au']));
            $location->setStatut($row['statut']);
            $manager->persist($location);
        }

        $manager->flush();
    }
}
