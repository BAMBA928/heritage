<?php
namespace App\Core;

class Database
{

    private function __construct()
    {
    }
 
    private static function connexion(): \PDO | null
    {
        try {
                $pdo = new \PDO(
                    "pgsql:host=localhost;dbname=postgres",
                    "postgres",
                    "1234"
                );
            $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE,\PDO::FETCH_OBJ);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE,\PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (\PDOException $ex) {
         echo "Erreur PostgreSQL : " . $ex->getMessage() . PHP_EOL;
        error_log('Database : ' . $ex->getMessage());

            return null;
        }
    }

    public static function query(
        string $sql,
        bool $single = true
    ): array|object {
        $pdo = self::connexion();

        $query = $pdo->query($sql);

        $result = $single ? $query->fetch() : $query->fetchAll();

        return $result !== false ? $result : [];
    }

    private static function prepare(
        string $sql,
        array $datas
          ): \PDOStatement {
        $pdo = self::connexion();

        $statement = $pdo->prepare($sql);
        $statement->execute($datas);

        return $statement;
    }

    public static function executeQuery(
        string $sql,
        array $datas,
        bool $single = true
    ): array|object {
                // debug::dumpdie($datas);

        $statement = self::prepare($sql, $datas);

        $result = $single
            ? $statement->fetch()
            : $statement->fetchAll();

        return $result !== false ? $result : [];
    }

    public static function executeUpdate(
        string $sql,
        array $datas
    ): int|object {
        $pdo = self::connexion();

        $statement = $pdo->prepare($sql);
            $statement->execute($datas);
        if (
            str_starts_with(
                strtoupper(trim($sql)),
                'INSERT'
            )
        ) {
            return (int) $pdo->lastInsertId();
        }

        return $statement->rowCount();
    }
}