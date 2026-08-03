<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ParticipentsController;
use App\Repository\ParticipentsRepository;
use App\Entity\Participents;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class TestParticipents extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ParticipentsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new ParticipentsController($this->repository, $this->entityManager);
    }

    public function testGetParticipents()
    {
        $participents = new Participents();
        $participents->setId(1);
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$participents]);

        $response = $this->controller->getParticipents();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetParticipentById()
    {
        $participents = new Participents();
        $participents->setId(1);
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($participents);

        $response = $this->controller->getParticipent(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetParticipentByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getParticipent(1);
    }

    public function testCreateParticipent()
    {
        $participents = new Participents();
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($participents);

        $request = new Request();
        $request->request->set('name', 'Participent 1');
        $request->request->set('email', 'participent1@example.com');

        $response = $this->controller->createParticipent($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateParticipent()
    {
        $participents = new Participents();
        $participents->setId(1);
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($participents);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($participents);

        $request = new Request();
        $request->request->set('name', 'Participent 1 Updated');
        $request->request->set('email', 'participent1@example.com');

        $response = $this->controller->updateParticipent(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateParticipentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $participents = new Participents();
        $participents->setId(1);
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Participent 1 Updated');
        $request->request->set('email', 'participent1@example.com');

        $this->controller->updateParticipent(1, $request);
    }

    public function testDeleteParticipent()
    {
        $participents = new Participents();
        $participents->setId(1);
        $participents->setName('Participent 1');
        $participents->setEmail('participent1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($participents);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($participents);

        $response = $this->controller->deleteParticipent(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteParticipentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteParticipent(1);
    }
}


This test file covers all CRUD operations for the 'المشاركين' module. It uses mocked PDO statements to simulate database interactions. The tests cover the following scenarios:

- `testGetParticipents`: Tests the GET request to retrieve all participents.
- `testGetParticipentById`: Tests the GET request to retrieve a participent by ID.
- `testGetParticipentByIdNotFound`: Tests the GET request to retrieve a participent by ID when the participent is not found.
- `testCreateParticipent`: Tests the POST request to create a new participent.
- `testUpdateParticipent`: Tests the PUT request to update an existing participent.
- `testUpdateParticipentNotFound`: Tests the PUT request to update a participent that does not exist.
- `testDeleteParticipent`: Tests the DELETE request to delete a participent.
- `testDeleteParticipentNotFound`: Tests the DELETE request to delete a participent that does not exist.

Note that this is a basic example and you may need to modify it to fit your specific use case. Additionally, you will need to implement the `ParticipentsController` and `ParticipentsRepository` classes to make this test file work.