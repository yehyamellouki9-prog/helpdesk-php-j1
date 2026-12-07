# Helpdesk – Jour 1

Première brique du projet Helpdesk (IPSSI – POO avec PHP) : modélisation objet de tickets informatiques et de leurs utilisateurs.

## Prérequis

- PHP 8.1 ou supérieur (développé et testé avec PHP 8.3 ; compatible PHP 8.4)
- Un terminal. Aucune base de données ni dépendance externe.

## Exécution

```bash
php index.php          # scénario de démonstration (3 tickets)
./run-tests.sh         # contrôle de syntaxe + tous les tests
php tests/test-ticket.php   # un test isolé
```

## Structure

```
helpdesk/
├── index.php              Scénario complet
├── run-tests.sh           Lance syntaxe + tests
├── src/
│   ├── Ticket.php         Ticket encapsulé et validé
│   ├── Utilisateur.php    Collaborateur
│   ├── Computer.php       (C1) types et DateTimeImmutable
│   ├── HelpdeskConfig.php (C2) constantes de classe
│   └── EmailValidator.php (C3) méthode statique
├── tests/                 Scripts de test (T01–T10, C1–C4)
└── docs/
    ├── modelisation.md    Objets, règles métier, diagramme de classes
    └── bilan-j1.md        Réponses aux questions de recul
```

## Fonctionnalités

- Création de tickets avec propriétés typées et constructeur validant
- Encapsulation : propriétés `private`, accès par getters
- Règles métier : priorités (`basse`, `normale`, `haute`, `critique`), états (`ouvert`, `en_cours`, `ferme`), titre non vide, via `InvalidArgumentException`
- Méthodes `display()`, `changeTitle()`, `changePriority()`, `changeStatus()`, `close()`
- Défi A1 : date de création automatique (`DateTimeImmutable`, format `d/m/Y H:i`)
- Défi A3 : identifiant `readonly`
- Exercices complémentaires C1 à C4

## Difficultés rencontrées

- Le sujet utilise des états en français (`ferme`) : les constantes `Ticket::PRIORITIES` et `Ticket::STATUSES` centralisent les valeurs autorisées.
- Le constructeur réutilise `changeTitle()` / `changePriority()` pour ne pas dupliquer la validation.
