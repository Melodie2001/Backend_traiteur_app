<?php

namespace App\Controller;

use App\Entity\QuoteRequest;
use App\Repository\MenuRepository;
use App\Repository\QuoteRequestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

#[Route('/api/client/quote-requests')]
class ClientQuoteRequestController extends AbstractController
{
    // 🔍 LISTE DES DEVIS DU CLIENT CONNECTÉ
    #[Route('', name: 'api_client_quote_requests_list', methods: ['GET'])]
    public function listQuotes(QuoteRequestRepository $repo): JsonResponse
    {
        $user = $this->getUser();

        $quotes = $repo->findBy([
            'client' => $user
        ]);

        return $this->json($quotes);
    }

    // ➕ CRÉER UN DEVIS
    #[Route('', name: 'api_client_quote_requests_create', methods: ['POST'])]
    public function createQuote(
        Request $request,
        EntityManagerInterface $em,
        MenuRepository $menuRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        // ❌ vérification données
        if (!isset($data['menuId']) || !isset($data['numberOfPersons'])) {
            return $this->json(['error' => 'Données manquantes'], 400);
        }

        // 🔍 récupérer menu
        $menu = $menuRepository->find($data['menuId']);

        if (!$menu) {
            return $this->json(['error' => 'Menu non trouvé'], 404);
        }

        // 🔥 vérification min / max
        if ($data['numberOfPersons'] < $menu->getMinPersons()) {
            return $this->json(['error' => 'Nombre de personnes trop faible'], 400);
        }

        if ($menu->getMaxPersons() && $data['numberOfPersons'] > $menu->getMaxPersons()) {
            return $this->json(['error' => 'Nombre de personnes trop élevé'], 400);
        }

        // 💰 calcul prix
        $totalPrice = $menu->getPricePerPerson() * $data['numberOfPersons'];

        // ✅ création devis
        $quote = new QuoteRequest();

        $quote->setClient($this->getUser());
        $quote->setMenu($menu);

        // 🔥 LIGNE IMPORTANTE
        $quote->setTraiteur($menu->getTraiteur());

        $quote->setNumberOfPersons($data['numberOfPersons']);
        $quote->setTotalPrice($totalPrice);
        $quote->setStatus('pending');
        $quote->setUpdatedAt(new \DateTimeImmutable());

        $em->persist($quote);
        $em->flush();

        return $this->json([
            'message' => 'Devis créé avec succès',
            'totalPrice' => $totalPrice
        ], 201);
    }

    // 🔍 VOIR UN DEVIS
    #[Route('/{id}', name: 'api_client_quote_requests_view', methods: ['GET'])]
    public function viewQuote(int $id, QuoteRequestRepository $repo): JsonResponse
    {
        $quote = $repo->find($id);

        if (!$quote) {
            return $this->json(['error' => 'Devis non trouvé'], 404);
        }

        // 🔐 sécurité
        if ($quote->getClient() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        return $this->json($quote);
    }
}