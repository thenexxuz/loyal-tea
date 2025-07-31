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
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?string $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(type: Types::BIGINT)]
    private ?string $loyalty_points = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?DateTime $created_at = null;

    /**
     * @var Collection<int, RewardHistory>
     */
    #[ORM\OneToMany(targetEntity: RewardHistory::class, mappedBy: 'user_id')]
    private Collection $rewardsHistory;

    public function __construct()
    {
        $this->rewardsHistory = new ArrayCollection();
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
    public function getRewardsHistory(): Collection
    {
        return $this->rewardsHistory;
    }

    public function addRewardsHistory(RewardHistory $rewardsHistory): static
    {
        if (!$this->rewardsHistory->contains($rewardsHistory)) {
            $this->rewardsHistory->add($rewardsHistory);
            $rewardsHistory->setUserId($this);
        }

        return $this;
    }

    public function removeRewardsHistory(RewardHistory $rewardsHistory): static
    {
        if ($this->rewardsHistory->removeElement($rewardsHistory)) {
            // set the owning side to null (unless already changed)
            if ($rewardsHistory->getUserId() === $this) {
                $rewardsHistory->setUserId(null);
            }
        }

        return $this;
    }
}
