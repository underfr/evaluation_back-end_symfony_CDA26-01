<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CategoryController extends AbstractController
{
    #[Route('/admin/categories', name: 'app_admin_categories')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(Request $request, CategoryService $categoryService, CategoryRepository $categoryRepository): Response
    {
        $category = new Category();
        $categories = $categoryRepository->findAll();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $categoryService->create($category);
            $this->addFlash('success', 'Category created!');
            return $this->redirectToRoute('app_admin_categories');
        }
        return $this->render('category/index.html.twig', [
            'categoryForm' => $form,
            'categories' => $categories,
        ]);
    }
}
