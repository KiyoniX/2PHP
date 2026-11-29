<?php


namespace App\Controller;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Livre;
use App\Form\LivreType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
class LivreController extends AbstractController
{
    #[Route('/livres', name: 'livre_index', methods: ['GET'])]
    public function index(LivreRepository $livreRepository): Response
    {
        $livres = $livreRepository->findAll();
        return $this->render('livre/index.html.twig', [
            'livres' => $livres]);
    }

    #[Route('/livres/nouveau', name: 'livre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $livre = new Livre();

        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($livre);
            $entityManager->flush();
            $this->addFlash('success', 'Livre créé.');
            return $this->redirectToRoute('livre_index');
        }
        return $this->render('livre/new.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/livres/{id}', name: 'livre_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, LivreRepository $livreRepository): Response
    {
        $livre = $livreRepository->find($id);
        if (!$livre) {
            throw $this->createNotFoundException('Livre introuvable.');
        } return $this->render('livre/show.html.twig', [
            'livre' => $livre
        ]);
    }

    #[Route('/livres/{id}/modifier', name: 'livre_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, LivreRepository $livreRepository, EntityManagerInterface $entityManager): Response
    {
        $livre = $livreRepository->find($id);
        if (!$livre) {
            throw $this->createNotFoundException('Livre introuvable.');
        }



        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Livre modifié.');
            return $this->redirectToRoute('livre_show', ['id' => $livre->getId()]);
        }


        return $this->render('livre/edit.html.twig', [
            'form' => $form,
            'livre' => $livre,
        ]);
    }

    #[Route('/livres/{id}/supprimer', name: 'livre_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, LivreRepository $livreRepository, EntityManagerInterface $entityManager): Response
    {
        $livre = $livreRepository->find($id);
        if (!$livre) {
            throw $this->createNotFoundException('Livre introuvable.');
        }
        if ($this->isCsrfTokenValid('supprimer' . $id, $request->request->get('_token'))) {
            $entityManager->remove($livre);
            $entityManager->flush();
            $this->addFlash('success', 'Livre supprimé.');
        }
        return $this->redirectToRoute('livre_index');
    }
}
