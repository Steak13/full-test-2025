Ce projet est en rapport avec https://github.com/fulll/hiring/tree/master.

Il a pour but de répondre aux exercices Algo et Backend.

# Pré-requis

Docker >= 28.3
Git >= 2.39

# Versionning

Chaque étape des exercices demandés sont accessibles avec un tag
- **fizzbuzz**
- **backend1**
- **backend2**

exemple: `git checkout fizzbuzz`

# Applications

## FizzBuzz (Step 1)

L'application fizzbuzz est accessible via la commande
`docker run -itu root --rm -v $(pwd)/fizzbuzz:/fizzbuzz:rw -w /fizzbuzz php:8.4 php fizzbuzz.php`
L'argument N (max) peut être passé a l'application via le premier argument.
`docker run -itu root --rm -v $(pwd)/fizzbuzz:/fizzbuzz:rw -w /fizzbuzz php:8.4 php fizzbuzz.php N`

## Backend (Step 2)

### Notes

Je ne suis pas familier avec l'utilisation des architectures modernes (DDD, CQRS, Hexagonal, etc.).
J'ai essayé de respecter les consignes dans les limites de ma compréhension des dits principes et en conservant une simplicité maximale.
J'ai utilisé le LLM Claude Sonnet pour m'aider sur les points suivants:
- Structure des fichier pour respecter les consignes et CQRS
- Compréhension et configuration de Behat / Gherkin
Les tests behat n'ont pas été update apres l'implémentation de la persistance BDD (step 2)

### Interpretation des consignes

En l'abscence de précisions sur certains points, les faits suivants ont été assumé:
- Un User ne peut avoir qu'une seule Fleet
- Pas de gestion des users, qui ne font pas partie des features de l'application

### Usage

Installation des dépendances (disponible a partir de la version **backend1**):
`docker run -itu root --rm -v $(pwd)/backend:/backend:rw -w /backend jakzal/phpqa:php8.4 composer install`

Execution des tests Behat:
`docker run -itu root --rm -v $(pwd)/backend:/backend:rw -w /backend jakzal/phpqa:php8.4 behat`

Commandes console (disponible a partir de la version **backend2**):

- Création des containers avec docker compose
  `docker compose -f backend/docker-compose.yaml up -d`

- Création d'une fleet:
  `docker exec -ti app php fleet.php app:fleet:create <fleetId>`
- Enregistrement d'une vehicle
  `docker exec -ti app php fleet.php app:vehicle:register <fleetId> <plateNumber>`
- Localisation d'un vehicle
  `docker exec -ti app php fleet.php app:vehicle:localize <fleetId> <plateNumber> <lat> <lng>`

# Maintenance du projet (step 3)

## Code quality tools

En tant que package d'outils d'analyse du projet et dans l'optique de conserver une qualité de code, je recommande:
- CommitLint https://commitlint.js.org/ - Uniformisation des messages de commit
- ECS https://github.com/symplify/easy-coding-standard - Analyse statique du code PHP orienté style
- PHPMD https://phpmd.org/ - Analyse statique du code PHP orienté qualité & standards
- PHPStan https://phpstan.org/ - Analyse statique du code PHP orienté typage, sécurité, logique
- Psalm https://psalm.dev/ - Analyse statique du code PHP orienté typage, sécurité, logique
- Rector https://github.com/rectorphp/rector - Analyse statique du code PHP orienté typage, sécurité, logique

## CI

L'ajout d'une CI pour ce projet est recommandé afin de procéder à un analyse du projet automatique en cas de modification (PR).
Les étapes standardes d'une CI simple sont les suivants:
- Linter de commit (CommitLint)
- Build du projet (Composer)
- Analyse statique du code (ECS, PHPMD, PHPStan, Psalm, Rector)
- Tests unitaires (Behat)
- Publish à la demande (merge sur autre branches requises)
- Deploy à la demande (déploiement sur divers environnements)

# Améliorations du projet

- Variabilisation de la configuration en .env
- Utilisation d'un framework de persistance (Doctrine)
- Gestion du versionning bdd avec des migrations
- Optimisation des images docker avec des extensions php nécéssaires pour l'app
- Gestion avancée des erreurs et vérification des inputs utilisateurs
