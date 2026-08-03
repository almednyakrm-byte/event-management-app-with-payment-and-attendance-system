<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\Panther\KernelBrowser;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\PantherTestCaseTrait;

class Testالدفعات extends PantherTestCase
{
    use PantherTestCaseTrait;

    private $client;

    protected function setUp(): void
    {
        $this->client = static::createPantherClient();
    }

    public function testGetAll(): void
    {
        $this->client->request('GET', '/api/الدفعات');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testCreate(): void
    {
        $data = [
            'name' => 'Test دفعة',
            'description' => 'Test description',
        ];

        $this->client->request('POST', '/api/الدفعات', $data);
        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testUpdate(): void
    {
        $this->client->request('GET', '/api/الدفعات');
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $id = $data[0]['id'];
        $data = [
            'name' => 'Updated Test دفعة',
            'description' => 'Updated Test description',
        ];

        $this->client->request('PUT', '/api/الدفعات/' . $id, $data);
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testDelete(): void
    {
        $this->client->request('GET', '/api/الدفعات');
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);

        $id = $data[0]['id'];

        $this->client->request('DELETE', '/api/الدفعات/' . $id);
        $this->assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }
}


This test file uses the PantherTestCase class to create a test client for the 'الدفعات' module. It includes tests for the following CRUD operations:

- `testGetAll`: Verifies that a GET request to the '/api/الدفعات' endpoint returns a successful response.
- `testCreate`: Verifies that a POST request to the '/api/الدفعات' endpoint with a valid payload creates a new 'الدفعة' and returns a created response.
- `testUpdate`: Verifies that a PUT request to the '/api/الدفعات/{id}' endpoint with a valid payload updates an existing 'الدفعة' and returns an OK response.
- `testDelete`: Verifies that a DELETE request to the '/api/الدفعات/{id}' endpoint deletes an existing 'الدفعة' and returns a no-content response.

Note: You need to replace the '/api/الدفعات' endpoint with the actual API endpoint for the 'الدفعات' module in your application.