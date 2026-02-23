<?php

namespace App\Controller;

use App\Entity\Comment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CommentController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/comment/{id}/delete', name: 'app_comment_delete', methods: ['POST'])]
    public function delete(Comment $comment, EntityManagerInterface $entityManager): Response
    {
        //$user = $this->getUser();

        //--- Sécurité métier ---
   //      if (
   //         !$this->isGranted('ROLE_SUPER_ADMIN')
   //         && $comment->getUser() !== $user
   // ) {
   //         throw $this->createAccessDeniedException(
   //             'Vous ne pouvez supprimer que vos propres commentaires.'
   //        );
   //    }
   
   // --- Sécurité centralisée via le Voter
   // --- on  remplace toutes ces lignes par juste cette ligne qui veux dire la ^m choses ---- 
        $this->denyAccessUnlessGranted('COMMENT_DELETE', $comment);

    
        $entityManager->remove($comment);
        $entityManager->flush();

        $this->addFlash('success', 'Commentaire supprimé.');

        return $this->redirectToRoute('app_video_show', [
            'id' => $comment->getVideo()->getId()
        ]);
    }
}
//--- Le controller ne contient plus de logique métier
//--- La sécurité est centralisée dans le Voter
//--- Code lisible, maintenable, professionnel