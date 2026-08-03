<?php

namespace App\Tests\Unit\Auth;

use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    /**
     * Test successful login
     */
    public function testLoginSuccess()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('exec')
            ->with('INSERT INTO sessions (user_id, token) VALUES (:user_id, :token)')
            ->willReturn(1);

        $this->auth->setPdo($pdoMock);

        // Test login
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'password';

        $result = $this->auth->login($user);

        $this->assertTrue($result);
    }

    /**
     * Test failed login
     */
    public function testLoginFailure()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->never())
            ->method('exec')
            ->with('INSERT INTO sessions (user_id, token) VALUES (:user_id, :token)');

        $this->auth->setPdo($pdoMock);

        // Test login
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'wrong_password';

        $result = $this->auth->login($user);

        $this->assertFalse($result);
    }

    /**
     * Test successful registration
     */
    public function testRegisterSuccess()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('query')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('exec')
            ->with('INSERT INTO sessions (user_id, token) VALUES (:user_id, :token)')
            ->willReturn(1);

        $this->auth->setPdo($pdoMock);

        // Test registration
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'password';

        $result = $this->auth->register($user);

        $this->assertTrue($result);
    }

    /**
     * Test failed registration
     */
    public function testRegisterFailure()
    {
        // Mock database connection
        $pdoMock = $this->createMock(PDO::class);
        $pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->once())
            ->method('query')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $pdoMock->expects($this->never())
            ->method('exec')
            ->with('INSERT INTO sessions (user_id, token) VALUES (:user_id, :token)');

        $this->auth->setPdo($pdoMock);

        // Test registration
        $user = new User();
        $user->email = 'test@example.com';
        $user->password = 'wrong_password';

        $result = $this->auth->register($user);

        $this->assertFalse($result);
    }
}


This test suite covers the following scenarios:

1. Successful login
2. Failed login
3. Successful registration
4. Failed registration

Each test case uses a mock database connection to isolate the authentication logic and ensure that the expected database operations are performed. The `assertEquals` and `assertTrue` assertions are used to verify the expected results.