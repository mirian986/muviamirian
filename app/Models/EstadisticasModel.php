<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

/**
 * Estadísticas reales de MUVIA, leídas de MySQL (sin números escritos a mano).
 *
 * Tablas esperadas del backend de la aplicación:
 * - usuarios: todos los registrados; conductores = usuarios con rol/tipo
 *   'conductor', o la tabla conductores si existe.
 * - viajes: solo los de estado completado (finalizado/terminado/completed).
 * - calificaciones: promedio de valoracion|calificacion|puntuacion|estrellas,
 *   o la calificación guardada en viajes si no existe esa tabla.
 *
 * Si la BD o una tabla aún no existe, se devuelve 0/null para no romper la página.
 */
class EstadisticasModel extends Model
{
    protected $table      = 'usuarios';
    protected $allowedFields = [];

    /** @return array{usuarios:int, conductores:int, viajes:int, valoracion:?float} */
    public function resumen(): array
    {
        return [
            'usuarios'   => $this->contarUsuarios(),
            'conductores' => $this->contarConductores(),
            'viajes'     => $this->contarViajesCompletados(),
            'valoracion' => $this->valoracionPromedio(),
        ];
    }

    private function contarUsuarios(): int
    {
        try {
            return $this->db->tableExists('usuarios')
                ? (int) $this->db->table('usuarios')->countAllResults()
                : 0;
        } catch (Throwable) {
            return 0;
        }
    }

    private function contarConductores(): int
    {
        try {
            if ($this->db->tableExists('conductores')) {
                return (int) $this->db->table('conductores')->countAllResults();
            }

            if ($this->db->tableExists('usuarios')) {
                foreach (['rol', 'tipo', 'tipo_usuario', 'role'] as $columna) {
                    if ($this->db->fieldExists($columna, 'usuarios')) {
                        return (int) $this->db->table('usuarios')
                            ->where($columna, 'conductor')
                            ->countAllResults();
                    }
                }
            }
        } catch (Throwable) {
            return 0;
        }

        return 0;
    }

    private function contarViajesCompletados(): int
    {
        try {
            if (! $this->db->tableExists('viajes')) {
                return 0;
            }

            if ($this->db->fieldExists('estado', 'viajes')) {
                return (int) $this->db->table('viajes')
                    ->whereIn('estado', ['completado', 'completados', 'finalizado', 'terminado', 'completed'])
                    ->countAllResults();
            }

            return (int) $this->db->table('viajes')->countAllResults();
        } catch (Throwable) {
            return 0;
        }
    }

    private function valoracionPromedio(): ?float
    {
        $columnas = ['valoracion', 'calificacion', 'puntuacion', 'estrellas', 'rating'];

        try {
            if ($this->db->tableExists('calificaciones')) {
                foreach ($columnas as $columna) {
                    if ($this->db->fieldExists($columna, 'calificaciones')) {
                        return $this->promedio('calificaciones', $columna);
                    }
                }
            }

            if ($this->db->tableExists('viajes')) {
                foreach ($columnas as $columna) {
                    if ($this->db->fieldExists($columna, 'viajes')) {
                        return $this->promedio('viajes', $columna);
                    }
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    private function promedio(string $tabla, string $columna): ?float
    {
        $fila = $this->db->table($tabla)
            ->select('AVG(' . $columna . ') AS promedio', false)
            ->get()
            ->getRow();

        return ($fila !== null && $fila->promedio !== null) ? (float) $fila->promedio : null;
    }
}
