<?php

namespace App\Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;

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

        // 2 Act
        $result = $testBook->setTitle('test');

        // 3 Assert
        self::assertSame($testBook, $result);
    }

    public function testSetTitleReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $otherBook = new Book();

        // 2 Act
        $result = $testBook->setTitle('test');

        // 3 Assert
        self::assertNotSame($otherBook, $result);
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
        // 2 Act
        $result = $testBook->setAuthor('test');

        // 3 Assert
        self::assertSame($testBook, $result);
    }

    public function testSetauthorReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $otherBook = new Book();

        // 2 Act
        $result = $testBook->setAuthor('test');

        // 3 Assert
        self::assertNotSame($otherBook, $result);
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
        // 2 Act
        $result = $testBook->setResume('test');

        // 3 Assert
        self::assertSame($testBook, $result);
    }

    public function testSetResumeReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $otherBook = new Book();

        // 2 Act
        $result = $testBook->setResume('test');

        // 3 Assert
        self::assertNotSame($otherBook, $result);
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
        $date = new \DateTimeImmutable();
        // 2 Act
        $result = $testBook->setPublishAt($date);

        // 3 Assert
        self::assertSame($testBook, $result);
    }

    public function testSetPublishAtReturnBadValue(): void
    {
        // 1 Arrange
        $testBook = new Book();
        $otherBook = new Book();

        $date = new \DateTimeImmutable('2025-01-01');
        
        // 2 Act
        $result = $testBook->setPublishAt($date);

        // 3 Assert
        self::assertNotSame($otherBook, $result);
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

}
