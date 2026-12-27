# Gestion de tâches (PHP + SQLite)

Ajouter, terminer et supprimer des tâches. Aucune dépendance à installer.
Nécessite PHP 8.1 ou plus, avec les extensions pdo_sqlite et mbstring.

## Lancer
    php -S localhost:8000 -t public
Puis ouvrir http://localhost:8000

## Tester
    php tests/run.php

## Analyser avec SonarQube local
    sonar-scanner "-Dproject.settings=sonar-local.properties"
(le token est lu dans la variable d'environnement SONAR_TOKEN)

## Analyser avec SonarCloud
Renseigner sonar-project.properties ; le workflow GitHub Actions fait le reste.
