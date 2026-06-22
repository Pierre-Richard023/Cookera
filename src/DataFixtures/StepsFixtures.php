<?php

namespace App\DataFixtures;

use App\Entity\Recipe;
use App\Entity\Step;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class StepsFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly ParameterBagInterface $parameterBag) {}


    public function load(ObjectManager $manager): void
    {
        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/steps.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);

        if (isset($data)) {
            foreach ($data as $stepData) {
                $step = new Step();

                $step
                    ->setStepNumber($stepData['position'])
                    ->setInstruction($stepData['content'])
                    ->setRecipe($this->getReference('recipe_' . $stepData['recipeId'], Recipe::class))
                ;
                $manager->persist($step);
            }

            $manager->flush();
        }
    }

    public function getDependencies(): array
    {
        return [
            RecipesFixtures::class,
        ];
    }
}
