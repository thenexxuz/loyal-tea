<?php

namespace App\Entity;

use App\Repository\RewardRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RewardRepository::class)]
class Reward
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?string $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $point_amt = null;

    #[ORM\Column]
    private ?bool $enabled = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?bool $multiple = null;

    /**
     * @var Collection<int, RewardHistory>
     */
    #[ORM\OneToMany(targetEntity: RewardHistory::class, mappedBy: 'reward_id')]
    private Collection $rewardsHistory;

    /**
     * @var Collection<int, RewardHistory>
     */
    #[ORM\OneToMany(targetEntity: RewardHistory::class, mappedBy: 'reward')]
    private Collection $rewardHistories;

    public function __construct()
    {
        $this->rewardsHistory = new ArrayCollection();
        $this->rewardHistories = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(string $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPointAmt(): ?int
    {
        return $this->point_amt;
    }

    public function setPointAmt(int $point_amt): static
    {
        $this->point_amt = $point_amt;

        return $this;
    }

    public function isEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): static
    {
        $this->enabled = $enabled;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function isMultiple(): ?bool
    {
        return $this->multiple;
    }

    public function setMultiple(bool $multiple): static
    {
        $this->multiple = $multiple;

        return $this;
    }

    /**
     * @return Collection<int, RewardHistory>
     */
    public function getRewardsHistory(): Collection
    {
        return $this->rewardsHistory;
    }

    public function addRewardsHistory(RewardHistory $rewardsHistory): static
    {
        if (!$this->rewardsHistory->contains($rewardsHistory)) {
            $this->rewardsHistory->add($rewardsHistory);
            $rewardsHistory->setReward($this);
        }

        return $this;
    }

    public function removeRewardsHistory(RewardHistory $rewardsHistory): static
    {
        if ($this->rewardsHistory->removeElement($rewardsHistory)) {
            // set the owning side to null (unless already changed)
            if ($rewardsHistory->getReward() === $this) {
                $rewardsHistory->setReward(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, RewardHistory>
     */
    public function getRewardHistories(): Collection
    {
        return $this->rewardHistories;
    }

    public function addRewardHistory(RewardHistory $rewardHistory): static
    {
        if (!$this->rewardHistories->contains($rewardHistory)) {
            $this->rewardHistories->add($rewardHistory);
            $rewardHistory->setReward($this);
        }

        return $this;
    }

    public function removeRewardHistory(RewardHistory $rewardHistory): static
    {
        if ($this->rewardHistories->removeElement($rewardHistory)) {
            // set the owning side to null (unless already changed)
            if ($rewardHistory->getReward() === $this) {
                $rewardHistory->setReward(null);
            }
        }

        return $this;
    }
}
