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


#[Route('/api/reward')]
class RewardApiController extends AbstractController
{

    // All rewards for user
    #[Route('/{user}', name: 'api_rewards_user')]
    public function index(User $user, EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $data = [];
        $rewardHistory = $user->getRewardHistories();

        // iterate over all eligible rewards
        foreach ($em->getRepository(Reward::class)->matching(Criteria::create()->where(Criteria::expr()->lte('point_amt', $user->getLoyaltyPoints())))->toArray() as $reward) {
            $addReward = $reward->isEnabled();
            $inHistory = false;
            foreach ($rewardHistory as $rewardHistoryItem) {
                $rewardItem = $rewardHistoryItem->getReward();
                $inHistory = true;
                if ($rewardItem->getId() === $reward->getId()) {
                    // allow the reward if the reward is eligible to be redeemed multiple times
                    $addReward = $addReward && $rewardItem->isMultiple();
                }
            }

            if ($addReward || ($reward->isEnabled() && !$inHistory)) {
                $data[] = [
                    'id' => $reward->getId(),
                    'name' => $reward->getName(),
                    'description' => $reward->getDescription(),
                    'point_amt' => $reward->getPointAmt(),
                    'multiple' => $reward->isMultiple(),
                    'enabled' => $reward->isEnabled(),
                ];
            }
        }

        return new JsonResponse($serializer->serialize($data, 'json'), Response::HTTP_OK, [], true);
    }

    #[Route('/{user}/{reward}', name: 'api_rewards_redeem')]
    public function redeem(User $user, Reward $reward, EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $data = [];
        $responseCode = Response::HTTP_NOT_FOUND;
        if ($reward->isEnabled()) {
            $addReward = true;
            $rewardHistory = $user->getRewardHistories();
            $inHistory = false;
            foreach ($rewardHistory as $rewardHistoryItem) {
                $rewardItem = $rewardHistoryItem->getReward();
                $inHistory = true;
                if ($rewardItem->getId() === $reward->getId()) {
                    // allow the reward if the reward is eligible to be redeemed multiple times
                    $addReward = $addReward && $rewardItem->isMultiple();
                }
            }

            if ($addReward || ($reward->isEnabled() && !$inHistory)) {
                if ($user->getLoyaltyPoints() >= $reward->getPointAmt()) {
                    $rh = new RewardHistory();
                    $rh->setReward($reward);
                    $rh->setUser($user);
                    $user->setLoyaltyPoints($user->getLoyaltyPoints() - $reward->getPointAmt());
                    $em->persist($rh);
                    $em->persist($user);
                    $em->flush();
                    $data['success'] = true;
                    $responseCode = Response::HTTP_OK;
                } else {
                    $data['error'] = 'Not enough points';
                    $responseCode = Response::HTTP_PAYMENT_REQUIRED;
                }
            }
        } else {
            $data['error'] = 'Reward is disabled';
            $responseCode = Response::HTTP_NOT_ACCEPTABLE;
        }
        return new JsonResponse($serializer->serialize($data, 'json'), $responseCode, [], true);
    }
}
