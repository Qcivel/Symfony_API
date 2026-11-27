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

    public function testGetPublishAtreturnGoodValue(): void
    {
        $testBook = new Book();
        $value =  new \DateTimeImmutable('2026-11-27 10:00:00');
        $testBook->setPublishAt($value);
        $result=$testBook->getPublishAt();
        self::assertSame($value,$result);
    }
}
