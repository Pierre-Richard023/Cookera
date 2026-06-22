<?php

namespace App\DataFixtures;

use App\Entity\Ingredient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;


class IngredientFixtures extends Fixture 
{

    public function __construct(private readonly ParameterBagInterface $parameterBag) {}


    public function load(ObjectManager $manager): void
    {
        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/ingredients.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);



        if (isset($data)) {

            foreach ($data as $ingredientData) {
                $ingredient = new Ingredient();
                $ingredient->setName($ingredientData['name']);
                $manager->persist($ingredient);
                $this->addReference('ingredient_' . $ingredientData['id'], $ingredient);
            }
        }

        $manager->flush();
    }
}
