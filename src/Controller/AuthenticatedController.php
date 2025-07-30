<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthenticatedController extends AbstractController
{
    #[Route('/rewards', name: 'user_rewards')]
    public function login(): Response
    {
        return $this->render('auth/rewards.html.twig');
    }
}
