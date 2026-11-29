<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
#[Route('/api/livres')]
class ApiLivreController extends AbstractController
{
    private function livreVersTableau(Livre $livre): array
    {
        return [
            'id' => $livre->getId(),
            'titre' => $livre->getTitre(),
            'auteur' => $livre->getAuteur(),
            'annee' => $livre->getAnnee(),
            'resume' => $livre->getResume(),
            'categorie' => $livre->getCategorie()->getNom(),
        ];

    }
    #[Route('', name: 'api_livre_index', methods: ['GET'])]
    public function index(LivreRepository $livreRepository): JsonResponse
    {
        $resultat = [];

        foreach ($livreRepository->findAll() as $livre) {
            $resultat[] = $this->livreVersTableau($livre);
        }

        return $this->json($resultat);
    }

    #[Route('/{id}', name: 'api_livre_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, LivreRepository $livreRepository): JsonResponse
    {
        $livre = $livreRepository->find($id);
        if (!$livre) {
            return $this->json(['erreur' => 'Livre introuvable.'], 404);
        }

        return $this->json($this->livreVersTableau($livre), 200);
    }

    #[Route('/{id}', name: 'api_livre_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function delete(int $id, LivreRepository $livreRepository, EntityManagerInterface $entityManager): JsonResponse
    {

        $livre = $livreRepository->find($id);
        if (!$livre) {
            return $this->json(['erreur' => 'Livre introuvable.'], 404);
        }


        $entityManager->remove($livre);
        $entityManager->flush();

        return new JsonResponse(null, 204);
    }
}
