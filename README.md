# helpdesk - jour 2

Helpdesk est un projet de gestion de tickets informatiques dans le terminal, sans base de données. Le code a été testé avec PHP 8.4.27.

Au jour 2, un ticket peut avoir un créateur, être affecté à un technicien et recevoir plusieurs commentaires. `Client` et `Technician` héritent de la classe abstraite `User`. Le ticket et le commentaire implémentent `NotifiableInterface`, donc une même fonction peut afficher leurs messages de notification.

## lancement

Depuis le dossier du projet :

```sh
php index.php
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
```

## test du code

```sh
php -d zend.assertions=1 -d assert.exception=1 tests/TicketTest.php
php -d zend.assertions=1 -d assert.exception=1 tests/UserTest.php
php -d zend.assertions=1 -d assert.exception=1 tests/NotificationTest.php
```

Les tests vérifient les relations, l’héritage et les notifications. Les tests du jour 1 restent dans `tests/`.

Le point à gérer était de garder les scripts du jour 1 utilisables. Le créateur d’un ticket reste donc facultatif et l’ancien fichier `src/Ticket.php` charge la classe depuis `src/Entity/Ticket.php`. Les fichiers sont chargés avec `require_once`.

Le [schéma des relations](docs/relations-objets.md) et le [bilan du jour 2](docs/bilan-jour-2.md) sont dans `docs/`.
