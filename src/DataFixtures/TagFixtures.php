<?php

namespace App\DataFixtures;

use App\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class TagFixtures extends Fixture
{

    public function __construct(private readonly ParameterBagInterface $parameterBag) {}

    public function load(ObjectManager $manager): void
    {
        $jsonFile = $this->parameterBag->get('kernel.project_dir') . '/public/utils/data/tags.json';
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);

        if (isset($data)) {

            foreach ($data as $tagData) {
                $tag = new Tag();
                $tag->setName($tagData['name']);
                $manager->persist($tag);
                $this->addReference('tag_' . $tagData['id'], $tag);
            }
            $manager->flush();
        }
    }
}
