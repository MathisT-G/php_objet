# relations entre objets

- `User` contient les informations communes aux utilisateurs. `Client` et `Technician` héritent de cette classe.
- `Ticket` conserve son créateur et, si le ticket est affecté, son technicien. Il contient une liste de commentaires.
- `Comment` contient un message et connaît le ticket auquel il est lié.

```text
Client et Technician héritent de User
Ticket  -> User        : créateur (0 ou 1)
Ticket  -> Technician  : technicien affecté (0 ou 1)
Ticket  -> Comment     : commentaires (0 ou plusieurs)
Comment -> Ticket      : ticket concerné (1)

Ticket et Comment implémentent NotifiableInterface
```

Le créateur reste facultatif pour que les exemples du jour 1 qui créent un ticket sans utilisateur fonctionnent encore.
