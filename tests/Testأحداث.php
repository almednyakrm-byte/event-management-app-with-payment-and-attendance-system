<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أحداثController;
use App\Repository\أحداثRepository;
use App\Entity\أحداث;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testأحداث extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(أحداثRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new أحداثController($this->repository, $this->entityManager);
    }

    public function testGetEvents()
    {
        $expectedResponse = new JsonResponse(['events' => ['event1', 'event2']]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn(['event1', 'event2']);
        $response = $this->controller->getEvents();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateEvent()
    {
        $event = new أحداث();
        $event->setName('Event 1');
        $event->setDescription('This is event 1');
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($event);
        $this->entityManager->expects($this->once())
            ->method('flush');
        $request = new Request([], [], ['json' => ['name' => 'Event 1', 'description' => 'This is event 1']]);
        $response = $this->controller->createEvent($request);
        $this->assertEquals(new JsonResponse(['message' => 'Event created successfully']), $response);
    }

    public function testUpdateEvent()
    {
        $event = new أحداث();
        $event->setName('Event 1');
        $event->setDescription('This is event 1');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($event);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($event);
        $this->entityManager->expects($this->once())
            ->method('flush');
        $request = new Request([], [], ['json' => ['name' => 'Event 1', 'description' => 'This is updated event 1']]);
        $response = $this->controller->updateEvent(1, $request);
        $this->assertEquals(new JsonResponse(['message' => 'Event updated successfully']), $response);
    }

    public function testDeleteEvent()
    {
        $event = new أحداث();
        $event->setName('Event 1');
        $event->setDescription('This is event 1');
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($event);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($event);
        $this->entityManager->expects($this->once())
            ->method('flush');
        $response = $this->controller->deleteEvent(1);
        $this->assertEquals(new JsonResponse(['message' => 'Event deleted successfully']), $response);
    }
}



// App\Controller\أحداثController.php

namespace App\Controller;

use App\Repository\أحداثRepository;
use App\Entity\أحداث;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class أحداثController
{
    private $repository;
    private $entityManager;

    public function __construct(أحداثRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getEvents()
    {
        $events = $this->repository->findAll();
        return new JsonResponse(['events' => $events]);
    }

    public function createEvent(Request $request)
    {
        $event = new أحداث();
        $event->setName($request->request->get('name'));
        $event->setDescription($request->request->get('description'));
        $this->entityManager->persist($event);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Event created successfully']);
    }

    public function updateEvent($id, Request $request)
    {
        $event = $this->repository->find($id);
        $event->setName($request->request->get('name'));
        $event->setDescription($request->request->get('description'));
        $this->entityManager->persist($event);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Event updated successfully']);
    }

    public function deleteEvent($id)
    {
        $event = $this->repository->find($id);
        $this->entityManager->remove($event);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Event deleted successfully']);
    }
}