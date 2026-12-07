# Bilan du Jour 1

**1. Différence entre une classe et un objet ?**
Une classe est un modèle (un « plan ») qui décrit propriétés et méthodes. Un objet est une instance concrète de cette classe, créée avec `new`, avec ses propres valeurs.

**2. Pourquoi plusieurs objets à partir d'une même classe ?**
La classe ne contient que la structure. Chaque instanciation crée un objet indépendant, avec son propre état : modifier `$ticket1` ne change pas `$ticket2`.

**3. Rôle du constructeur ?**
Il est appelé automatiquement à la création et initialise l'objet dans un état cohérent (ici, il valide titre, priorité et état).

**4. À quoi servent les propriétés ?**
À stocker l'état de l'objet (titre, priorité, état…).

**5. Propriété vs méthode ?**
Une propriété est une donnée ; une méthode est un comportement (une fonction rattachée à la classe).

**6. Pourquoi des propriétés privées ?**
Pour empêcher toute modification directe depuis l'extérieur : on ne peut pas écrire `$ticket->priority = 'urgente++'`. C'est l'encapsulation.

**7. Rôle d'une méthode publique ?**
C'est l'interface de l'objet : le seul chemin autorisé pour lire ou modifier son état, avec contrôle des règles métier.

**8. Pourquoi contrôler les valeurs reçues ?**
Pour garantir qu'un objet reste toujours valide : sans contrôle, des valeurs incohérentes (priorité inconnue, titre vide) se propageraient dans l'application.

**9. Méthode d'instance vs méthode statique ?**
Une méthode d'instance agit sur un objet précis (`$this`). Une méthode statique appartient à la classe, s'appelle avec `::` (`EmailValidator::isValid()`) et ne dépend d'aucun objet.

**10. Pourquoi séparer `Ticket` du fichier qui exécute le scénario ?**
Pour réutiliser la classe dans plusieurs scripts, la tester isolément, et séparer le modèle (ce qu'est un ticket) de son usage (ce qu'on en fait). Ça facilite aussi la maintenance et le travail en équipe.
