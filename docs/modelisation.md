# Modélisation du Helpdesk

| Objet | Propriétés | Comportements |
| --- | --- | --- |
| Ticket | Identifiant, titre, description, priorité, état, date de création | Afficher ses informations, changer son titre, changer sa priorité, se fermer |
| Utilisateur | Identifiant, nom, prénom, e-mail | Afficher ses informations, modifier son e-mail |

## Diagramme de classes

```text
Ticket                                 Utilisateur
- id (readonly), title, description               + id, firstName, lastName, email
- priority, status, creator, createdAt            + getFullName()
+ display(), changeTitle()
+ changePriority(), close()

Ticket ── creator (0 ou 1) ──> Utilisateur
```

Le scénario de démonstration associe chaque ticket à un créateur. Le constructeur
accepte aussi les tickets sans créateur, comme dans les premiers tests du TP.
