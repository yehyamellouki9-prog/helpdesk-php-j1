# Helpdesk – Jours 1 et 2

Première brique du projet Helpdesk (IPSSI – POO avec PHP) : modélisation objet de tickets informatiques et de leurs utilisateurs.

## Prérequis

- PHP 8.1 ou supérieur (développé et testé avec PHP 8.3 ; compatible PHP 8.4)
- Un terminal. Aucune base de données ni dépendance externe.

## Exécution

```bash
php index.php                       # scenario du Jour 1
php examples/demo_relations.php     # Jour 2, activite 1
php examples/demo_inheritance.php   # Jour 2, activite 2
php examples/demo_polymorphism.php  # Jour 2, activite 3 + defis
./run-tests.sh         # contrôle de syntaxe + tous les tests
php tests/test-ticket.php   # un test isolé
```

## Structure

```
helpdesk/
├── index.php                  Scenario du Jour 1 (mis a jour)
├── run-tests.sh               Syntaxe + tous les tests
├── src/
│   ├── autoload.php           Chargement automatique des classes
│   ├── functions.php          displayNotification(), assignResource()
│   ├── Entity/                Ticket, User (abstraite), Client, Technician,
│   │                          Comment, TicketEvent, TicketHistory, Computer
│   ├── Contract/              NotifiableInterface, AssignableInterface,
│   │                          NotificationChannelInterface
│   ├── Service/               NotificationService, canaux e-mail / interne,
│   │                          TicketReferenceGenerator (final), ReferenceFormatter
│   └── Support/               HelpdeskConfig, EmailValidator, TicketPriority
├── examples/                  demo_relations / inheritance / polymorphism
├── tests/                     Tests Jour 1 (test-*.php) et Jour 2 (*Test.php)
└── docs/                      modelisation, relations-objets, bilans J1 et J2
```

## Fonctionnalités

- Création de tickets avec propriétés typées et constructeur validant
- Encapsulation : propriétés `private`, accès par getters
- Règles métier : priorités (`basse`, `normale`, `haute`, `critique`), états (`ouvert`, `en_cours`, `ferme`), titre non vide, via `InvalidArgumentException`
- Méthodes `display()`, `changeTitle()`, `changePriority()`, `changeStatus()`, `close()`
- Défi A1 : date de création automatique (`DateTimeImmutable`, format `d/m/Y H:i`)
- Défi A3 : identifiant `readonly`
- Exercices complémentaires C1 à C4

## Jour 2 – ce qui a ete ajoute

- **Relations** : un ticket connait son createur (`User`), son technicien (`?Technician`) et ses commentaires (composition).
- **Heritage** : `User` abstraite, `Client` et `Technician` (specialite) avec `parent::__construct()`.
- **Interfaces** : `NotifiableInterface` (Ticket, Comment) et `displayNotification()` polymorphe.
- **Classes finales** : `TicketReferenceGenerator` (`TICKET-00015`) et `ReferenceFormatter::format()`.
- **`TicketPriority`** : constantes et methodes statiques (`getAll()`, `isValid()`).
- **Defi 1** historique du ticket, **defi 2** canaux de notification, **defi 3** `AssignableInterface`.
- Le constructeur de `Ticket` exige maintenant un createur : `new Ticket($id, $titre, $description, $createur, $priorite, $etat)`.
- `Utilisateur` du Jour 1 est devenue `User` (renommee avec `git mv`) : le nom complet est un seul champ `name`.
- `TicketPriority` (anglais) est independante des priorites francaises du `Ticket` (Jour 1), conformement au sujet.

## Difficultes rencontrees

- Le sujet utilise des états en français (`ferme`) : les constantes `Ticket::PRIORITIES` et `Ticket::STATUSES` centralisent les valeurs autorisées.
- Le constructeur réutilise `changeTitle()` / `changePriority()` pour ne pas dupliquer la validation.
- `assignTo(Technician)` entrait en conflit avec `AssignableInterface::assignTo(User)` : la signature suit l'interface et le type est verifie a l'execution.
