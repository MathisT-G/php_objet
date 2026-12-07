# Bilan du Jour 1

1. Une classe est un modèle. Un objet est une instance de ce modèle, par exemple le ticket de l’imprimante.
2. On peut créer plusieurs objets avec `new Ticket(...)`. Ils ont les mêmes propriétés, mais chacun garde ses propres valeurs.
3. Le constructeur initialise un objet au moment de sa création.
4. Les propriétés gardent ses informations, comme le titre et la priorité.
5. Une propriété contient une information. Une méthode effectue une action, comme `close()`.
6. Une propriété privée ne peut pas être modifiée directement depuis l’extérieur de la classe.
7. Une méthode publique peut être appelée depuis l’extérieur, comme `changePriority()`.
8. Les contrôles empêchent d’enregistrer des valeurs incohérentes, par exemple une priorité `urgente++`.
9. Une méthode d’instance s’appelle sur un objet avec `->`. Une méthode statique s’appelle sur la classe avec `::`, sans créer d’objet.
10. Séparer la classe et le scénario permet de réutiliser `Ticket` dans la démo et dans les tests sans recopier la classe.