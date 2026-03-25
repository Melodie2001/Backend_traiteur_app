<?php

namespace App\Controller;

use App\Repository\QuoteRequestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

#[Route('/api/traiteur/quote-requests')]
class TraiteurQuoteRequestController extends AbstractController
{
    // 🔍 LISTE DES DEVIS REÇUS PAR LE TRAITEUR
    #[Route('', name: 'api_traiteur_quote_requests_list', methods: ['GET'])]
    public function listQuotes(QuoteRequestRepository $repo): JsonResponse
    {
        $quotes = $repo->findBy([
            'traiteur' => $this->getUser()
        ]);

        return $this->json($quotes);
    }

    // 🔥 RÉPONDRE À UN DEVIS (ACCEPTER / REFUSER)
    #[Route('/{id}/respond', name: 'api_traiteur_quote_requests_respond', methods: ['POST'])]
    public function respondToQuote(
        int $id,
        Request $request,
        QuoteRequestRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {
        // 🔍 récupérer le devis
        $quote = $repo->find($id);

        if (!$quote) {
            return $this->json(['error' => 'Devis non trouvé'], 404);
        }

        // 🔐 sécurité : vérifier que c’est le bon traiteur
        if ($quote->getTraiteur() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        // 📦 récupérer données
        $data = json_decode($request->getContent(), true);

        if (!isset($data['status'])) {
            return $this->json(['error' => 'Status manquant'], 400);
        }

        if (!in_array($data['status'], ['accepted', 'refused'])) {
            return $this->json(['error' => 'Status invalide'], 400);
        }

        // 🔥 mise à jour du devis
        $quote->setStatus($data['status']);
        $quote->setUpdatedAt(new \DateTimeImmutable());

        $em->flush();

        // 🧠 notification simulée
        $notification = "Votre devis a été " . ($data['status'] === 'accepted' ? "accepté" : "refusé");

        // 📤 réponse enrichie
        return $this->json([
            'message' => 'Devis mis à jour avec succès',
            'status' => $data['status'],
            'clientEmail' => $quote->getClient()->getEmail(),
            'menu' => $quote->getMenu()->getTitle(),
            'numberOfPersons' => $quote->getNumberOfPersons(),
            'totalPrice' => $quote->getTotalPrice(),
            'notification' => $notification,
            'updatedAt' => $quote->getUpdatedAt()
        ]);
    }
}