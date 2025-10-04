<?php
namespace Core;

use PDO;
use PDOException;   

abstract class Model
{
    // Configuración de la base de datos
    protected const DB_NAME = 'examen_parcial_progra4';
    protected const DB_HOST = 'localhost';
    protected const DB_USER = 'root';
    protected const DB_PASS = '';
    protected const CHARSET = 'utf8';


    private ?PDO $pdo = null;
    private array $config;

    protected string $query = '';
    protected array $params = [];
    protected array $rows = [];


    public function __construct()
    {
        $this->config = [
            PDO::ATTR_CASE => PDO::CASE_NATURAL,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_ORACLE_NULLS => PDO::NULL_NATURAL,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];
    }


    protected function openConnection(): void
    {
        if ($this->pdo === null) {
            $dsn = 'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';charset=' . self::CHARSET;
            $this->pdo = new PDO($dsn, self::DB_USER, self::DB_PASS, $this->config);
        }
    }

    protected function beginTransaction(): void
    {
        $this->openConnection();
        $this->pdo->beginTransaction();
    }

    protected function commit(): void
    {
        $this->pdo->commit();
    }

    protected function rollBack(): void
    {
        $this->pdo->rollBack();
    }

    // Ejecutar consultas sin retorno de datos
    protected function executeNonQuery(): bool
    {
        $this->openConnection();
        if (!empty($this->params)) {
            $stmt = $this->pdo->prepare($this->query);
            return $stmt->execute($this->params);
        }
        return $this->pdo->exec($this->query) !== false;
    }

    // Ejecutar INSERT y devolver último ID
    protected function executeQueryRetrieveLastId(): int
    {
        $this->openConnection();
        if (!empty($this->params)) {
            $stmt = $this->pdo->prepare($this->query);
            $stmt->execute($this->params);
        } else {
            $this->pdo->exec($this->query);
        }
        return (int)$this->pdo->lastInsertId();
    }

    // Obtener múltiples registros
    protected function fetchAllRows(): array
    {
        $this->openConnection();
        $stmt = $this->pdo->prepare($this->query);
        $stmt->execute($this->params);
        $this->rows = $stmt->fetchAll();
        return $this->rows;
    }

    // Obtener un registro
    protected function fetchSingleRow(): ?array
    {
        $this->openConnection();
        $stmt = $this->pdo->prepare($this->query);
        $stmt->execute($this->params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Acceso al PDO directamente si es necesario
    protected function getPDO(): PDO
    {
        $this->openConnection();
        return $this->pdo;
    }
}
