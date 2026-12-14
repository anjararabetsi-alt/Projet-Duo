<?php
class Db
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (!self::$pdo) {
            $c = Flight::get('config')['db'];
            self::$pdo = new PDO(
                "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4",
                $c['user'], $c['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => true, // permet de reutiliser un parametre nomme
                ]
            );
        }
        return self::$pdo;
    }

    public static function all(string $sql, array $p = []): array
    {
        $s = self::get()->prepare($sql);
        $s->execute($p);
        return $s->fetchAll();
    }

    public static function value(string $sql, array $p = [])
    {
        $s = self::get()->prepare($sql);
        $s->execute($p);
        return $s->fetchColumn();
    }

    public static function run(string $sql, array $p = []): void
    {
        self::get()->prepare($sql)->execute($p);
    }
}
