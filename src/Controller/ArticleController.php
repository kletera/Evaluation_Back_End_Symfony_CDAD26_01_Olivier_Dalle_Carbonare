<?php
namespace App\Controller;

use App\Entity\Article;
use App\Entity\User;
use App\Form\ArticleType;
use App\Service\ArticleService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ArticleController extends AbstractController{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly EntityManagerInterface $em,
    )
    {}

    #[Route('/', name: 'app_article')]
    public function listArticle(){

        return $this->render('article/show_all_article.html.twig', [
            'article' => $this->articleService->getArticle(),
        ]);
    }

    #[Route('/article/new', name: 'app_article_new')]
    #[IsGranted('IS_AUTHENTICATED_FULLY', message:'Vous n\'est pas autorisé')]
    public function new(Request $request, #[CurrentUser()] User $user): Response
    {
        $article = new Article();

        $form = $this->createForm(ArticleType::class, $article);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $article->setAuthor($user);
            $article->setCreatedAt(new DateTimeImmutable());

            $this->em->persist($article);
            $this->em->flush();

            $this->addFlash('notice', "L'article " . $article->getTitle() . " a été ajouté");

            return $this->redirectToRoute('app_article_new');
        }

        return $this->render('article/article_new_edit.html.twig', [
            'form' => $form
        ]);
    }
}