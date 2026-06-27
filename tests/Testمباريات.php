<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\MatchesController;
use App\Repository\MatchesRepository;
use App\Entity\Matches;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestMatchesController extends TestCase
{
    private $matchesController;
    private $matchesRepository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->matchesRepository = $this->createMock(MatchesRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->matchesController = new MatchesController(
            $this->matchesRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetMatches()
    {
        $matches = [
            new Matches(),
            new Matches(),
            new Matches(),
        ];

        $this->matchesRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn($matches);

        $response = $this->matchesController->getMatches();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostMatches()
    {
        $matches = new Matches();
        $matches->setName('Test Match');

        $this->matchesRepository
            ->expects($this->once())
            ->method('save')
            ->with($matches);

        $response = $this->matchesController->postMatches($matches);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutMatches()
    {
        $matches = new Matches();
        $matches->setId(1);
        $matches->setName('Test Match');

        $this->matchesRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($matches);

        $this->matchesRepository
            ->expects($this->once())
            ->method('save')
            ->with($matches);

        $response = $this->matchesController->putMatches(1, $matches);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteMatches()
    {
        $matches = new Matches();
        $matches->setId(1);

        $this->matchesRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($matches);

        $this->entityManager
            ->expects($this->once())
            ->method('remove')
            ->with($matches);

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $response = $this->matchesController->deleteMatches(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This test file assumes that the `MatchesController` class is located in the `App\Controller` namespace, and the `MatchesRepository` class is located in the `App\Repository` namespace. Also, it assumes that the `Matches` entity is located in the `App\Entity` namespace.