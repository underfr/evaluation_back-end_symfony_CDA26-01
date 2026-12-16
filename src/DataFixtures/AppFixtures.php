<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $userPasswordHasher
    )
    {}

    public function load(ObjectManager $manager): void
    {
        //Create ADMIN user
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@mail.com');
        $admin->setPassword($this->userPasswordHasher->hashPassword($admin, 'Password123!'));
        $admin->setRoles(['ROLE_ADMIN']);
        $manager->persist($admin);

        //Create classic user
        $user = new User();
        $user->setUsername('user');
        $user->setEmail('user@mail.com');
        $user->setPassword($this->userPasswordHasher->hashPassword($user, 'Password123!'));
        $manager->persist($user);

        //Create categories
        $category1 = new Category();
        $category1->setName('Category 1');
        $manager->persist($category1);

        $category2 = new Category();
        $category2->setName('Category 2');
        $manager->persist($category2);

        $category3 = new Category();
        $category3->setName('Category 3');
        $manager->persist($category3);

        //Create articles
        $article1 = new Article();
        $article1->setTitle('Article 1');
        $article1->setContent('Contenu de l\'article 1, écrit par l\'utilisateur.');
        $article1->addCategory($category1);
        $article1->addCategory($category3);
        $article1->setAuthor($user);
        $article1->setCreatedAt(new \DateTimeImmutable('now'));
        $manager->persist($article1);

        $article2 = new Article();
        $article2->setTitle('Article 2');
        $article2->setContent('Contenu de l\'article 2, écrit par l\'admin.');
        $article2->addCategory($category1);
        $article2->setAuthor($admin);
        $article2->setCreatedAt(new \DateTimeImmutable('-2 days'));
        $manager->persist($article2);

        $article3 = new Article();
        $article3->setTitle('Article 3');
        $article3->setContent('Contenu de l\'article 3, écrit par l\'utilisateur.');
        $article3->addCategory($category3);
        $article3->setAuthor($user);
        $article3->setCreatedAt(new \DateTimeImmutable('-5 days'));
        $manager->persist($article3);

        $manager->flush();
    }
}
