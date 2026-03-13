<?php

namespace App\Controller;

use App\Entity\Video;
use App\Entity\VideoVote;
use App\Repository\VideoVoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class VideoVoteController extends AbstractController
{
    #[Route(
        '/video/{id}/vote/{value}', 
        name: 'app_video_vote', 
        requirements: ['value' => '1|-1'], 
        methods: ['POST']
    )]
    public function vote(
        Video $video,
        int $value,
        VideoVoteRepository $videoVoteRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $user = $this->getUser();

        // --- Vérifie si l'utilisateur a déjà voté ---
        $existingVote = $videoVoteRepository->findOneByUserAndVideo($user, $video);

        if ($existingVote) {

            // même vote → suppression (toggle)
            if ($existingVote->getValue() === $value) {

                $entityManager->remove($existingVote);
                $this->addFlash('info', 'Vote retiré.');

            } else {

                // vote différent → mise à jour
                $existingVote->setValue($value);
                $this->addFlash('success', 'Vote mis à jour.');

            }

        } else {

            // nouveau vote
            $vote = new VideoVote();
            $vote->setUser($user);
            $vote->setVideo($video);
            $vote->setValue($value);

            $entityManager->persist($vote);
            $this->addFlash('success', 'Vote enregistré.');
        }

        $entityManager->flush();

        return $this->redirectToRoute('app_video_show', [
            'id' => $video->getId()
        ]);
    }
}