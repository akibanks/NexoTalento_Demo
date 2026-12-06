<?php

declare(strict_types=1);

namespace NexoTalento\Datos;

use NexoTalento\Nucleo\Configuracion;
use PDO;
use PDOStatement;
use Throwable;

final class Conexion
{
    private static ?self $instancia = null;

    private PDO $pdo;

    private function __construct(array $configuracion)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $configuracion['host'],
            $configuracion['puerto'],
            $configuracion['nombre'],
            $configuracion['charset']
        );

        $this->pdo = new PDO($dsn, $configuracion['usuario'], $configuracion['contrasena'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
    }

    public static function obtener(): self
    {
        return self::$instancia ??= new self(Configuracion::obtener('base_datos'));
    }

    public function consultar(string $sql, array $parametros = []): array
    {
        return $this->preparar($sql, $parametros)->fetchAll();
    }

    public function consultarFila(string $sql, array $parametros = []): ?array
    {
        $fila = $this->preparar($sql, $parametros)->fetch();

        return $fila === false ? null : $fila;
    }

    public function consultarValor(string $sql, array $parametros = []): mixed
    {
        $valor = $this->preparar($sql, $parametros)->fetchColumn();

        return $valor === false ? null : $valor;
    }

    public function ejecutar(string $sql, array $parametros = []): int
    {
        return $this->preparar($sql, $parametros)->rowCount();
    }

    public static function marcadores(string $prefijo, array $valores): array
    {
        $parametros = [];

        foreach (array_values($valores) as $indice => $valor) {
            $parametros[$prefijo . $indice] = $valor;
        }

        return [implode(', ', array_map(static fn (string $nombre): string => ':' . $nombre, array_keys($parametros))), $parametros];
    }

    public function ultimoId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    public function transaccion(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $resultado = $operacion($this);
            $this->pdo->commit();

            return $resultado;
        } catch (Throwable $error) {
            $this->pdo->rollBack();

            throw $error;
        }
    }

    private function preparar(string $sql, array $parametros): PDOStatement
    {
        $sentencia = $this->pdo->prepare($sql);

        foreach ($parametros as $nombre => $valor) {
            $sentencia->bindValue(is_int($nombre) ? $nombre + 1 : ':' . ltrim($nombre, ':'), $valor, match (true) {
                is_int($valor) => PDO::PARAM_INT,
                is_bool($valor) => PDO::PARAM_BOOL,
                $valor === null => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            });
        }

        $sentencia->execute();

        return $sentencia;
    }

    private function __clone()
    {
    }
}
