<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Database;
use App\TaskRepository;

function verifier(bool $condition, string $message): void
{
    echo ($condition ? 'OK    ' : 'ECHEC ') . $message . PHP_EOL;
    if (!$condition) {
        exit(1);
    }
}

$depot = new TaskRepository(Database::connect('sqlite::memory:'));

$id = $depot->ajouter('  Réviser SonarQube  ');
verifier($depot->lister()[0]['titre'] === 'Réviser SonarQube', 'ajout avec espaces retirés');

$depot->terminer($id);
verifier((int) $depot->lister()[0]['terminee'] === 1, 'tâche terminée');

$depot->supprimer($id);
verifier($depot->lister() === [], 'tâche supprimée');

foreach (['', str_repeat('a', 101)] as $titre) {
    try {
        $depot->ajouter($titre);
        verifier(false, 'titre invalide refusé');
    } catch (InvalidArgumentException) {
        verifier(true, 'titre invalide refusé');
    }
}
