<?php
/**
 * Fichier : src/Core/Database.php
 * Description : Database.php gère la connexion à la base de données
 * ---------------------------------------------------
 */
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

/**
 * Singleton PDO — Connexion et requêtes sécurisées
 */
class Database
{
    private static ?self $instance = null;
    private PDO $pdo;
    private int $transactionLevel = 0;


    private function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        try {
            $this->pdo = new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ]);
        } catch (PDOException $e) {
            throw new \RuntimeException('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    public static function getInstance(array $config = []): self
    {
        if (self::$instance === null) {
            self::$instance = new self($config);
        }
        return self::$instance;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Exécuter une requête préparée et retourner le statement
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Exécuter une requête et retourner tous les résultats
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Exécuter une requête et retourner un seul résultat
     */
    public function fetch(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result !== false ? $result : null;
    }

    /**
     * Exécuter une requête et retourner une seule valeur
     */
    public function fetchColumn(string $sql, array $params = []): mixed
    {
        return $this->query($sql, $params)->fetchColumn();
    }

    /**
     * Exécuter une requête d'insertion/modification/suppression
     */
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Retourner le dernier ID inséré
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Démarrer une transaction (supporte l'imbrication)
     */
    public function beginTransaction(): bool
    {
        if ($this->transactionLevel === 0) {
            if ($this->pdo->beginTransaction()) {
                $this->transactionLevel = 1;
                return true;
            }
            return false;
        }
        
        $this->transactionLevel++;
        return true;
    }

    /**
     * Valider une transaction (ne valide réellement que si c'est la transaction parente)
     */
    public function commit(): bool
    {
        if ($this->transactionLevel > 1) {
            $this->transactionLevel--;
            return true;
        }

        if ($this->transactionLevel === 1) {
            if ($this->pdo->commit()) {
                $this->transactionLevel = 0;
                return true;
            }
            return false;
        }

        return false;
    }

    /**
     * Annuler une transaction (annule tout, même les transactions parentes)
     */
    public function rollback(): bool
    {
        if ($this->transactionLevel > 0) {
            $this->transactionLevel = 0;
            return $this->pdo->rollBack();
        }
        return false;
    }

    /**
     * Vérifier si une transaction est active
     */
    public function inTransaction(): bool
    {
        return $this->pdo->inTransaction();
    }

}
