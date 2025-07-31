<?php

namespace App\DataSeeds;

use App\Entity\Reward;
use Doctrine\Persistence\ManagerRegistry;
use Evotodi\SeedBundle\Command\Seed;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class RewardsSeed extends Seed
{

    public function __construct(ManagerRegistry $doctrine)
    {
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
        return 'rewards';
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

        $rewards = [
            [
                'name' => 'Welcome to Loyal Tea!',
                'description' => 'A free Loyal Tea!',
                'point_amt' => 0,
                'multiple' => false,
                'enabled' => true,
            ],
            [
                'name' => 'Free Upsize',
                'description' => 'Upsize one of your drinks for free!',
                'point_amt' => 100,
                'multiple' => true,
                'enabled' => true,
            ],
            [
                'name' => '10% Off Order',
                'description' => 'Take 10% off your entire order!',
                'point_amt' => 200,
                'multiple' => true,
                'enabled' => true,
            ],
            [
                'name' => 'Free Seasonal Drink',
                'description' => 'Have a seasonal drink on the house!',
                'point_amt' => 200,
                'multiple' => true,
                'enabled' => false,
            ],
            [
                'name' => 'BOGO!',
                'description' => 'Buy one drink get one of equal or lesser value FREE!',
                'point_amt' => 500,
                'multiple' => true,
                'enabled' => true,
            ],


        ];

        foreach ($rewards as $reward){
            $rewardInDB = new Reward();
            $rewardInDB->setName($reward['name']);
            $rewardInDB->setDescription($reward['description']);
            $rewardInDB->setPointAmt($reward['point_amt']);
            $rewardInDB->setMultiple($reward['multiple']);
            $rewardInDB->setEnabled($reward['enabled']);
            $this->entityManager->persist($rewardInDB);
            $this->entityManager->flush();
            $this->entityManager->clear();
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
        $this->manager->getConnection()->exec('DELETE FROM reward');

        /**
         * Must return an exit code.
         * A value other than 0 or Command::SUCCESS is considered a failed seed load/unload.
         */
        return 0;
    }
}
