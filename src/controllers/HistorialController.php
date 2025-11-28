<?php

namespace App\Controllers;

use App\Models\Clasificacion;
use App\Models\Registro;
use DateTime;
use RuntimeException;

class HistorialController extends BaseController
{
    public function index(): void
    {
        $this->requireAuth();
        $filters = $this->sanitizeFilters();
        $historial = Registro::getHistorialBySupervisor($this->getSupervisorId(), $filters);
        $clasificaciones = Clasificacion::all();

        $this->render('historial', [
            'historial' => $historial,
            'filters' => $filters,
            'clasificaciones' => $clasificaciones,
        ], 'Historial de registros');
    }

    public function detalle(): void
    {
        $this->requireAuth();
        $registroId = (int)($_GET['id'] ?? 0);
        if ($registroId <= 0) {
            $this->setFlash('error', 'Registro no válido.');
            $this->redirect('historial');
        }

        try {
            $registro = Registro::obtenerRegistro($registroId, $this->getSupervisorId());
        } catch (RuntimeException $exception) {
            $this->setFlash('error', $exception->getMessage());
            $this->redirect('historial');
        }

        $detalle = Registro::obtenerDetalle($registroId);
        $resumen = Registro::resumenPorEmpleado($registroId);

        $clasificaciones = [];
        foreach ($detalle as $item) {
            $clasificaciones[$item['clasificacion_id']]['info'] = [
                'nombre' => $item['clasificacion'],
                'color' => $item['color_hex'],
                'text_color' => $item['text_color_hex'],
            ];
            $clasificaciones[$item['clasificacion_id']]['defectos'][] = $item;
        }

        $this->render('historial_detalle', [
            'registro' => $registro,
            'clasificacionesDetalle' => $clasificaciones,
            'resumen' => $resumen,
        ], 'Detalle de registro');
    }

    private function sanitizeFilters(): array
    {
        $filters = [
            'fecha_desde' => $_GET['fecha_desde'] ?? '',
            'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
            'turno' => $_GET['turno'] ?? '',
            'clasificacion_id' => $_GET['clasificacion_id'] ?? '',
        ];

        if ($filters['fecha_desde'] && !$this->isValidDate($filters['fecha_desde'])) {
            $filters['fecha_desde'] = '';
        }

        if ($filters['fecha_hasta'] && !$this->isValidDate($filters['fecha_hasta'])) {
            $filters['fecha_hasta'] = '';
        }

        if (!in_array((int)$filters['turno'], [1, 2, 3], true)) {
            $filters['turno'] = '';
        }

        if ($filters['clasificacion_id'] !== '' && !ctype_digit((string)$filters['clasificacion_id'])) {
            $filters['clasificacion_id'] = '';
        }

        return $filters;
    }

    private function isValidDate(string $date): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date;
    }
}
