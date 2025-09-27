<?php

namespace App\Controller;

use App\Entity\ExpertLegal;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ExpertLegalRepository;   
use App\Service\MapService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MapServiceController extends AbstractController
{
    #[Route('/map', name: 'app_map_service')]
    public function index(EntityManagerInterface $entityManager): Response
    {

        // $mapService = new MapService();
        // $response = new Response("<html><body><div style='widht:50%;height:50%'>map" . json_encode($mapService->createMap()) . "</div></body></html>");
        // return $response;

        // var_dump((new MapService())->createMap());
        // var_dump((new MapService())->createMap()->toArray());

        $d = new ExpertLegal(
            "Delphine", 
            "Heitzmann", 
            "delf....", 
            "000000000", 
            true, 
            [43.29172916895298, 5.380933102583034], 
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia quibusdam ipsum magni, vitae natus tempore! Debitis mollitia quis vitae culpa voluptatum quos porro reprehenderit, quasi aliquam vel atque nobis eligendi!", 
            "M", 
            "Cour d'appel de Marseille",
            1
        );
        $s = new ExpertLegal(
            "Sophie",
            "Grindatto",
            "....mail@.com",
            "000000000",
            true,
            [44.12724430297437, 4.083229574654854],
            "fdfd",
            "M",
            "Cour d'appel de Nîmes",
        2);
        $e = new ExpertLegal(
            "Emilie",
            "Coignon",
            "....mail@.com",
            "000000000",
            false,
            [48.90569143611323, 2.4839630741841923],
            "fdfd",
            "M",
            "Cour d'appel de Paris",
        3);
        $p = new ExpertLegal(
            "Pauline",
            "Duchemin",
            "....mail@.com",
            "000000000",
            true,
            [48.8324257888786, 2.323308585709843],
            "fdfd",
            "M",
            "Cour d'appel de Paris",
        1);
        $m = new ExpertLegal("Morgane",
            "Lanfranchi",
            "....mail@.com",
            "000000000",
            true,
            [48.8396990922951, 2.2792082837343175],
            "fdfd",
            "M",
            "Cour d'appel de Paris",
        2);
        $j = new ExpertLegal("Juliette",
            "Boyer",
            "....mail@.com",
            "000000000",
            true,
            [43.589053632804074, 1.455802861373587],
            "fdfd",
            "M",
            "Cour d'appel de Toulouse",
        3);
        $experts = [$d, $s, $e, $p, $m, $j];

        $repository = $entityManager->getRepository(ExpertLegal::class);
        $experts = $repository->findAll();

        $mapService = new MapService();
        $map = $mapService->createMap();
        $mapService->addMarkers($map, $experts);

        return $this->render('map_service/maps_service.html.twig', [ //index.html.twi
            'map' => $map,
        ]);
    }
}
