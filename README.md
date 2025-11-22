Ce projet est en rapport avec https://github.com/fulll/hiring/tree/master.

Il a pour but de répondre aux exercices Algo et Backend.

## Pré-requis

Docker >= 28.3
Git >= 2.39

## Versionning

Chaque étape des exercices demandés sont accessibles avec un tag
- fizzbuzz
- backend1
- backend2
- backend3

exemple: `git checkout fizzbuzz`

# FizzBuzz

L'application fizzbuzz est accessible via la commande
`docker run -itu root --rm -v $(pwd)/fizzbuzz:/fizzbuzz:rw -w /fizzbuzz php:8.4 php fizzbuzz.php`
L'argument N (max) peut être passé a l'application via le premier argument.
`docker run -itu root --rm -v $(pwd)/fizzbuzz:/fizzbuzz:rw -w /fizzbuzz php:8.4 php fizzbuzz.php N`

