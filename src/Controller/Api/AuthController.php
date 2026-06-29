<?php

namespace App\Controller\Api;

use App\Entity\PharmacyProfile;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AuthController extends AbstractController
{
    #[Route('/api/auth/register', name: 'api_auth_register', methods: ['POST'])]
    public function register(
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {
        $payload = json_decode($request->getContent(), true) ?? [];

        $role = $payload['role'] ?? 'cliente';
        $email = mb_strtolower(trim((string) ($payload['email'] ?? '')));
        $name = trim((string) ($payload['name'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if (!in_array($role, ['cliente', 'farmacia'], true) || $email === '' || $name === '' || $password === '') {
            return $this->json([
                'ok' => false,
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Datos de registro invalidos',
                    'details' => [],
                ],
            ], 400);
        }

        if ($userRepository->findByEmail($email)) {
            return $this->json([
                'ok' => false,
                'error' => [
                    'code' => 'EMAIL_IN_USE',
                    'message' => 'El email ya esta registrado',
                    'details' => [],
                ],
            ], 409);
        }

        $user = (new User())
            ->setEmail($email)
            ->setName($name)
            ->setPhone($payload['phone'] ?? null)
            ->setAppRole($role);

        $user->setPassword($passwordHasher->hashPassword($user, $password));

        if ($role === 'farmacia') {
            $pharmacyName = trim((string) ($payload['pharmacyName'] ?? ''));
            $managerName = trim((string) ($payload['managerName'] ?? ''));

            if ($pharmacyName === '' || $managerName === '') {
                return $this->json([
                    'ok' => false,
                    'error' => [
                        'code' => 'VALIDATION_ERROR',
                        'message' => 'pharmacyName y managerName son obligatorios para farmacias',
                        'details' => [],
                    ],
                ], 400);
            }

            $profile = (new PharmacyProfile())
                ->setUser($user)
                ->setPharmacyName($pharmacyName)
                ->setManagerName($managerName);

            $user->setPharmacyProfile($profile);
            $entityManager->persist($profile);
        }

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json([
            'ok' => true,
            'message' => 'Registro completado',
            'data' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'name' => $user->getName(),
                'role' => $user->getAppRole(),
            ],
        ], 201);
    }

    #[Route('/api/auth/me', name: 'api_auth_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'ok' => false,
                'error' => [
                    'code' => 'UNAUTHORIZED',
                    'message' => 'No autenticado',
                    'details' => [],
                ],
            ], 401);
        }

        return $this->json([
            'ok' => true,
            'message' => 'Perfil obtenido',
            'data' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'name' => $user->getName(),
                'role' => $user->getAppRole(),
            ],
        ]);
    }
}
