<?php

namespace App\DataSeeds;

use Doctrine\Persistence\ManagerRegistry;
use Evotodi\SeedBundle\Command\Seed;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

use App\Entity\User;

class UserSeed extends Seed
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher, ManagerRegistry $doctrine)
    {
        $this->passwordHasher = $passwordHasher;
        $this->entityManager = $doctrine->getManager();
        parent::__construct();
    }

    /**
     * Return the name of your seed
     */
    public static function seedName(): string
    {
        /**
         * The command will be seed:user
         */
        return 'user';
    }

    public static function getOrder(): int
    {
        return 0;
    }

    public function load(InputInterface $input, OutputInterface $output): int
    {

        /**
         * Doctrine logging eats a lot of memory, this is a wrapper to disable logging
         */
        $this->disableDoctrineLogging();

        $users = [
            [
                'email' => 'admin@loyaltea.xyz',
                'username' => 'admin',
                'roles' => ['ROLE_ADMIN'],
                'password' => 'L0yal-T',
                'loyalty_points' => 5000,

            ],


        ];

        foreach ($users as $user){
            $userInDB = new User();
            $userInDB->setEmail($user['email']);
            $userInDB->setUsername($user['username']);
            $userInDB->setRoles($user['roles']);
            $userInDB->setLoyaltyPoints($user['loyalty_points']);
            $userInDB->setPassword($this->passwordHasher->hashPassword($userInDB, $user['password']));
            $this->entityManager->persist($userInDB);
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        /**
         * Must return an exit code.
         * A value other than 0 or Command::SUCCESS is considered a failed seed load/unload.
         */
        return 0;
    }

    /**
     * The unload method is called when unloading a seed
     */
    public function unload(InputInterface $input, OutputInterface $output): int
    {
        //Clear the table
        $this->manager->getConnection()->exec('DELETE FROM user');

        /**
         * Must return an exit code.
         * A value other than 0 or Command::SUCCESS is considered a failed seed load/unload.
         */
        return 0;
    }
}
