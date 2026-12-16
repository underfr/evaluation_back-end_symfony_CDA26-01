<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Service\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ArticleController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();
        $articles = $articleRepository->findBy([], ['createdAt' => 'DESC']);
        return $this->render('article/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories
        ]);
    }

    #[Route('/article/{id<\d+>}', name: 'app_article_show')]
    public function show(Article $article): Response
    {
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/category/{id<\d+>}', name: 'app_category_show')]
    public function showByCategory(Category $category, ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();
        $articles = $articleRepository->findArticleFromCategory($category);
        return $this->render('article/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories
        ]);
    }

    #[Route('/article/new', name: 'app_article_new')]
    #[IsGranted('ROLE_USER')]
    public function createArticle(Request $request, ArticleService $articleService): Response
    {
        $article = new Article();
        $user = $this->getUser();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $articleService->create($user, $article);
            $this->addFlash('success', 'Article created!');
            return $this->redirectToRoute('app_home');
        }
        return $this->render('article/new.html.twig', [
            'articleForm' => $form
        ]);
    }

    #[Route('/my-articles', name: 'app_my_articles')]
    #[IsGranted('ROLE_USER')]
    public function showMyArticles(ArticleRepository $articleRepository): Response
    {
        $user = $this->getUser();
        $articles = $articleRepository->findUserArticle($user);
        return $this->render('article/myArticle.html.twig', [
            'articles' => $articles
        ]);
    }

    #[Route('/article/{id<\d+>}/edit', name: 'app_article_edit')]
    #[IsGranted('ARTICLE_MANAGE', subject: 'article')]
    public function showEditArticle(Article $article, Request $request, ArticleService $articleService): Response
    {
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $articleService->update();
            $this->addFlash('success', 'Article updated!');
            return $this->redirectToRoute('app_my_articles');
        }
        return $this->render('article/edit.html.twig', [
            'articleForm' => $form
        ]);
    }

    #[Route('/article/{id<\d+>}/delete', name: 'app_article_delete', methods: ['POST'])]
    #[IsGranted('ARTICLE_MANAGE', subject: 'article')]
    #[IsCsrfTokenValid('article_delete')]
    public function showDeleteArticle(Article $article, ArticleService $articleService): Response
    {
        $articleService->delete($article);
        $this->addFlash('success', 'Article deleted!');
        return $this->redirectToRoute('app_my_articles');
    }
}
