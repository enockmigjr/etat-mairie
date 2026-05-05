<?php

/**
 * Fichier : src/Models/BaseModel.php
 * Description : BaseModel.php gère le modèle de base
 * --------------------------------------------------
 */
declare(strict_types=1);

namespace App\Models;

use App\Core\App;
use App\Core\Database;

/**
 * Modèle de base — CRUD générique avec filtrage par arrondissement
 */
abstract class BaseModel
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = App::getInstance()->getDb();
    }

    /**
     * Trouver un enregistrement par ID
     */
    public function find(string $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }

    /**
     * Trouver tous les enregistrements avec conditions
     */
    public function findAll(array $conditions = [], string $orderBy = 'id DESC', int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                if ($value === null) {
                    $where[] = "{$key} IS NULL";
                } else {
                    $where[] = "{$key} = ?";
                    $params[] = $value;
                }
            }
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= " ORDER BY {$orderBy}";

        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Compter les enregistrements
     */
    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                if ($value === null) {
                    $where[] = "{$key} IS NULL";
                } else {
                    $where[] = "{$key} = ?";
                    $params[] = $value;
                }
            }
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }

    /**
     * Générer un UUID v4
     */
    protected function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // version 4
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // variant RFC 4122
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Insérer un enregistrement avec un UUID
     */
    public function create(array $data): string
    {
        if (!isset($data['id'])) {
            $data['id'] = $this->generateUuid();
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $this->db->execute($sql, array_values($data));

        return (string)$data['id'];
    }

    /**
     * Mettre à jour un enregistrement
     */
    public function update(string $id, array $data): bool
    {
        $set = [];
        $params = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = ?";
            $params[] = $value;
        }
        $params[] = $id;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE {$this->primaryKey} = ?";
        return $this->db->execute($sql, $params) > 0;
    }

    /**
     * Supprimer un enregistrement
     */
    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->execute($sql, [$id]) > 0;
    }

    /**
     * Ajouter le filtre arrondissement aux conditions
     */
    protected function applyArrondissementFilter(array &$conditions, ?string $arrondissementId): void
    {
        if ($arrondissementId !== null) {
            $conditions['arrondissement_id'] = $arrondissementId;
        }
    }
}
