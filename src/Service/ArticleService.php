<?php

namespace App\Service;

use App\Entity\Article;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class ArticleService
{

    public function __construct(
        private readonly EntityManagerInterface $em,
    )
    {}

    public function create(User $user, Article $article): void
    {
        $article->setAuthor($user);
        $article->setCreatedAt(new \DateTimeImmutable('now'));
        $this->em->persist($article);
        $this->em->flush();
    }

    public function update(): void
    {
        $this->em->flush();
    }

    public function delete(Article $article): void
    {
        $this->em->remove($article);
        $this->em->flush();
    }
}
