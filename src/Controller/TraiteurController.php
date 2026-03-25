<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/traiteur/profile')]
class TraiteurController extends AbstractController
{
    #[Route('', name: 'api_traiteur_profile_get', methods: ['GET'])]
    public function getProfile(): JsonResponse
    {
        return $this->json(['message' => 'Traiteur - get my profile']);
    }

    #[Route('', name: 'api_traiteur_profile_update', methods: ['PUT'])]
    public function updateProfile(): JsonResponse
    {
        return $this->json(['message' => 'Traiteur - update my profile']);
    }
}
