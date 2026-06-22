<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class CategoryFixtures extends Fixture
{
    public function __construct(private readonly ParameterBagInterface $parameterBag) {}

    public function load(ObjectManager $manager): void
    {
        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/category.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);

        if (isset($data)) {
            foreach ($data as $categoryData) {
                $category = new Category();
                $category->setName($categoryData['name']);

                if (isset($categoryData['parent'])) {
                    $parentCategory =  $this->getReference('category_' . $categoryData['parent'], Category::class);
                    if ($parentCategory) {
                        $category->setParent($parentCategory);
                    }
                }


                $this->addReference('category_' . $categoryData['id'], $category);
                $manager->persist($category);
            }
        }

        $manager->flush();
    }
}
