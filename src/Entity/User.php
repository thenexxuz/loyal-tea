<?php

namespace App\Entity;

use App\Repository\UserRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid')]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?string $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $username = null;

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0])]
    private ?int $loyalty_points = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?DateTime $created_at = null;

    /**
     * @var Collection<int, RewardHistory>
     */
    #[ORM\OneToMany(targetEntity: RewardHistory::class, mappedBy: 'user')]
    private Collection $rewardHistory;

    /**
     * @var Collection<int, RewardHistory>
     */
    #[ORM\OneToMany(targetEntity: RewardHistory::class, mappedBy: 'user')]
    private Collection $rewardHistories;

    public function __construct()
    {
        $this->rewardHistory = new ArrayCollection();
        $this->rewardHistories = new ArrayCollection();
        $this->setLoyaltyPoints(0); // Set default for new instances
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getRoles(): array
    {
        // This ensures that every user has the USER role
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getLoyaltyPoints(): ?string
    {
        return $this->loyalty_points;
    }

    public function setLoyaltyPoints(string $loyalty_points): static
    {
        $this->loyalty_points = $loyalty_points;

        return $this;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->created_at;
    }

    public function eraseCredentials(): void
    {
        // Currently nothing is needed here.
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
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
            $rewardHistory->setUser($this);
        }

        return $this;
    }

    public function removeRewardHistory(RewardHistory $rewardHistory): static
    {
        if ($this->rewardHistories->removeElement($rewardHistory)) {
            // set the owning side to null (unless already changed)
            if ($rewardHistory->getUser() === $this) {
                $rewardHistory->setUser(null);
            }
        }

        return $this;
    }
}
