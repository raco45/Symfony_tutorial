<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        
        $product= new Product();
        $product -> setName('Product one');
        $product -> setDescription('Description for product one');
        $product -> setSize(100);
        // usar doctrine object manager para guardar el producto en la base de datos
        $manager->persist($product);

        $manager->flush(); // carga los productos en la bd. 
    }
}
