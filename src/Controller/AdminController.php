<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/admin')]
class AdminController extends AbstractController
{
    #[Route('/users', name: 'api_admin_users', methods: ['GET'])]
    public function getUsers(): JsonResponse
    {
        return $this->json(['message' => 'Admin - List all users']);
    }
    #[Route('/api/admin/users/{id}', name: 'admin_delete_user', methods: ['DELETE'])]
public function deleteUser(int $id, EntityManagerInterface $em, UserRepository $userRepository): JsonResponse
{
    $user = $userRepository->find($id);

    if (!$user) {
        return $this->json(['error' => 'User not found'], 404);
    }

    $em->remove($user);
    $em->flush();

    return $this->json(['message' => 'User deleted successfully']);
}

    #[Route('/users/{id}/suspend', name: 'api_admin_suspend_user', methods: ['POST'])]
    public function suspendUser(int $id): JsonResponse
    {
        return $this->json(['message' => 'Admin - Suspended user ' . $id]);
    }

    #[Route('/reviews/moderate/{id}', name: 'api_admin_moderate_review', methods: ['DELETE'])]
    public function deleteReview(int $id): JsonResponse
    {
        return $this->json(['message' => 'Admin - Moderated review ' . $id]);
    }
}
