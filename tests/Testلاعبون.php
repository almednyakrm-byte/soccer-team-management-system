<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testلاعبون extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetلاعبون()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Player 1'],
                ['id' => 2, 'name' => 'Player 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM لاعبون'))
            ->willReturn($stmt);

        $لاعبون = new لاعبون($this->pdo);
        $result = $لاعبون->getلاعبون($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Player 1'],
            ['id' => 2, 'name' => 'Player 2'],
        ], json_decode($result->getBody()->getContents(), true));
    }

    public function testPostلاعبون()
    {
        $data = ['name' => 'New Player'];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO لاعبون (name) VALUES (:name)'))
            ->willReturn($stmt);

        $لاعبون = new لاعبون($this->pdo);
        $result = $لاعبون->postلاعبون($this->request, $this->response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'Player created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testPutلاعبون()
    {
        $data = ['id' => 1, 'name' => 'Updated Player'];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE لاعبون SET name = :name WHERE id = :id'))
            ->willReturn($stmt);

        $لاعبون = new لاعبون($this->pdo);
        $result = $لاعبون->putلاعبون($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Player updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeleteلاعبون()
    {
        $data = ['id' => 1];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM لاعبون WHERE id = :id'))
            ->willReturn($stmt);

        $لاعبون = new لاعبون($this->pdo);
        $result = $لاعبون->deleteلاعبون($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Player deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}