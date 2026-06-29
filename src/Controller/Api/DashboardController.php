<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Repository\MedicationRepository;
use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/api/client/stats', name: 'api_client_stats', methods: ['GET'])]
    public function clientStats(ReservationRepository $reservationRepository): JsonResponse
    {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user || $user->getAppRole() !== 'cliente') {
            return $this->json([
                'ok' => false,
                'error' => [
                    'code' => 'FORBIDDEN',
                    'message' => 'Solo clientes',
                    'details' => [],
                ],
            ], 403);
        }

        $total = $reservationRepository->count(['client' => $user]);

        return $this->json([
            'ok' => true,
            'message' => 'Estadisticas de cliente',
            'data' => [
                'totalReservations' => $total,
            ],
        ]);
    }

    #[Route('/api/pharmacy/stats', name: 'api_pharmacy_stats', methods: ['GET'])]
    public function pharmacyStats(MedicationRepository $medicationRepository): JsonResponse
    {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user || $user->getAppRole() !== 'farmacia') {
            return $this->json([
                'ok' => false,
                'error' => [
                    'code' => 'FORBIDDEN',
                    'message' => 'Solo farmacias',
                    'details' => [],
                ],
            ], 403);
        }

        $total = $medicationRepository->count(['pharmacy' => $user, 'isDeleted' => false]);

        return $this->json([
            'ok' => true,
            'message' => 'Estadisticas de farmacia',
            'data' => [
                'totalMedications' => $total,
            ],
        ]);
    }
}
