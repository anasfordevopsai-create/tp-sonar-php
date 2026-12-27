<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use App\Database;
use App\TaskRepository;

session_start();
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));

$depot = new TaskRepository(Database::connect('sqlite:' . __DIR__ . '/../data/taches.sqlite'));
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['jeton'], (string) ($_POST['jeton'] ?? ''))) {
        http_response_code(403);
        exit('Requête refusée.');
    }

    try {
        match ($_POST['action'] ?? '') {
            'ajouter' => $depot->ajouter((string) ($_POST['titre'] ?? '')),
            'terminer' => $depot->terminer((int) ($_POST['id'] ?? 0)),
            'supprimer' => $depot->supprimer((int) ($_POST['id'] ?? 0)),
            default => null,
        };
        header('Location: /');
        exit;
    } catch (InvalidArgumentException $exception) {
        $erreur = $exception->getMessage();
    }
}

function echapper(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

$jeton = echapper($_SESSION['jeton']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de tâches</title>
    <style>
        body { font-family: sans-serif; max-width: 36rem; margin: 2rem auto; padding: 0 1rem; }
        li { display: flex; gap: .5rem; align-items: center; margin: .5rem 0; }
        li span { flex: 1; }
        .terminee { text-decoration: line-through; }
    </style>
</head>
<body>
<h1>Mes tâches</h1>
<?php if ($erreur !== ''): ?>
    <p role="alert"><?= echapper($erreur) ?></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="jeton" value="<?= $jeton ?>">
    <label for="titre">Nouvelle tâche</label>
    <input id="titre" name="titre" maxlength="100" required>
    <button name="action" value="ajouter">Ajouter</button>
</form>
<ul>
<?php foreach ($depot->lister() as $tache): ?>
    <li>
        <span class="<?= $tache['terminee'] ? 'terminee' : '' ?>"><?= echapper($tache['titre']) ?></span>
        <form method="post">
            <input type="hidden" name="jeton" value="<?= $jeton ?>">
            <input type="hidden" name="id" value="<?= (int) $tache['id'] ?>">
            <button name="action" value="terminer">Terminer</button>
            <button name="action" value="supprimer">Supprimer</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
</body>
</html>
