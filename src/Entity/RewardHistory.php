<?php

namespace App\Entity;

use App\Repository\RewardHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RewardHistoryRepository::class)]
class RewardHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'rewardsHistory')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user_id = null;

    #[ORM\ManyToOne(inversedBy: 'rewardsHistory')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Reward $reward_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?User
    {
        return $this->user_id;
    }

    public function setUserId(?User $user_id): static
    {
        $this->user_id = $user_id;

        return $this;
    }

    public function getRewardId(): ?Reward
    {
        return $this->reward_id;
    }

    public function setRewardId(?Reward $reward_id): static
    {
        $this->reward_id = $reward_id;

        return $this;
    }
}
