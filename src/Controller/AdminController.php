<?php
namespace App\Controller;

use App\Entity\Reward;
use App\Entity\RewardHistory;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]
    public function admin(EntityManagerInterface $em): Response
    {
        return $this->render('auth/admin.html.twig',[
            'rewards' => $em->getRepository(Reward::class)->findAll(),
            'users' => $em->getRepository(User::class)->findAll(),
            'redeemedRewards' => $em->getRepository(RewardHistory::class)->findAll(),
        ]);
    }
}
