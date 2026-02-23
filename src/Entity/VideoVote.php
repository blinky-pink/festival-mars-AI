<?php

namespace App\Entity;

use App\Repository\VideoVoteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User;
use App\Entity\Video;

// Relation : une vidéo peut recevoir plusieurs votes

#[ORM\Entity(repositoryClass: VideoVoteRepository::class)]
class VideoVote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    //--- 1 = like, -1 = dislike ---
    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $value = null;

    //--- Utilisateur ayant voté ---
    #[ORM\ManyToOne(inversedBy: 'videoVotes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    //--- Vidéo concernée ---
    #[ORM\ManyToOne(inversedBy: 'videoVotes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Video $video = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function setValue(int $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function setVideo(Video $video): self
    {
        $this->video = $video;
        return $this;
    }
}