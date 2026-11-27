<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\Book;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;

final class CategoryBooksProvider implements ProviderInterface
{
    public function __construct(
        private readonly BookRepository $book
    )
    {}
    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): array{
        $book= $this->book->findByCategoryId($uriVariables['id']);
        return $book;
    }
}