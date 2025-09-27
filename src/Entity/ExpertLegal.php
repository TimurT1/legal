<?php

namespace App\Entity;

use App\Repository\ExpertLegalRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExpertLegalRepository::class)]
class ExpertLegal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    private ?string $mail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column]
    private ?bool $isExpert = null;

    #[ORM\Column(type: Types::ARRAY, nullable: true)]
    private ?array $location = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $attachmentZone = null;

    #[ORM\Column(length: 255)]
    private ?string $profile = null;

    // public function __construct(
    //         $name,
    //         $lastName,
    //         $mail,
    //         $phone,
    //         $isExpert,
    //         $location,
    //         $description,
    //         $photo,
    //         $attachmentZone, 
    //         $profile,
    //     )
    // {
    //         $this->name = $name;
    //         $this->lastName = $lastName;
    //         $this->mail = $mail;
    //         $this->phone = $phone;
    //         $this->isExpert = $isExpert;
    //         $this->location = $location;
    //         $this->description = $description;
    //         $this->photo = $photo;
    //         $this->attachmentZone = $attachmentZone;
    //         $this->profile = $profile;
    // }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(string $mail): static
    {
        $this->mail = $mail;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function isExpert(): ?bool
    {
        return $this->isExpert;
    }

    public function setIsExpert(bool $isExpert): static
    {
        $this->isExpert = $isExpert;

        return $this;
    }

    public function getLocation(): ?array
    {
        return $this->location;
    }

    public function setLocation(?array $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getAttachmentZone(): ?string
    {
        return $this->attachmentZone;
    }

    public function setAttachmentZone(?string $attachmentZone): static
    {
        $this->attachmentZone = $attachmentZone;

        return $this;
    }

    public function getProfile(): ?string
    {
        return $this->profile;
    }

    public function setProfile(string $profile): static
    {
        $this->profile = $profile;

        return $this;
    }
}
