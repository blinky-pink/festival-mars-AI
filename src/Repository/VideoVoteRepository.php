<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\Video;
use App\Entity\VideoVote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

// Méthode utilisée pour garantir un vote unique par utilisateur

class VideoVoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VideoVote::class);
    }
//--- empêche le multi-like ---
    public function findOneByUserAndVideo(User $user, Video $video): ?VideoVote
    {
        return $this->createQueryBuilder('vv')
            ->andWhere('vv.user = :user')
            ->andWhere('vv.video = :video')
            ->setParameter('user', $user)
            ->setParameter('video', $video)
            ->getQuery()
            ->getOneOrNullResult();
    }
}