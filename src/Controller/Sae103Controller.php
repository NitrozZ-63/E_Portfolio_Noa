<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class Sae103Controller extends AbstractController
{
    #[Route('/sae103', name: 'app_sae103')]
    public function index(): Response
    {
        return $this->render('sae103/index.html.twig');
    }
}