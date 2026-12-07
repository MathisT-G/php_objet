<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private ?Utilisateur $creator;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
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
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function display(): void
    {
        echo "Ticket n°" . $this->id . " : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité : " . $this->priority . "\n";
        echo "État : " . $this->status . "\n";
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

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, ["basse", "normale", "haute", "critique"], true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }
        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = "ferme";
    }
}