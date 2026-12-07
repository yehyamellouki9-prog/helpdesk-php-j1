# Modélisation métier – Helpdesk (Jour 1)

## Objets métier identifiés

| Objet | Propriétés | Comportements |
|---|---|---|
| **Ticket** | identifiant, titre, description, priorité, état, date de création | afficher, modifier le titre, changer la priorité, changer l'état, fermer, lire chaque propriété, formater la date de création |
| **Utilisateur** | identifiant, nom, prénom, e-mail | afficher ses informations, obtenir le nom complet, modifier l'e-mail (avec validation) |

## Données et comportements

- **Données stockées** : ce sont les propriétés (ex. `title`, `priority`). Elles sont `private`.
- **Actions possibles** : ce sont les méthodes publiques (ex. `changePriority()`, `close()`).

## Règles métier

- Priorités autorisées : `basse`, `normale`, `haute`, `critique`.
- États autorisés : `ouvert`, `en_cours`, `ferme`.
- Un titre vide ou composé uniquement d'espaces est refusé.
- Une valeur invalide déclenche une `InvalidArgumentException` et n'est pas enregistrée.
- L'identifiant et la date de création ne changent jamais après la création (`readonly`).

## Diagramme de classes

```mermaid
classDiagram
    class Utilisateur {
        -int id
        -string lastName
        -string firstName
        -string email
        +getFullName() string
        +changeEmail(string email) void
        +display() void
    }
    class Ticket {
        -int id  «readonly»
        -string title
        -string description
        -string priority
        -string status
        -DateTimeImmutable createdAt  «readonly»
        +changeTitle(string newTitle) void
        +changePriority(string priority) void
        +changeStatus(string status) void
        +close() void
        +display() void
        +getFormattedCreationDate() string
    }
    Utilisateur "1" --> "0..*" Ticket : signale
```

> Le lien Utilisateur → Ticket sera concrétisé en code au Jour 2 (associations entre objets).
