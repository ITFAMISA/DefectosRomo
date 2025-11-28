<?php

namespace App\Controllers;

use App\Models\Clasificacion;
use App\Models\Defecto;
use App\Models\Empleado;
use App\Models\Registro;
use DateTime;
use Exception;

class RegistroController extends BaseController
{
    public function dashboard(): void
    {
        $this->requireAuth();

        $supervisorId = $this->getSupervisorId();
        $supervisor = Empleado::findById($supervisorId);
        if (!$supervisor) {
            $this->setFlash('error', 'No se encontró la información del supervisor.');
            $this->redirect('login');
        }

        $empleados = Empleado::getActiveEmployeesForSupervisor($supervisorId);
        $clasificaciones = Clasificacion::all();
        $defectos = Defecto::getAllGrouped();

        $this->render('dashboard', [
            'supervisor' => $supervisor,
            'empleados' => $empleados,
            'empleadosCount' => count($empleados),
            'clasificaciones' => $clasificaciones,
            'defectos' => $defectos,
            'fechaActual' => (new DateTime())->format('d/m/Y'),
            'csrfToken' => $this->getCsrfToken(),
        ], 'Registro de defectos');
    }

    public function empleadosJson(): void
    {
        $this->requireAuth();
        $empleados = Empleado::getActiveEmployeesForSupervisor($this->getSupervisorId());
        $payload = array_map(static function (array $empleado) {
            return [
                'id' => (int)$empleado['id'],
                'numero' => (int)$empleado['numero'],
                'nombre' => Empleado::fullName($empleado),
                'puesto' => mb_convert_case($empleado['nombre_puesto'] ?? '', MB_CASE_TITLE, 'UTF-8'),
            ];
        }, $empleados);

        $this->json(['data' => $payload, 'total' => count($payload)]);
    }

    public function defectosJson(): void
    {
        $this->requireAuth();
        $clasificaciones = Clasificacion::all();
        $defectos = Defecto::getAllGrouped();

        $this->json([
            'clasificaciones' => $clasificaciones,
            'defectos' => $defectos,
        ]);
    }

    public function guardar(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['message' => 'Método no permitido.'], 405);
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            $this->json(['message' => 'Formato de datos inválido.'], 422);
        }

        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($payload['csrf_token'] ?? null);
        $this->requireValidCsrfToken($csrfToken);

        $fecha = $payload['fecha'] ?? null;
        $turno = $payload['turno'] ?? null;
        $detalles = $payload['defectos'] ?? [];

        if (!$fecha || !$this->isValidDate($fecha)) {
            $this->json(['message' => 'Selecciona una fecha válida.'], 422);
        }

        if (!in_array((int)$turno, [1, 2, 3], true)) {
            $this->json(['message' => 'Selecciona un turno válido.'], 422);
        }

        if (!is_array($detalles) || empty($detalles)) {
            $this->json(['message' => 'Registra al menos un defecto para guardar.'], 422);
        }

        $supervisorId = $this->getSupervisorId();
        $validEmployeeIds = array_flip(Empleado::getValidEmployeeIdsForSupervisor($supervisorId));
        $defectoMap = Defecto::mapById();

        $registrosValidos = [];
        foreach ($detalles as $detalle) {
            $empleadoId = (int)($detalle['empleado_id'] ?? 0);
            $defectoId = (int)($detalle['defecto_id'] ?? 0);
            $cantidad = (int)($detalle['cantidad'] ?? 0);

            if ($cantidad <= 0) {
                continue;
            }

            if (!isset($validEmployeeIds[$empleadoId])) {
                $this->json(['message' => 'Se intentó registrar un defecto para un empleado no autorizado.'], 422);
            }

            if (!isset($defectoMap[$defectoId])) {
                $this->json(['message' => 'Se intentó registrar un defecto inexistente.'], 422);
            }

            if ($cantidad < 0 || $cantidad > 999) {
                $this->json(['message' => 'La cantidad debe estar entre 0 y 999.'], 422);
            }

            $clasificacionId = (int)($detalle['clasificacion_id'] ?? $defectoMap[$defectoId]['clasificacion_id']);
            if ($clasificacionId !== (int)$defectoMap[$defectoId]['clasificacion_id']) {
                $this->json(['message' => 'La clasificación indicada no coincide con el defecto seleccionado.'], 422);
            }
            $registrosValidos[] = [
                'empleado_id' => $empleadoId,
                'defecto_id' => $defectoId,
                'cantidad' => $cantidad,
                'clasificacion_id' => $clasificacionId,
            ];
        }

        if (empty($registrosValidos)) {
            $this->json(['message' => 'Debes capturar al menos un defecto con cantidad mayor a cero.'], 422);
        }

        try {
            $registroId = Registro::guardar($supervisorId, $fecha, (int)$turno, $registrosValidos);
        } catch (Exception $exception) {
            $this->json([
                'message' => 'Ocurrió un error al guardar el registro.',
                'error' => $exception->getMessage(),
            ], 500);
        }

        $this->json([
            'message' => 'Registro guardado correctamente.',
            'registro_id' => $registroId,
        ]);
    }

    private function isValidDate(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
