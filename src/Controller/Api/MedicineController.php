<?php

namespace App\Controller\Api;

use App\Repository\MedicationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class MedicineController extends AbstractController
{
    #[Route('/api/medicines', name: 'api_medicines_list', methods: ['GET'])]
    public function list(Request $request, MedicationRepository $medicationRepository): JsonResponse
    {
        $search = $request->query->get('search');
        $rows = $medicationRepository->findVisibleBySearch($search ? (string) $search : null, 50);

        $items = array_map(static function ($item) {
            return [
                'id' => $item->getId(),
                'name' => $item->getName(),
                'lab' => $item->getLab(),
                'price' => (float) $item->getPrice(),
                'stock' => $item->getStock(),
                'status' => $item->getStatus(),
                'requiresPrescription' => $item->isRequiresPrescription(),
            ];
        }, $rows);

        return $this->json([
            'ok' => true,
            'message' => 'Medicamentos obtenidos',
            'data' => [
                'items' => $items,
                'count' => count($items),
            ],
        ]);
    }
}
