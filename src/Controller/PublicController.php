<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/public')]
class PublicController extends AbstractController
{
    #[Route('/traiteurs', name: 'api_public_traiteurs', methods: ['GET'])]
    public function getTraiteurs(): JsonResponse
    {
        return $this->json(['message' => 'List of active traiteurs']);
    }

    #[Route('/traiteurs/{id}/menus', name: 'api_public_traiteur_menus', methods: ['GET'])]
    public function getTraiteurMenus(int $id): JsonResponse
    {
        return $this->json(['message' => 'Menus for traiteur ' . $id]);
    }

    #[Route('/reviews/traiteur/{id}', name: 'api_public_traiteur_reviews', methods: ['GET'])]
    public function getTraiteurReviews(int $id): JsonResponse
    {
        return $this->json(['message' => 'Reviews for traiteur ' . $id]);
    }
}
