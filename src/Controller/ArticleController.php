<?php
namespace App\Controller;

use App\Entity\Article;
use App\Entity\User;
use App\Form\ArticleType;
use App\Form\DeleteArticleType;
use App\Service\ArticleService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Form\FormInterface;

final class ArticleController extends AbstractController{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly EntityManagerInterface $em,
    )
    {}

    #[Route('/', name: 'app_article')]
    public function listArticle(){
        $article=$this->articleService->getArticle();

        return $this->render('article/show_all_article.html.twig', [
            'article' => $article,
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

        return $this->render('article/article_form.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/article/user', name: 'app_article_user')]
    #[IsGranted('IS_AUTHENTICATED_FULLY', message:'Vous n\'est pas autorisé')]
    public function showUserArticle( #[CurrentUser()] User $user){

        $article = $this->articleService->getArticleByUser($user->getId());

         return $this->render('article/article_user.html.twig', [
            'article' => $article
        ]);
    }

    #[Route('/article/{id}/edit', name:'app_article_update', requirements: ['id' => '\d+'], methods:["GET", "POST"])]
    #[IsGranted('IS_AUTHENTICATED_FULLY', message:'Vous n\'est pas autorisé')]
    public function editArticleById(int $id, Request $request): Response{

        $article=$this->articleService->getArticleById($id);
        
        if($article === null){
             $this->addFlash('error', "Article introuvable");

            return $this->redirectToRoute('app_article');
        }

        $form = $this->createForm(ArticleType::class, $article, [
            'label_save_edit'=>'Modifier'
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->em->persist($article);
            $this->em->flush();

            $this->addFlash('notice', "L'article a été modifier");

            return $this->redirectToRoute('app_article',[ 'id'=>$id]);
        }

        return $this->render('article/article_form.html.twig', [
            'form'=> $form
        ]);
    } 

    #[Route(path: '/article/{id}/delete', name: 'app_article_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, int $id): Response
    {
        $form = $this->createDeleteForm($id);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return new Response('Formulaire de suppression invalide.', Response::HTTP_BAD_REQUEST);
        }

        try {
            $article = $this->articleService->getArticleById($id);
            $this->articleService->deleteArticle($article);
            $this->addFlash('notice', "L'article a été supprimé");
        } catch (NotFoundHttpException $e) {
            $this->addFlash('error', $e->getMessage());
        }
        return $this->redirectToRoute('app_article', status: Response::HTTP_SEE_OTHER);
    }

    private function createDeleteForm(int $id): FormInterface
    {
        return $this->createForm(DeleteArticleType::class, options: [
            'action' => $this->generateUrl('app_article_delete', ['id' => $id]),
            'csrf_token_id' => 'delete_article_'.$id,
        ]);
    }
}