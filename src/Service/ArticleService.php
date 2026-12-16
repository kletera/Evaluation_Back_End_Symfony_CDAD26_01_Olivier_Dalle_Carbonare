<?php

namespace App\Service;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;

class ArticleService{
    public function __construct(
        private ArticleRepository $articleRepository,
        private EntityManagerInterface $em
        )
    {}

    public function getArticle(){
        return $this->articleRepository->findAll() ?? [];
    }

    public function getArticleByUser(int $user) :array{
        return $this->articleRepository->findArticleByUser($user);
    }

    public function getArticleById(int $id): ?Article{
        return $this->articleRepository->find($id);
    }

    public function deleteArticle(Article $article):void{
        $this->em->remove($article);
        $this->em->flush();
    }
}