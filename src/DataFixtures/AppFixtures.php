<?php

namespace App\DataFixtures;

use App\DataFixtures\Faker\CategoryProvider;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
       $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setUsername('admin');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'motdepasseadmin')
        );

        $manager->persist($admin);
        

       // Catégories
        $categories = [];
        foreach (CategoryProvider::GENRES as $genre) {
            $category = new Category();
            $category->setName($genre);

            $manager->persist($category);
            $categories[] = $category;
        }

        $manager->flush();
    }
}
