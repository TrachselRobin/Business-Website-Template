<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WebsiteController extends AbstractController
{
    #[Route('/', name: 'website_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('website/home.html.twig', ['edit_mode' => false]);
    }
}
