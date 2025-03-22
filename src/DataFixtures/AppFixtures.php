<?php

namespace App\DataFixtures;

use Faker\Factory;
use App\Entity\User;
use App\Entity\Article;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\Entity\Category;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;

class AppFixtures extends Fixture
{
  private UserPasswordHasherInterface $hasher;

  public function __construct(UserPasswordHasherInterface $hasher)
{
  $this->hasher = $hasher;
}

    public function load(ObjectManager $manager): void
    {
     $faker = \Faker\Factory::create('fr_FR');   
    
     // Création d'un utilisateur admin
     $user = new User();
     $user->setEmail('admin@admin.com');

     //encodage du mot de passe
     $password = $this->hasher->hashPassword($user, '');
     $user->setPassword($password);
     $user->setRoles(['ROLE_ADMIN']);
     $manager->persist($user);



      // Création d'un utilisateur user
      $user = new User();
      $user->setEmail('user@user.com');
      $password = $this->hasher->hashPassword($user, 'password');
      $user->setPassword($password);
      $user->setRoles(['ROLE_USER']);
      $manager->persist($user);





     $tabCategory = [];
     $category = new Category(); 
     $category->setName('Cuisine');
     $manager->persist($category);
     $tabCategory[] = $category;

     $category = new Category(); 
     $category->setName('Science');
     $manager->persist($category);
     $tabCategory[] = $category;

     $category = new Category(); 
     $category->setName('Technologie');
     $manager->persist($category);
     $tabCategory[] = $category;
     
       for($i = 0; $i < 10; $i++){
         $article = new Article();
         $article->setTitle($faker->sentence());
         $article->setContent($faker->paragraphs(3, true));
         $article->setCategory($tabCategory[$faker->numberBetween(0, 2)]);
         $manager->persist($article);
    }

        // $product = new Product();
        // $manager->persist($product);

        $manager->flush();
    }
}
