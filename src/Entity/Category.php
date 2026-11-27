<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\GetCollection;
use App\State\CategoryAlphabeticalProvider;
use App\State\ProfileProvider;
use Symfony\Component\Serializer\Attribute\Groups;
use App\Entity\Book;
use ApiPlatform\Metadata\Link;
use App\State\CategoryBooksProvider;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            uriTemplate: '/category/{id}',
            requirements: ['id' => '\d+'],
        ),
        new GetCollection(
            uriTemplate: '/categories',
        ),
        new GetCollection(
            uriTemplate: '/categories/{id}/books',
            uriVariables: ['id' => new Link(fromClass: Category::class, identifiers: ['id'])],
            requirements: ['id' => '\d+'],
            output: Book::class,
            provider: CategoryBooksProvider::class,
            normalizationContext: ['groups' => ['book:categories']],
            outputFormats: ['json' => ['application/json']],
        ),
        new GetCollection(
            uriTemplate: '/categories/alphabetical',
            provider: CategoryAlphabeticalProvider::class,
            normalizationContext: ['groups' => ['category:alphabetical']],
            outputFormats: ['json' => ['application/json']],
        ),
        new Post(
            uriTemplate: '/category',
            status: 301
        )
    ],
    order: ['id' => 'ASC', 'name' => 'ASC'],
    paginationEnabled: false
)]
class Category
{
    #[Groups(['category:alphabetical'])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['category:alphabetical'])]
    #[ORM\Column(length: 50, nullable: false)]
    private ?string $name = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
