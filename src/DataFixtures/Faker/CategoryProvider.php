<?php

namespace App\DataFixtures\Faker;

use Faker\Provider\Base;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('foundry.faker_provider')]
final class CategoryProvider
{
    public const array GENRES = ['Actualités', 'Tutoriels', 'Tests et avis', 'Dossiers', 'Lifestyle'];

    public function getCategoryName(): string
    {
        return Base::randomElement(self::GENRES);
    }
}