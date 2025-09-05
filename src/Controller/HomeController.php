<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\HomeService;

final class HomeController extends AbstractController
{
    

    private $HomeService;

public function __construct(HomeService $HomeService)
{
    $this->homeService = $HomeService;
}
 
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'maisons' => $this->homeService->getMaisons(),
'appartements' => $this->homeService->getAppartements(),
        ]);
    }
}
