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
        $rewards = $em->getRepository(Reward::class)->matching(
            Criteria::create()
                ->where(Criteria::expr()->lte('point_amt', $this->getUser()->getLoyaltyPoints()))
        );

        $allowedRewards = [];
        foreach ($rewards as $reward) {
            if ($reward->isMultiple()) {
                $allowedRewards[] = $reward;
            } else {
                $foundInHistory = false;
                foreach ($this->getUser()->getRewardHistories()->toArray() as $rewardHistoryItem) {
                    if ($rewardHistoryItem->getReward()->getId() === $reward->getId()) {
                        $foundInHistory = true;
                    }
                }
                if (!$foundInHistory) {
                    $allowedRewards[] = $reward;
                }
            }
        }

        return $this->render('auth/rewards.html.twig',[
            'rewards' => $allowedRewards,
            'redeemedRewards' => $this->getUser()->getRewardHistories(),
        ]);
    }
}
