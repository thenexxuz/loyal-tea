<?php

namespace App\Controller;

use App\Entity\Reward;
use App\Entity\RewardHistory;
use App\Entity\User;
use Doctrine\Common\Collections\Criteria;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class RewardController extends AbstractController
{

    // All rewards for user
    #[Route('/api/rewards/{user}', name: 'api_rewards_user')]
    public function index(User $user, EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $data = [];
        foreach ($em->getRepository(Reward::class)->matching(Criteria::create()->where(Criteria::expr()->lte('point_amt', $user->getLoyaltyPoints())))->toArray() as $reward) {
            $data[] = [
                'id' => $reward->getId(),
                'name' => $reward->getName(),
                'description' => $reward->getDescription(),
                'point_amt' => $reward->getPointAmt(),
                'multiple' => $reward->isMultiple(),
                'enabled' => $reward->isEnabled(),
            ];
        }

        return new JsonResponse($serializer->serialize($data, 'json'), Response::HTTP_OK, [], true);
    }
}
