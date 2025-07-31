<?php

namespace App\Controller;

use App\Entity\Reward;
use App\Entity\User;
use Doctrine\Common\Collections\Criteria;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class RewardController extends AbstractController
{

    // All rewards for user
    #[Route('/api/rewards/{user}', name: 'api_rewards_user')]
    public function index(string $user, EntityManagerInterface $em): JsonResponse
    {
        $u = $em->getRepository(User::class)->findOneBy(['id' => $user]);

        return new JsonResponse(
            $em->getRepository(Reward::class)->matching(
                Criteria::create()->where(
                    Criteria::expr()->lte('point_amt', $u->getLoyaltyPoints()) )
            )
        );
    }
}
