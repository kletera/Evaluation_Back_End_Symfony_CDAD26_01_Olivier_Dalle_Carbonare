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

}