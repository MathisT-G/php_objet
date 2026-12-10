Pour le jour 2 j’ai repris le projet du jour 1 sur une nouvelle branche. J’ai d’abord fait les liens entre les objets : le ticket garde son créateur et il peut être attribué à un technicien et peut avoir plusieurs commentaires. J’ai fait une première démo pour vérifier qu’on retrouvait bien toute ce qu'il fallait

Ensuite, j’ai créé une classe commune pour les utilisateurs. Le client et le technicien reprennent les mêmes infos de base comme le nom et l’adresse mail sauf que chacun a son rôle. Le technicien a aussi une spécialité.

Après cela  j’ai ajouté les notifications. Un ticket affiche un message avec son titre et son état, alors qu’un commentaire indique a quel ticket il a été ajouté. Les deux messages sont affichés par la même fonction.

J’ai utilisé PHP 8.4.27 pour faire tourner le projet dans le terminal. Pour voir le résultat, on se place dans le dossier du projet et on lance avec PHP les trois démos du dossier examples. J’ai aussi vérifié les relations et l’héritage  avec les fichiers du dossier tests et en activant les assertions pour que PHP signale si un résultat n’est pas bon
