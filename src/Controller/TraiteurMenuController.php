<?php

namespace App\Controller;

use App\Entity\Menu;
use App\Repository\MenuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/traiteur/menus')]
class TraiteurMenuController extends AbstractController
{
    // 🔍 LISTE DES MENUS DU TRAITEUR CONNECTÉ
    #[Route('', name: 'api_traiteur_menus_list', methods: ['GET'])]
    public function listMenus(MenuRepository $menuRepository): JsonResponse
    {
        $user = $this->getUser();

        $menus = $menuRepository->findBy([
            'traiteur' => $user
        ]);

        return $this->json($menus);
    }

    // ➕ CRÉER UN MENU
    #[Route('', name: 'api_traiteur_menus_create', methods: ['POST'])]
    public function createMenu(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (
            !isset($data['title']) ||
            !isset($data['pricePerPerson']) ||
            !isset($data['minPersons'])
        ) {
            return $this->json(['error' => 'Données manquantes'], 400);
        }

        $menu = new Menu();

        $menu->setTitle($data['title']);
        $menu->setDescription($data['description'] ?? null);
        $menu->setPricePerPerson($data['pricePerPerson']);
        $menu->setMinPersons($data['minPersons']);
        $menu->setMaxPersons($data['maxPersons'] ?? null);

        // 🔥 TRÈS IMPORTANT
        $menu->setTraiteur($this->getUser());

        $menu->setUpdatedAt(new \DateTimeImmutable());

        $em->persist($menu);
        $em->flush();

        return $this->json([
            'message' => 'Menu créé avec succès'
        ], 201);
    }

    // ✏️ MODIFIER UN MENU
    #[Route('/{id}', name: 'api_traiteur_menus_update', methods: ['PUT'])]
    public function updateMenu(int $id, Request $request, MenuRepository $menuRepository, EntityManagerInterface $em): JsonResponse
    {
        $menu = $menuRepository->find($id);

        if (!$menu) {
            return $this->json(['error' => 'Menu non trouvé'], 404);
        }

        // 🔐 sécurité : vérifier propriétaire
        if ($menu->getTraiteur() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['title'])) {
            $menu->setTitle($data['title']);
        }

        if (isset($data['description'])) {
            $menu->setDescription($data['description']);
        }

        if (isset($data['pricePerPerson'])) {
            $menu->setPricePerPerson($data['pricePerPerson']);
        }

        if (isset($data['minPersons'])) {
            $menu->setMinPersons($data['minPersons']);
        }

        if (isset($data['maxPersons'])) {
            $menu->setMaxPersons($data['maxPersons']);
        }

        $menu->setUpdatedAt(new \DateTimeImmutable());

        $em->flush();

        return $this->json([
            'message' => 'Menu mis à jour'
        ]);
    }

    // ❌ SUPPRIMER UN MENU
    #[Route('/{id}', name: 'api_traiteur_menus_delete', methods: ['DELETE'])]
    public function deleteMenu(int $id, MenuRepository $menuRepository, EntityManagerInterface $em): JsonResponse
    {
        $menu = $menuRepository->find($id);

        if (!$menu) {
            return $this->json(['error' => 'Menu non trouvé'], 404);
        }

        // 🔐 sécurité
        if ($menu->getTraiteur() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], 403);
        }

        $em->remove($menu);
        $em->flush();

        return $this->json([
            'message' => 'Menu supprimé'
        ]);
    }
}