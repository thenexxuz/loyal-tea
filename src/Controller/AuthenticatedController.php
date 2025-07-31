<?php
namespace App\Controller;

use App\Entity\Reward;
use App\Entity\RewardHistory;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthenticatedController extends AbstractController
{
    #[Route('/rewards', name: 'user_rewards')]
    public function rewards(EntityManagerInterface $em): Response
    {
        return $this->render('auth/rewards.html.twig',[
            'rewards' => $em->getRepository(Reward::class)->matching(
                Criteria::create()->where(Criteria::expr()->lte('point_amt', $this->getUser()->getLoyaltyPoints()))
            ),
            'redeemedRewards' => $em->getRepository(RewardHistory::class)->findRewardsByUser($this->getUser()->getId()),
        ]);
    }
}
