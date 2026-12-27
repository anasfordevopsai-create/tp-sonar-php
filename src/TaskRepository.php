<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use PDO;

final class TaskRepository
{
    private const LONGUEUR_MAX = 100;

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function ajouter(string $titre): int
    {
        $titre = trim($titre);
        if ($titre === '' || mb_strlen($titre) > self::LONGUEUR_MAX) {
            throw new InvalidArgumentException('Le titre doit contenir entre 1 et 100 caractères.');
        }

        $requete = $this->pdo->prepare('INSERT INTO taches (titre) VALUES (:titre)');
        $requete->execute(['titre' => $titre]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @return list<array{id: int, titre: string, terminee: int}> */
    public function lister(): array
    {
        $requete = $this->pdo->query('SELECT id, titre, terminee FROM taches ORDER BY id DESC');

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function terminer(int $id): void
    {
        $requete = $this->pdo->prepare('UPDATE taches SET terminee = 1 WHERE id = :id');
        $requete->execute(['id' => $id]);
    }

    public function supprimer(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM taches WHERE id = :id');
        $requete->execute(['id' => $id]);
    }
}
