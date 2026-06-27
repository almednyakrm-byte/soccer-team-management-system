<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use PDO;
use PDOStatement;

class Testترتيب extends TestCase
{
    private $pdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetترتيب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'ترتيب 1'],
                ['id' => 2, 'name' => 'ترتيب 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM ترتيب')
            ->willReturn($stmt);

        $ترتيبService = new ترتيبService($this->pdo);
        $result = $ترتيبService->getترتيب();

        $this->assertEquals([
            ['id' => 1, 'name' => 'ترتيب 1'],
            ['id' => 2, 'name' => 'ترتيب 2'],
        ], $result);
    }

    public function testPostترتيب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'ترتيب 3']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO ترتيب (name) VALUES (:name)')
            ->willReturn($stmt);

        $ترتيبService = new ترتيبService($this->pdo);
        $result = $ترتيبService->postترتيب(['name' => 'ترتيب 3']);

        $this->assertEquals(1, $result);
    }

    public function testPutترتيب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1, 'name' => 'ترتيب 1 updated']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE ترتيب SET name = :name WHERE id = :id')
            ->willReturn($stmt);

        $ترتيبService = new ترتيبService($this->pdo);
        $result = $ترتيبService->putترتيب(1, ['name' => 'ترتيب 1 updated']);

        $this->assertEquals(1, $result);
    }

    public function testDeleteترتيب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM ترتيب WHERE id = :id')
            ->willReturn($stmt);

        $ترتيبService = new ترتيبService($this->pdo);
        $result = $ترتيبService->deleteترتيب(1);

        $this->assertEquals(1, $result);
    }
}

class ترتيبService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getترتيب()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM ترتيب');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function postترتيب(array $data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO ترتيب (name) VALUES (:name)');
        $stmt->execute($data);
        return $stmt->rowCount();
    }

    public function putترتيب(int $id, array $data)
    {
        $stmt = $this->pdo->prepare('UPDATE ترتيب SET name = :name WHERE id = :id');
        $stmt->execute(array_merge($data, ['id' => $id]));
        return $stmt->rowCount();
    }

    public function deleteترتيب(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM ترتيب WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}