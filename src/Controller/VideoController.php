<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Form\CommentType;
use App\Entity\Video;
use App\Form\VideoType;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


    #[Route('/video')]
    final class VideoController extends AbstractController
    {
        #[Route('', name: 'app_video_index', methods: ['GET'])]
        public function index(VideoRepository $videoRepository): Response
        {
            return $this->render('video/index.html.twig', [
                'videos' => $videoRepository->findAll(),
            ]);
        }


    //--- ADMIN minimum requis ---
    
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/new', name: 'app_video_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $entityManager
    ): Response
    {
        $video = new Video();
        $form = $this->createForm(VideoType::class, $video);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            //--- On lie la vidéo au user connecté ---
            
            $video->setUser($this->getUser());

            $entityManager->persist($video);
            $entityManager->flush();

            return $this->redirectToRoute('app_video_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('video/new.html.twig', [
            'video' => $video,
            'form' => $form,
        ]);
    }

    //--- Accessible à tous ---
    
    #[Route('/{id}', name: 'app_video_show', methods: ['GET','POST'])]
    public function show(
        Video $video,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response
{
   
    $comment = new Comment();

    dump($comment);
    
    $form = $this->createForm(CommentType::class, $comment);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $comment->setUser($this->getUser());
        $comment->setVideo($video);

        $entityManager->persist($comment);
        $entityManager->flush();

        return $this->redirectToRoute('app_video_show', [
            'id' => $video->getId()
        ]);
    }

    return $this->render('video/show.html.twig', [
        'video' => $video,
        'commentForm' => $form->createView()
    ]);
}


    //--- ADMIN minimum requis ---
    
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/edit', name: 'app_video_edit', methods: ['GET', 'POST'])]
    
    public function edit(
        Request $request, 
        Video $video, 
        EntityManagerInterface $entityManager
    ): Response
    {
        $user = $this->getUser();
        
        //--- Règle métier ---
        if (
            !$this->isGranted('ROLE_SUPER_ADMIN')
            && $video->getUser() !== $user
        ) {
            throw $this->createAccessDeniedException(
                'Vous ne pouvez modifier que vos propres vidéos.'
            );
        }
        
        $form = $this->createForm(VideoType::class, $video);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_video_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('video/edit.html.twig', [
            'video' => $video,
            'form' => $form,
        ]);
    }

    //--- ADMIN minimum requis ---
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}/delete', name: 'app_video_delete', methods: ['POST'])]
    public function delete(
        Request $request, 
        Video $video, 
        EntityManagerInterface $entityManager
    ): Response
    {
        $user = $this->getUser();

        if (
            !$this->isGranted('ROLE_SUPER_ADMIN')
            && $video->getUser() !== $user
        ) {
            throw $this->createAccessDeniedException(
                'Vous ne pouvez supprimer que vos propres vidéos.'
            );
        }
    
        if ($this->isCsrfTokenValid('delete'.$video->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($video);
            $entityManager->flush();
            
            //--- Message de confirmation ---
            $this->addFlash('success', 'La vidéo a été supprimée avec succès.');
        }

        return $this->redirectToRoute('app_video_index', [], Response::HTTP_SEE_OTHER);
    }
}