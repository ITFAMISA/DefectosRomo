<?php
use App\Models\Empleado;
/** @var array $supervisor */
/** @var array $empleados */
/** @var array $clasificaciones */
/** @var array $defectos */
$nombreSupervisor = Empleado::fullName($supervisor);
$puestoSupervisor = mb_convert_case($supervisor['nombre_puesto'] ?? '', MB_CASE_TITLE, 'UTF-8');
$fechaIngreso = $supervisor['fecha_ingreso'] ?? null;
$empleadosActivos = $empleadosCount ?? count($empleados ?? []);
$today = date('Y-m-d');
?>
<div class="space-y-8">
    <section class="bg-gradient-to-r from-primario to-blue-600 text-white rounded-3xl shadow-2xl p-8 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="uppercase text-sm tracking-[0.35em] text-white/70">Supervisor</p>
            <h2 class="text-3xl font-bold leading-tight mt-2"><?= htmlspecialchars($nombreSupervisor, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p class="text-lg text-white/80 mt-1">Puesto: <?= htmlspecialchars($puestoSupervisor, ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="flex flex-wrap gap-6 mt-6 text-sm">
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full">
                    <i class="fa-solid fa-users text-white/90"></i>
                    <span><?= $empleadosActivos; ?> empleados a cargo</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full">
                    <i class="fa-solid fa-id-card text-white/90"></i>
                    <span>Ficha <?= htmlspecialchars((string)$supervisor['numero'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <?php if ($fechaIngreso): ?>
                    <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full">
                        <i class="fa-solid fa-calendar-check text-white/90"></i>
                        <span>Ingreso: <?= date('d/m/Y', strtotime($fechaIngreso)); ?></span>
                    </div>
                <?php endif; ?>
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full">
                    <i class="fa-solid fa-calendar-day text-white/90"></i>
                    <span>Hoy: <?= htmlspecialchars($fechaActual ?? date('d/m/Y'), ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            </div>
        </div>
        <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-6 text-white w-full lg:w-80 shadow-inner">
            <h3 class="text-lg font-semibold mb-4">Indicaciones rápidas</h3>
            <ul class="space-y-2 text-sm text-white/80">
                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-300"></i> Selecciona la clasificación para cargar la matriz.</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-300"></i> Captura únicamente números (0-999).</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-300"></i> Guarda cuando tengas al menos un defecto registrado.</li>
            </ul>
        </div>
    </section>

    <section class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
        <h3 class="text-xl font-semibold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-sliders"></i>
            Configuración del registro
        </h3>
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <label for="fecha-registro" class="block text-sm font-medium text-slate-600 mb-2">Fecha del registro</label>
                <input type="date" id="fecha-registro" name="fecha" value="<?= $today; ?>" class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-lg shadow-sm transition-all duration-200 hover:border-primario/60 hover:shadow-md focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
            </div>
            <div>
                <p class="block text-sm font-medium text-slate-600 mb-2">Turno</p>
                <div class="flex flex-wrap gap-3" id="turno-group">
                    <?php foreach ([1 => 'Turno 1', 2 => 'Turno 2', 3 => 'Turno 3'] as $turno => $label): ?>
                        <label class="cursor-pointer flex items-center gap-3 rounded-xl border-2 border-slate-200 px-4 py-3 text-lg font-medium text-slate-600 transition-all duration-200 hover:border-primario/60 hover:shadow-md">
                            <input type="radio" name="turno" value="<?= $turno; ?>" class="hidden" <?= $turno === 1 ? 'checked' : ''; ?>>
                            <span class="h-6 w-6 rounded-full border-2 border-slate-300 flex items-center justify-center">
                                <span class="dot hidden h-3 w-3 rounded-full bg-primario"></span>
                            </span>
                            <?= $label; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        <section class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 flex flex-col gap-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex-1">
                    <label for="clasificacion-select" class="block text-sm font-medium text-slate-600 mb-2">Clasificación de defectos</label>
                    <select id="clasificacion-select" class="w-full rounded-xl border-2 border-slate-200 px-4 py-3 text-lg shadow-sm transition-all duration-200 hover:border-primario/60 hover:shadow-md focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
                        <option value="">Selecciona una clasificación…</option>
                        <?php foreach ($clasificaciones as $clasificacion): ?>
                            <option value="<?= (int)$clasificacion['id']; ?>" data-color="<?= htmlspecialchars($clasificacion['color_hex'], ENT_QUOTES, 'UTF-8'); ?>" data-text="<?= htmlspecialchars($clasificacion['text_color_hex'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?= htmlspecialchars($clasificacion['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="button" id="btn-guardar" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-base font-semibold text-white shadow-lg transition-all duration-200 hover:bg-emerald-600 hover:-translate-y-0.5 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-400/50">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Guardar registro
                    </button>
                    <button type="button" id="btn-limpiar" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-base font-semibold text-slate-600 shadow-sm transition-all duration-200 hover:border-red-400 hover:text-red-500 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-red-400/30">
                        <i class="fa-solid fa-broom"></i>
                        Limpiar tabla
                    </button>
                    <button type="button" id="btn-reporte" class="inline-flex items-center gap-2 rounded-xl border-2 border-primario px-5 py-3 text-base font-semibold text-primario bg-white shadow-sm transition-all duration-200 hover:bg-primario hover:text-white hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-primario/30">
                        <i class="fa-solid fa-chart-column"></i>
                        Reporte
                    </button>
                    <a href="index.php?route=historial" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-base font-semibold text-slate-600 shadow-sm transition-all duration-200 hover:border-primario hover:text-primario hover:shadow-md">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Historial
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-600">
                <i class="fa-solid fa-circle-info text-primario"></i>
                <p>Los totales por empleado se actualizan automáticamente. Utiliza la vista de reporte para confirmar antes de guardar.</p>
            </div>

            <div id="resumen-general" class="flex flex-wrap items-center gap-4">
                <div class="rounded-2xl bg-emerald-100 text-emerald-700 px-4 py-3 font-semibold text-lg shadow-inner">
                    Total general: <span id="total-general" class="text-2xl">0</span>
                </div>
                <div id="clasificacion-actual" class="rounded-2xl px-4 py-3 text-sm font-semibold text-slate-600 border border-slate-200">Clasificación actual: <span id="clasificacion-actual-text" class="text-primario">—</span></div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                <div id="matriz-wrapper" class="overflow-x-auto">
                    <div id="matriz-vacia" class="p-10 text-center text-slate-400">
                        <i class="fa-solid fa-table text-4xl mb-4"></i>
                        <p>Selecciona una clasificación para mostrar la matriz dinámica de defectos.</p>
                    </div>
                    <div id="matriz-contenedor" class="hidden"></div>
                </div>
            </div>
        </section>

        <aside class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2"><i class="fa-solid fa-users"></i> Empleados a cargo</h3>
                <button type="button" data-panel-toggle="panel-lista-empleados" class="h-10 w-10 rounded-full bg-slate-100 text-slate-600 hover:bg-primario hover:text-white transition-all duration-200"><i class="fa-solid fa-chevron-up"></i></button>
            </div>
            <p class="text-sm text-slate-500">Lista interactiva para consultar rápidamente la información de tu equipo.</p>
            <div id="panel-lista-empleados" class="space-y-3 max-h-[480px] overflow-y-auto pr-1">
                <?php if (empty($empleados)): ?>
                    <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-600">
                        No hay empleados asignados actualmente.
                    </div>
                <?php else: ?>
                    <?php foreach ($empleados as $empleado): ?>
                        <div class="rounded-2xl border border-slate-200 px-4 py-3 transition-all duration-200 hover:border-primario/60 hover:shadow-md">
                            <div class="flex items-center justify-between text-sm font-semibold text-slate-600">
                                <span>#<?= htmlspecialchars((string)$empleado['numero'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="text-xs uppercase tracking-wider bg-slate-100 text-slate-500 px-2 py-1 rounded-full">Activo</span>
                            </div>
                            <p class="text-base font-medium text-slate-800 mt-1"><?= htmlspecialchars(Empleado::fullName($empleado), ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="text-sm text-slate-500"><?= htmlspecialchars(mb_convert_case($empleado['nombre_puesto'] ?? '', MB_CASE_TITLE, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>

<div id="reporte-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
    <div class="w-full max-w-4xl rounded-3xl bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between bg-primario px-6 py-4 text-white">
            <h3 class="text-xl font-semibold"><i class="fa-solid fa-chart-pie mr-2"></i>Resumen previo a guardar</h3>
            <button type="button" id="cerrar-reporte" class="rounded-full bg-white/10 p-2 transition hover:bg-white/20"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto" id="reporte-contenido">
            <!-- Se llena dinámicamente -->
        </div>
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 text-right">
            <button type="button" id="cerrar-reporte-accion" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition-all hover:border-primario hover:text-primario">Cerrar reporte</button>
        </div>
    </div>
</div>

<?php
$clasificacionesData = array_map(static function (array $clasificacion) {
    return [
        'id' => (int)$clasificacion['id'],
        'nombre' => $clasificacion['nombre'],
        'color' => $clasificacion['color_hex'],
        'textColor' => $clasificacion['text_color_hex'],
        'descripcion' => $clasificacion['descripcion'] ?? '',
    ];
}, $clasificaciones);

$defectosData = [];
foreach ($defectos as $clasificacionId => $items) {
    $defectosData[$clasificacionId] = array_map(static function (array $defecto) {
        return [
            'id' => (int)$defecto['id'],
            'nombre' => $defecto['nombre'],
            'descripcion' => $defecto['descripcion_corta'] ?? '',
            'clasificacion_id' => (int)$defecto['clasificacion_id'],
            'orden' => (int)$defecto['orden'],
        ];
    }, $items);
}

$empleadosData = array_map(static function (array $empleado) {
    return [
        'id' => (int)$empleado['id'],
        'numero' => (int)$empleado['numero'],
        'nombre' => Empleado::fullName($empleado),
        'puesto' => mb_convert_case($empleado['nombre_puesto'] ?? '', MB_CASE_TITLE, 'UTF-8'),
    ];
}, $empleados);
?>
<script>
    window.APP_DATA = {
        supervisor: {
            id: <?= (int)$supervisor['id']; ?>,
            nombre: <?= json_encode($nombreSupervisor, JSON_UNESCAPED_UNICODE); ?>
        },
        clasificaciones: <?= json_encode($clasificacionesData, JSON_UNESCAPED_UNICODE); ?>,
        defectos: <?= json_encode($defectosData, JSON_UNESCAPED_UNICODE); ?>,
        empleados: <?= json_encode($empleadosData, JSON_UNESCAPED_UNICODE); ?>,
        config: {
            maxCantidad: 999
        },
        csrfToken: <?= json_encode($csrfToken ?? ($_SESSION['csrf_token'] ?? ''), JSON_UNESCAPED_UNICODE); ?>
    };
</script>
