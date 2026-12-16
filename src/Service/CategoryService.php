<?php

namespace App\Service;

use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;

class CategoryService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    )
    {}

    public function create(Category $category): void
    {
        $this->em->persist($category);
        $this->em->flush();
    }
}
