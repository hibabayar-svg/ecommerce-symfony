<?php
// src/Controller/HomeController.php
namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $repo): Response
    {
        return $this->render('home/index.html.twig', [
            'bestSellers'   => $repo->findBy(['category' => 'best_seller'],   null, 3),
            'newCollection' => $repo->findBy(['category' => 'new_collection'], null, 3),
        ]);
    }
}