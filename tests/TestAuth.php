<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Exception;

class TestAuth extends TestCase
{
    private $auth;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->auth = new Auth($this->connection);
    }

    public function testLoginSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE username = ?', [$username])
            ->willReturn(new \ArrayIterator([
                ['id' => 1, 'username' => $username, 'password' => $password],
            ]));

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE username = ? AND password = ?', [$username, $password])
            ->willReturn(new \ArrayIterator([
                ['id' => 1, 'username' => $username, 'password' => $password],
            ]));

        $result = $this->auth->login($username, $password);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE username = ?', [$username])
            ->willReturn(new \ArrayIterator([
                ['id' => 1, 'username' => $username, 'password' => 'wrong_password'],
            ]));

        $result = $this->auth->login($username, $password);
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('INSERT INTO users (username, password) VALUES (?, ?)', [$username, $password])
            ->willReturn(true);

        $result = $this->auth->register($username, $password);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('INSERT INTO users (username, password) VALUES (?, ?)', [$username, $password])
            ->willThrowException(new Exception('Database error'));

        $result = $this->auth->register($username, $password);
        $this->assertFalse($result);
    }
}


This test class covers the following scenarios:

- `testLoginSuccess`: Tests successful login with correct credentials.
- `testLoginFailure`: Tests failed login with incorrect credentials.
- `testRegisterSuccess`: Tests successful registration with correct credentials.
- `testRegisterFailure`: Tests failed registration due to database error.

The `setUp` method is used to create a mock database connection and an instance of the `Auth` class.

The `expects` method is used to specify the expected behavior of the mock database connection. The `willReturn` method is used to specify the expected result of the database query.

The `assertEquals` and `assertTrue` methods are used to assert the expected result of the login and registration routines.