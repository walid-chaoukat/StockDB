<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(ProductRepository $productRepository, CategoryRepository $categoryRepository): Response
    {
        $products = $productRepository->findAll();
        $categories = $categoryRepository->findAll();

        $totalUnits = 0;
        foreach ($products as $product) {
            $totalUnits += $product->getQuantity() ?? 0;
        }

        return $this->render('home/index.html.twig', [
            'productCount' => count($products),
            'categoryCount' => count($categories),
            'totalUnits' => $totalUnits,
        ]);
    }
}
