<?php
/** @var array $registro */
/** @var array $clasificacionesDetalle */
/** @var array $resumen */
$totalGeneral = array_sum(array_map(static fn($item) => (int)($item['total'] ?? 0), $resumen));
?>
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detalle del registro</h1>
            <p class="text-sm text-slate-500">Consulta el detalle completo del registro seleccionado.</p>
        </div>
        <a href="index.php?route=historial" class="inline-flex items-center gap-2 rounded-xl border-2 border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-primario hover:text-primario">
            <i class="fa-solid fa-arrow-left"></i>
            Regresar al historial
        </a>
    </div>

    <section class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 grid gap-6 md:grid-cols-2">
        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-slate-700">Información del registro</h2>
            <div class="grid grid-cols-1 gap-3 text-sm text-slate-600">
                <div class="flex items-center gap-3">
                    <span class="w-32 font-medium text-slate-500">Fecha:</span>
                    <span class="text-slate-800 font-semibold"><?= date('d/m/Y', strtotime($registro['fecha'])); ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-32 font-medium text-slate-500">Turno:</span>
                    <span class="text-slate-800 font-semibold">Turno <?= (int)$registro['turno']; ?></span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-32 font-medium text-slate-500">Guardado:</span>
                    <span><?= date('d/m/Y H:i', strtotime($registro['created_at'])); ?> hrs</span>
                </div>
            </div>
        </div>
        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5">
            <h2 class="text-lg font-semibold text-slate-700">Resumen general</h2>
            <p class="text-sm text-slate-500">Total de defectos acumulados en el registro.</p>
            <div class="mt-4 text-4xl font-bold text-emerald-500">
                <?= $totalGeneral; ?>
            </div>
        </div>
    </section>

    <section class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-slate-700 flex items-center gap-2"><i class="fa-solid fa-user-check"></i> Totales por empleado</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-600">
                <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold">Empleado</th>
                    <th class="px-6 py-3 text-left font-semibold">Número</th>
                    <th class="px-6 py-3 text-right font-semibold">Total de defectos</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                <?php if (empty($resumen)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-slate-400">No se encontraron defectos guardados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($resumen as $item): ?>
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-3 font-medium text-slate-700"><?= htmlspecialchars($item['nombres'] . ' ' . $item['apellido_paterno'] . ' ' . $item['apellido_materno'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-6 py-3">#<?= htmlspecialchars((string)$item['numero'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-6 py-3 text-right font-semibold text-slate-800"><?= (int)$item['total']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php foreach ($clasificacionesDetalle as $clasificacionId => $data): ?>
        <?php $info = $data['info']; $defectos = $data['defectos']; ?>
        <section class="rounded-3xl shadow-xl border border-slate-100 overflow-hidden" style="border-color: <?= htmlspecialchars($info['color'], ENT_QUOTES, 'UTF-8'); ?>33;">
            <header class="px-6 py-4" style="background-color: <?= htmlspecialchars($info['color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?= htmlspecialchars($info['text_color'], ENT_QUOTES, 'UTF-8'); ?>;">
                <h3 class="text-lg font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-layer-group"></i>
                    <?= htmlspecialchars($info['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>
            </header>
            <div class="bg-white px-6 py-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-600">
                    <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Defecto</th>
                        <th class="px-4 py-3 text-left font-semibold">Empleado</th>
                        <th class="px-4 py-3 text-left font-semibold">Número</th>
                        <th class="px-4 py-3 text-right font-semibold">Cantidad</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    <?php foreach ($defectos as $item): ?>
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-700">
                                <?= htmlspecialchars($item['defecto'], ENT_QUOTES, 'UTF-8'); ?>
                                <?php if (!empty($item['descripcion_corta'])): ?>
                                    <span class="block text-xs text-slate-400"><?= htmlspecialchars($item['descripcion_corta'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3"><?= htmlspecialchars($item['nombres'] . ' ' . $item['apellido_paterno'] . ' ' . $item['apellido_materno'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-4 py-3">#<?= htmlspecialchars((string)$item['numero'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-800"><?= (int)$item['cantidad']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
</div>
