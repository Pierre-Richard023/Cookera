<?php

namespace App\DataFixtures;

use App\Entity\Ingredient;
use App\Entity\Recipe;
use App\Entity\RecipeIngredient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class RecipeIngredientFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private readonly ParameterBagInterface $parameterBag) {}


    public function load(ObjectManager $manager): void
    {

        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/recipeIngredients.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);

        if (isset($data)) {

            foreach ($data as $recipeIngredientData) {
                $recipeIngredient = new RecipeIngredient();

                $recipeIngredient
                    ->setRecipe($this->getReference('recipe_' . $recipeIngredientData['recipeId'], Recipe::class))
                    ->setIngredient($this->getReference('ingredient_' . $recipeIngredientData['ingredientId'], Ingredient::class))
                    ->setQuantity($recipeIngredientData['quantity'])
                    ->setUnit($recipeIngredientData['unit'])
                ;

                $manager->persist($recipeIngredient);
            }

            $manager->flush();
        }
    }

    public function getDependencies(): array
    {
        return [
            RecipesFixtures::class,
            IngredientFixtures::class,
        ];
    }
}
