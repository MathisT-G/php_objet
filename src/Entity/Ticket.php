<?php

require_once __DIR__ . "/../Priority.php";
require_once __DIR__ . "/../Contract/NotifiableInterface.php";

class Ticket implements NotifiableInterface
{
    private readonly int $id;
    private string $title;
    private string $description;
    private Priority $priority;
    private DateTimeImmutable $createdAt;
    private string $status;
    private ?Utilisateur $creator;
    private ?Utilisateur $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        Priority $priority,
        string $status,
        ?Utilisateur $creator = null
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->changeTitle($title);
        $this->changePriority($priority);

        if (!in_array($status, ["ouvert", "en_cours", "ferme"], true)) {
            throw new InvalidArgumentException("État invalide.");
        }
        $this->status = $status;
        $this->creator = $creator;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCreator(): ?Utilisateur
    {
        return $this->creator;
    }

    public function assignTo(Utilisateur $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Utilisateur
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): Priority
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format("d/m/Y H:i");
    }

    public function getNotificationMessage(): string
    {
        return "Le ticket #" . $this->getId() . " \"" . $this->getTitle()
            . "\" est actuellement " . $this->getStatus() . ".";
    }

    public function display(): void
    {
        echo "Ticket n°" . $this->id . " : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité : " . $this->priority->getValue() . "\n";
        echo "État : " . $this->status . "\n";
        echo "Créé le : " . $this->getFormattedCreationDate() . "\n";
        if ($this->creator !== null) {
            echo "Créateur : " . $this->creator->getFullName() . "\n";
        }
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === "") {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }
        $this->title = $newTitle;
    }

    public function changePriority(Priority $priority): void
    {
        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }
}
