<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RoomsController extends AbstractController
{
    #[Route('/rooms', name: 'app_rooms', methods: ['GET'])]
    #[Route('/Rooms', name: 'app_rooms_legacy_case', methods: ['GET'])]
    public function index(Connection $connection): Response
    {
        // The existing room table still uses the original schema names.
        // Map them to the names expected by the rooms template until the
        // room entity and database schema are migrated together.
        $rooms = $connection->fetchAllAssociative(
            'SELECT id, name, type, status AS statut, capacity AS ability,
                    price_per_hour AS pricePerHour, image, location
             FROM room
             ORDER BY id'
        );

        foreach ($rooms as &$room) {
            $room['callNumber'] = null;
            $room['space'] = null;

            $name = strtolower($room['name']);
            $type = strtolower($room['type']);
            $room['image'] = match (true) {
                str_contains($name, 'executive suite') => 'Executive_Suite.jpg',
                str_contains($name, 'private executive') => 'Private_Executive_Office.jpg',
                str_contains($type, 'conference'), str_contains($type, 'boardroom') => 'conference_room.jpg',
                str_contains($type, 'meeting'), str_contains($type, 'office') => 'meeting_room.jpg',
                str_contains($type, 'business lounge') => 'discover_2.jpg',
                default => 'meeting_room.jpg',
            };
        }
        unset($room);

        return $this->render('rooms/index.html.twig', [
            'controller_name' => 'RoomsController',
            'rooms' => $rooms,
        ]);
    }
}
