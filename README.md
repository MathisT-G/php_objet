# helpdesk - jour 1

Ce projet sert à gérer des tickets informatiques dans le terminal. On peut créer un ticket, modifier son titre ou sa priorité, puis le fermer quand le problème est réglé. Chaque ticket a une date de création automatique et un identifiant qui ne change pas.

Pour lancer le projet, il faut PHP 8.4. Depuis le dossier du projet, taper `php index.php`. Ça affiche trois tickets avant et après les modifications.

## test du code

`php tests/test-ticket.php` vérifie les modifications, la fermeture d’un ticket et le refus des valeurs invalides. Les fichiers `test-ticket-date.php`, `test-priority.php` et `test-ticket-id.php` dans le dossier `tests` vérifient les défis avancés.

L’installation avec Homebrew prenait du temps, donc j’ai utilisé PHP 8.4.27 qui était déjà installé avec MAMP sur mon Mac.
