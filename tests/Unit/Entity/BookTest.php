<?php

namespace App\Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;
use App\Entity\Category;


class BookTest extends TestCase
{
    public function testGetTitleReturnGoodValue(): void
    {
        //1 Arrange
        //créer un objet vide
        $testBook = new Book();
        //stocker le résultat attendu
        $value = "test";
        //setter l'attribut
        $testBook->setTitle($value);
        //2 Act
        $result = $testBook->getTitle();
        //3 Assert
        self::assertSame($value, $result);
    }

    public function testGetTitleReturnBadValue(): void
    {
        //1 Arrange
        //créer un objet vide
        $testBook = new Book();
        //stocker le résultat attendu
        $result = "test";
        $value = "test2";
        //setter l'attribut
        //2 Act
        $testBook->setTitle($value);
        $resultat = $testBook->getTitle();
        //3 Assert
        self::assertNotSame($resultat, $result);
    }


    public function testGetResumeReturnGoodValue(): void
    {
        //1 Arrange
        //Créer un objet vide
        $testBook = new Book();
        //stocker le résultat attendu
        $value = 'test';
        $testBook->setResume($value);
        //2/ Act
        $result = $testBook->getResume();
        //3 Assert
        self::assertSame($value, $result);
    }

    public function testGetResumeReturnBadValue(): void
    {
        $testBook = new Book();
        $value = 'test';
        $result = 'test';
        $value = 'test2';
        $testBook->setResume($value);
        $resultat = $testBook->getResume();
        //3 Assert
        self::assertNotSame($resultat, $result);
    }

    public function testGetAuthorReturnGoodValue(): void
    {
        //1 Arrange
        //Créer un objet vide
        $testBook = new Book();
        //stocker le résultat attendu
        $value = 'test';
        $testBook->setAuthor($value);
        //2/ Act
        $result = $testBook->getAuthor();
        //3 Assert
        self::assertSame($value, $result);
    }


    public function testGetAuthorReturnBadValue(): void
    {
        $testBook = new Book();
        $value = 'test';
        $result = 'test';
        $value = 'test2';
        $testBook->setAuthor($value);
        $resultat = $testBook->getAuthor();
        //3 Assert
        self::assertNotSame($resultat, $result);
    }

    public function testGetPublishAtReturnGoodValue(): void
    {
        $testBook = new Book();
        $value =  new \DateTimeImmutable('2026-11-27 10:00:00');
        $testBook->setPublishAt($value);
        $result = $testBook->getPublishAt();
        self::assertSame($value, $result);
    }

    public function testGetPublishAtReturnBadValue(): void
    {
        //1 Arrange
        $book = new Book();
        $expect = new \DateTimeImmutable();
        //Value set dans $publishAt
        $value = new \DateTimeImmutable('2025-01-01');
        //assigner une valeur dans $publishAt
        $book->setPublishAt($value);
        //2 Act
        $actual = $book->getPublishAt();
        //3 Assert
        self::assertNotSame($expect, $actual);
    }

    //Test des setters 

    public function testSetTitleReturnGoodValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = 'test';
        // 2 Act
        $testBook->setTitle($expect);

        // 3 Assert
        self::assertSame($expect, $testBook->getTitle());
    }

    public function testSetTitleReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        
        $expect = 'test';
        $actual = 'test2';
        // 2 Act
        $testBook->setTitle($actual);
        
        // 3 Assert
        self::assertNotSame($expect, $testBook->getTitle());
    }

    public function testSetTitleReturnOtherFormat(): void
    {
        // Arrange
        $testCategory = new Book();
        
        // Expect
        $this->expectException(\TypeError::class);

        // Act
        $testCategory->setTitle(["tests"]);
    }

    public function testSetAuthorReturnGoodValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = "test";
        // 2 Act
        $testBook->setAuthor($expect);

        // 3 Assert
        self::assertSame($expect, $testBook->getAuthor());
    }

    public function testSetauthorReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = "test";
        $actual = 'test2';

        // 2 Act
        $testBook->setAuthor($actual);

        // 3 Assert
        self::assertNotSame($expect, $testBook->getAuthor());
    }

    public function testSetAuthorReturnOtherFormat(): void
    {
        // Arrange
        $testCategory = new Book();

        // Expect
        $this->expectException(\TypeError::class);

        // Act
        $testCategory->setAuthor(["tests"]);
    }

    public function testSetResumeReturnGoodValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = 'test';
        // 2 Act
        $testBook->setResume($expect);

        // 3 Assert
        self::assertSame($expect, $testBook->getResume());
    }

    public function testSetResumeReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = 'test';
        $actual = 'test2';

        // 2 Act
        $testBook->setResume($expect);

        // 3 Assert
        self::assertNotSame($actual, $testBook->getResume());
    }

    public function testSetResumeReturnOtherFormat(): void
    {
        // Arrange
        $testBook = new Book();

        // Expect
        $this->expectException(\TypeError::class);

        // Act
        $testBook->setResume(["tests"]);
    }

    public function testSetPublishAtReturnGoodValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $date = new \DateTimeImmutable('2025-01-01');
        // 2 Act
        $testBook->setPublishAt($date);

        // 3 Assert
        self::assertSame($date, $testBook->getPublishAt());
    }

    public function testSetPublishAtReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $expect = new \DateTimeImmutable('2025-01-01');
        $actual = new \DateTimeImmutable('2026-01-01');
        
        // 2 Act
        $testBook->setPublishAt($expect);

        // 3 Assert
        self::assertNotSame($actual, $testBook->getPublishAt());
    }

    public function testSetPublishAtReturnOtherFormat(): void
    {
        // Arrange
        $testBook = new Book();

        // Expect
        $this->expectException(\TypeError::class);

        // Act
        $testBook->setPublishAt(["tests"]);
    }


    // Exercice 3 

    public function testAddCategoryStoresTheCategoryInstance(): void
    {
        // Arrange
        $book = new Book();
        $category = new Category();
        $expected = [$category];

        // Act
        $book->addCategory($category);

        // Assert
        $actual = $book->getCategories()->toArray();
        self::assertSame($expected, $actual);
    }

    public function testAddCategorySameCategory(): void
    {
        // Arrange
        $book = new Book();
        $category = new Category();
        
        // Act
        $book->addCategory($category);
        $book->addCategory($category);

         // Assert
        $actual = $book->getCategories()->toArray();
        self::assertCount(1, $actual);
    }

    public function testAddDisitinctCategory(): void
    {
        // Arrange
        $book = new Book();
        $category1 = new Category();
        $category2 = new Category();
        
        // Act
        $book->addCategory($category1);
        $book->addCategory($category2);

        $book->removeCategory($category1);

         // Assert
        self::assertSame(true, $book->getCategories()->contains($category2));
        self::assertCount(1,$book->getCategories());
    }

}
