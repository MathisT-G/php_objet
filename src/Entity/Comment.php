<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private string $message;
    private Ticket $ticket;

    public function __construct(string $message, Ticket $ticket)
    {
        $this->message = $message;
        $this->ticket = $ticket;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a été ajouté au ticket #' . $this->ticket->getId() . '.';
    }
}
