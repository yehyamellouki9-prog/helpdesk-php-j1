# Bilan du Jour 2

**1. Association, composition, héritage : quelle différence ?**
- *Association* : un objet en utilise un autre qui vit indépendamment (un ticket → son technicien).
- *Composition* : un objet possède des parties qui n'ont pas de sens sans lui (un ticket et ses commentaires).
- *Héritage* : une classe « est une » version spécialisée d'une autre (`Client` est un `User`).

**2. Pourquoi `User` est-elle abstraite ?**
Parce qu'un utilisateur « générique » n'existe pas dans le métier : il est soit client, soit technicien. L'abstraction interdit `new User(...)` et impose à chaque enfant de définir `getRole()`.

**3. Rôle de `parent::__construct()` ?**
Il exécute le constructeur de la classe mère pour initialiser la partie commune (id, nom, e-mail validé). Sans lui, le technicien aurait un nom et un e-mail non initialisés.

**4. Différence entre une interface et une classe abstraite ?**
Une interface décrit uniquement un contrat (des méthodes à fournir), sans état. Une classe abstraite peut contenir des propriétés et du code partagé. Une classe n'hérite que d'une classe, mais peut implémenter plusieurs interfaces (`Ticket` en implémente deux).

**5. Qu'est-ce que le polymorphisme ici ?**
`displayNotification(NotifiableInterface $item)` accepte un `Ticket`, un `Comment` ou toute future classe notifiable, sans `instanceof` : chaque objet fournit son propre message.

**6. Pourquoi une classe `final` ?**
`TicketReferenceGenerator` définit une règle précise (`TICKET-00015`) qu'aucune sous-classe ne doit pouvoir altérer. `final` interdit l'héritage ; sur une méthode (`ReferenceFormatter::format()`), il interdit seulement sa redéfinition.

**7. Pourquoi `NotificationService` reçoit-il une interface ?**
Pour être indépendant du canal : e-mail, application ou SMS s'échangent sans modifier le service (principe ouvert/fermé et injection de dépendance).
