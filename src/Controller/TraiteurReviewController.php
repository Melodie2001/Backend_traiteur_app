<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/traiteur/reviews')]
class TraiteurReviewController extends AbstractController
{
    #[Route('', name: 'api_traiteur_reviews_list', methods: ['GET'])]
    public function listReviews(): JsonResponse
    {
        return $this->json(['message' => 'Traiteur - list received reviews']);
    }
}
