<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/client/reviews')]
class ClientReviewController extends AbstractController
{
    #[Route('', name: 'api_client_reviews_list', methods: ['GET'])]
    public function listReviews(): JsonResponse
    {
        return $this->json(['message' => 'Client - list my left reviews']);
    }

    #[Route('/traiteur/{id}', name: 'api_client_reviews_create', methods: ['POST'])]
    public function createReview(int $id): JsonResponse
    {
        return $this->json(['message' => 'Client - leave review for traiteur ' . $id]);
    }
}
