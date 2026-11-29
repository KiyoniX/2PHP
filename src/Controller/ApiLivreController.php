<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CategorieRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;

use Symfony\Component\HttpFoundation\Request;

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

    #[Route('', name: 'api_livre_create', methods: ['POST'])]
    public function create(Request $request, CategorieRepository $categorieRepository, ValidatorInterface $validator, EntityManagerInterface $entityManager): JsonResponse
    {
        $donnees = json_decode($request->getContent(), true);
        if (!is_array($donnees)) {
            return $this->json(['erreur' => 'JSON invalide.'], 400);
        }

        $livre = new Livre();
        $this->remplirLivre($livre, $donnees, $categorieRepository);

        $erreurs = $this->listeErreurs($livre, $validator);
        if ($erreurs) {
            return $this->json(['erreurs' => $erreurs], 400);
        }

        $entityManager->persist($livre);
        $entityManager->flush();
        return $this->json($this->livreVersTableau($livre), 201);
    }

    #[Route('/{id}', name: 'api_livre_update', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(int $id, Request $request, LivreRepository $livreRepository, CategorieRepository $categorieRepository, ValidatorInterface $validator, EntityManagerInterface $entityManager): JsonResponse
    {
        $livre = $livreRepository->find($id);
        if (!$livre) {
            return $this->json(['erreur' => 'Livre introuvable.'], 404);
        }

        $donnees = json_decode($request->getContent(), true);
        if (!is_array($donnees)) {
            return $this->json(['erreur' => 'JSON invalide.'], 400);
        }

        $this->remplirLivre($livre, $donnees, $categorieRepository);

        $erreurs = $this->listeErreurs($livre, $validator);
        if ($erreurs) {
            return $this->json(['erreurs' => $erreurs], 400);
        }


        $entityManager->flush();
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

    private function remplirLivre(Livre $livre, array $donnees, CategorieRepository $categorieRepository): void
    {
        $titre = $donnees['titre'] ?? null;
        $auteur = $donnees['auteur'] ?? null;
        $annee = $donnees['annee'] ?? null;
        $resume = $donnees['resume'] ?? null;
        $idCategorie = $donnees['categorie'] ?? null;

        $livre->setTitre(is_string($titre) ? $titre : null);
        $livre->setAuteur(is_string($auteur) ? $auteur : null);
        $livre->setAnnee(is_int($annee) ? $annee : null);
        $livre->setResume(is_string($resume) ? $resume : null);
        $livre->setCategorie(is_int($idCategorie) ? $categorieRepository->find($idCategorie) : null);
    }


    private function listeErreurs(Livre $livre, ValidatorInterface $validator): array
    {
        $erreurs = [];
        foreach ($validator->validate($livre) as $erreur) {
            $erreurs[$erreur->getPropertyPath()] = $erreur->getMessage();
        }return $erreurs;
    }
}


