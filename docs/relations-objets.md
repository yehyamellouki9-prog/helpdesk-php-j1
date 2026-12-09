# Relations entre objets – Helpdesk (Jour 2)

## Diagramme de classes

```mermaid
classDiagram
    class NotifiableInterface {
        <<interface>>
        +getNotificationMessage() string
    }
    class AssignableInterface {
        <<interface>>
        +assignTo(User user) void
        +getAssignee() User
    }
    class NotificationChannelInterface {
        <<interface>>
        +send(string recipient, string message) void
    }
    class User {
        <<abstract>>
        -int id
        -string name
        -string email
        +getRole() string
        +getDisplayName() string
        +changeEmail(string email) void
    }
    class Client {
        +getRole() string
    }
    class Technician {
        -string speciality
        +getRole() string
        +getSpeciality() string
    }
    class Ticket {
        -int id
        -string title
        -string description
        -string priority
        -string status
        -DateTimeImmutable createdAt
        +assignTo(User user) void
        +unassign() void
        +addComment(Comment comment) void
        +changeStatus(string status) void
        +getHistory() TicketHistory
    }
    class Comment {
        -int id
        -string content
        -DateTimeImmutable createdAt
        +attachTo(Ticket ticket) void
    }
    class TicketHistory {
        +addEvent(TicketEvent e) void
        +getEventsByType(string type) array
        +count() int
    }
    class TicketEvent {
        -int id
        -string type
        -string description
    }
    class NotificationService {
        +notify(string recipient, string message) void
    }
    class EmailNotificationChannel
    class InAppNotificationChannel

    User <|-- Client
    User <|-- Technician
    Ticket ..|> NotifiableInterface
    Ticket ..|> AssignableInterface
    Comment ..|> NotifiableInterface
    EmailNotificationChannel ..|> NotificationChannelInterface
    InAppNotificationChannel ..|> NotificationChannelInterface

    Ticket --> "1" User : creator
    Ticket --> "0..1" Technician : assignedTechnician
    Ticket *-- "0..*" Comment : comments
    Ticket *-- "1" TicketHistory : history
    TicketHistory *-- "0..*" TicketEvent
    Comment --> "1" User : author
    NotificationService --> NotificationChannelInterface
```

## Relations et justifications

| Relation | Type | Justification |
|---|---|---|
| Ticket → User (créateur) | Association (1) | Un ticket est toujours créé par quelqu'un. L'utilisateur existe sans le ticket. |
| Ticket → Technician (affecté) | Association (0..1) | Un ticket peut ne pas être encore affecté (`null`). Le technicien existe sans le ticket. |
| Ticket ◆ Comment | Composition | Un commentaire n'a de sens que dans un ticket ; `attachTo()` refuse de le rattacher à un second ticket. |
| Ticket ◆ TicketHistory | Composition | L'historique est créé avec le ticket et lui appartient. |
| Comment → User (auteur) | Association | Un commentaire a un auteur, qui existe indépendamment. |
| Client / Technician → User | Héritage | « Est un » utilisateur : nom, e-mail et validation sont communs. |

## Choix de conception

- **`User` est abstraite** : on ne crée jamais un « utilisateur » sans rôle. Chaque enfant redéfinit `getRole()`.
- **`Technician` appelle `parent::__construct()`** pour que `User` initialise id, nom et e-mail (avec validation).
- **`assignTo(User $user)`** : la signature est imposée par `AssignableInterface`. `Ticket` vérifie ensuite que l'utilisateur est un `Technician` et lève `InvalidArgumentException` sinon.
- **Listes privées** : `comments` n'est modifiable que par `addComment()`, jamais directement.
- **`NotificationService` dépend d'une interface**, pas d'un canal concret : ajouter un canal SMS ne modifie pas le service.
