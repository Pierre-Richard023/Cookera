<?php

namespace App\DataFixtures;

use App\Entity\Recipe;
use App\Entity\Tag;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class RecipesFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private readonly ParameterBagInterface $parameterBag) {}


    public function load(ObjectManager $manager): void
    {
        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/recipes.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);


        if (isset($data)) {

            foreach ($data as $recipeData) {
                $recipe = new Recipe();

                $recipe->setTitle($recipeData['title'])
                    ->setDescription($recipeData['description'])
                    ->setPrepTime($recipeData['prepTimeMinutes'])
                    ->setServings($recipeData['servings'])
                    ->setDifficulty($recipeData['difficulty'])
                    ->setStatus($recipeData['status'])
                ;

                if ($recipeData['cookTimeMinutes'] !== null) {
                    $recipe->setCookTime($recipeData['cookTimeMinutes']);
                }

                $recipe->setAuthor($this->getReference('user_1', User::class));


                foreach ($recipeData['tagIds'] as $tagName) {
                    $tag = $this->getReference('tag_' . $tagName, Tag::class);
                    $recipe->addTag($tag);
                }

                $this->addReference('recipe_' . $recipeData['id'], $recipe);
                $manager->persist($recipe);
            }

            $manager->flush();
        }
    }

    public function getDependencies(): array
    {
        return [
            TagFixtures::class,
            IngredientFixtures::class,
            CategoryFixtures::class,
            UsersFixtures::class
        ];
    }
}
