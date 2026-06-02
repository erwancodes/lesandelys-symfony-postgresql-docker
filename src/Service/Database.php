<?php

namespace App\Service;

use PDO;

class Database
{
    private ?PDO $connection = null;

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $database,
        private readonly string $user,
        private readonly string $password,
    ) {
    }

    public function savePerson(string $firstName, string $lastName, string $birthDate, int $age): void
    {
        $this->ensureSchema();

        $statement = $this->pdo()->prepare(
            'INSERT INTO people (first_name, last_name, birth_date, age)
             VALUES (:first_name, :last_name, :birth_date, :age)'
        );

        $statement->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'birth_date' => $birthDate,
            'age' => $age,
        ]);
    }

    public function findPeople(): array
    {
        $this->ensureSchema();

        $statement = $this->pdo()->query(
            'SELECT id, first_name, last_name, birth_date, age, created_at
             FROM people
             ORDER BY created_at DESC, id DESC'
        );

        return $statement->fetchAll();
    }

    public function deletePerson(int $id): void
    {
        $this->ensureSchema();

        $statement = $this->pdo()->prepare('DELETE FROM people WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    private function ensureSchema(): void
    {
        $this->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS people (
                id SERIAL PRIMARY KEY,
                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                birth_date DATE NOT NULL,
                age INTEGER NOT NULL,
                created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
            )'
        );

        $this->pdo()->exec('ALTER TABLE people DROP COLUMN IF EXISTS message');
    }

    private function pdo(): PDO
    {
        if ($this->connection !== null) {
            return $this->connection;
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $this->host,
            $this->port,
            $this->database
        );

        $this->connection = new PDO($dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $this->connection;
    }
}
