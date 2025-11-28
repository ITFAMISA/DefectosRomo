<?php
/** @var array $historial */
/** @var array $filters */
/** @var array $clasificaciones */
$totalRegistros = count($historial);
?>
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Historial de registros</h1>
            <p class="text-sm text-slate-500">Consulta y filtra los registros guardados previamente.</p>
        </div>
        <a href="index.php?route=dashboard" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition-all hover:border-primario hover:text-primario">
            <i class="fa-solid fa-arrow-left"></i>
            Regresar al panel
        </a>
    </div>

    <form method="GET" class="bg-white border border-slate-200 rounded-3xl shadow-sm p-6 grid gap-4 md:grid-cols-4">
        <input type="hidden" name="route" value="historial">
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2" for="fecha_desde">Fecha desde</label>
            <input type="date" id="fecha_desde" name="fecha_desde" value="<?= htmlspecialchars($filters['fecha_desde'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2 text-sm transition hover:border-primario/60 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2" for="fecha_hasta">Fecha hasta</label>
            <input type="date" id="fecha_hasta" name="fecha_hasta" value="<?= htmlspecialchars($filters['fecha_hasta'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2 text-sm transition hover:border-primario/60 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2" for="turno">Turno</label>
            <select id="turno" name="turno" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2 text-sm transition hover:border-primario/60 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
                <option value="">Todos</option>
                <?php foreach ([1 => 'Turno 1', 2 => 'Turno 2', 3 => 'Turno 3'] as $turno => $label): ?>
                    <option value="<?= $turno; ?>" <?= (string)$turno === (string)($filters['turno'] ?? '') ? 'selected' : ''; ?>><?= $label; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-2" for="clasificacion_id">Clasificación</label>
            <select id="clasificacion_id" name="clasificacion_id" class="w-full rounded-xl border-2 border-slate-200 px-3 py-2 text-sm transition hover:border-primario/60 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20">
                <option value="">Todas</option>
                <?php foreach ($clasificaciones as $clasificacion): ?>
                    <option value="<?= (int)$clasificacion['id']; ?>" <?= (string)($clasificacion['id']) === (string)($filters['clasificacion_id'] ?? '') ? 'selected' : ''; ?>><?= htmlspecialchars($clasificacion['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-4 flex flex-wrap gap-3 justify-end">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-primario px-5 py-3 text-sm font-semibold text-white shadow-lg transition-all hover:bg-primario/90">
                <i class="fa-solid fa-filter"></i>
                Aplicar filtros
            </button>
            <a href="index.php?route=historial" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition-all hover:border-primario hover:text-primario">
                <i class="fa-solid fa-rotate-left"></i>
                Limpiar filtros
            </a>
        </div>
    </form>

    <section class="bg-white rounded-3xl shadow-xl border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-list-check"></i>
                Registros guardados
            </h2>
            <span class="text-sm text-slate-500">Total: <?= $totalRegistros; ?> registros</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-sm font-semibold text-slate-600">
                <tr>
                    <th class="px-6 py-3">Fecha</th>
                    <th class="px-6 py-3">Turno</th>
                    <th class="px-6 py-3">Clasificaciones</th>
                    <th class="px-6 py-3 text-right">Total defectos</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                <?php if (empty($historial)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                            <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                            <p>No se encontraron registros con los filtros seleccionados.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($historial as $registro): ?>
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-semibold text-slate-700"><?= date('d/m/Y', strtotime($registro['fecha'])); ?></td>
                            <td class="px-6 py-4">Turno <?= (int)$registro['turno']; ?></td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <?php if (!empty($registro['clasificaciones'])): ?>
                                        <?php foreach (explode(',', $registro['clasificaciones']) as $clasNombre): ?>
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"><?= htmlspecialchars(trim($clasNombre), ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">Sin información</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-700"><?= (int)$registro['total_defectos']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="index.php?route=historial/detalle&id=<?= (int)$registro['id']; ?>" class="inline-flex items-center gap-2 rounded-xl border-2 border-primario px-4 py-2 text-xs font-semibold text-primario transition hover:bg-primario hover:text-white">
                                    <i class="fa-solid fa-eye"></i>
                                    Ver detalle
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
