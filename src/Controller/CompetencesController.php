<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CompetencesController extends AbstractController
{
    #[Route('/competences', name: 'app_competences')]
    public function index(): Response
    {
        return $this->render('competences/index.html.twig');
    }

    #[Route('/competences/rt1', name: 'app_rt1')]
    public function rt1(): Response
    {
        return $this->render('competences/rt1.html.twig');
    }

    #[Route('/competences/rt2', name: 'app_rt2')]
    public function rt2(): Response
    {
        return $this->render('competences/rt2.html.twig');
    }

    #[Route('/competences/rt3', name: 'app_rt3')]
    public function rt3(): Response
    {
        return $this->render('competences/rt3.html.twig');
    }
}